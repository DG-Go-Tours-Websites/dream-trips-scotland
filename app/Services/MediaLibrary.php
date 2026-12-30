<?php

namespace App\Services;

use App\Models\Media;
use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Turns an image file into responsive WebP variants on the "public" disk.
 *
 * Seed images are identified by a "source" key such as "2025/05/dunkeld" (path without
 * extension). If no file exists for a key yet, a placeholder record is created and
 * "php artisan media:import" fills it in once the file is available.
 */
class MediaLibrary
{
    private const WIDTHS = [480, 640, 800, 1200, 1920];

    private const QUALITY = 72;

    /** Share cards (Facebook, LinkedIn, X, messengers) use about 1.91:1; JPEG is the format every one of them reads. */
    private const SOCIAL_WIDTH = 1200;

    private const SOCIAL_RATIO = 1.91;

    /** @var array<string, array<string, string>> file index per directory */
    private array $indexes = [];

    /** What the admin needs to show an image. */
    public static function summary(Media $media): array
    {
        return [
            'id' => $media->id,
            'url' => $media->url(480),
            'alt' => $media->alt,
            'label' => $media->source ?: basename((string) $media->directory),
        ];
    }

    /**
     * Create (or update) a Media record from an image file. $name titles the folder when the
     * file has a temporary name, as uploads do.
     */
    public function ingest(string $path, string $alt = '', ?string $source = null, ?Media $media = null, ?string $name = null): Media
    {
        $image = $this->read($path);
        $width = imagesx($image);
        $height = imagesy($image);
        $max = min($width, max(self::WIDTHS));

        $variants = collect(self::WIDTHS)->filter(fn ($w) => $w < $max)->push($max)->values()->all();
        $slug = Str::limit(Str::slug(pathinfo($source ?? $name ?? $path, PATHINFO_FILENAME)), 60, '') ?: 'image';
        $directory = 'media/'.$slug.'-'.substr(md5_file($path), 0, 10);
        $disk = Storage::disk('public');
        $disk->makeDirectory($directory);

        foreach ($variants as $w) {
            $h = max(1, (int) round($height * $w / $width));
            $canvas = imagecreatetruecolor($w, $h);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $image, 0, 0, 0, 0, $w, $h, $width, $height);
            imagewebp($canvas, $disk->path("{$directory}/{$w}.webp"), self::QUALITY);
        }

        $media ??= $source ? Media::withTrashed()->firstOrNew(['source' => $source]) : new Media;
        $media->fill([
            'source' => $source,
            'directory' => $directory,
            'width' => $max,
            'height' => max(1, (int) round($height * $max / $width)),
            'variants' => $variants,
            'alt' => $alt !== '' ? $alt : ($media->alt ?? ''),
            'is_placeholder' => false,
        ])->save();

        return $media;
    }

    /**
     * The share-card JPEG for an image: its largest WebP cropped to 1.91:1 from the middle, made the first
     * time it is asked for and kept in the image's folder (the folder name changes when a file is replaced,
     * so it cannot go stale). Returns the file, its size and type, or null when it cannot be made.
     *
     * @return array{file: string, width: int, height: int, type: string}|null
     */
    public function social(Media $media): ?array
    {
        if ($media->is_placeholder || empty($media->variants)) {
            return null;
        }

        $disk = Storage::disk('public');
        $largest = max($media->variants);
        $width = min(self::SOCIAL_WIDTH, $largest);
        $height = (int) round($width / self::SOCIAL_RATIO);
        $file = "{$media->directory}/social.jpg";
        $info = ['file' => $file, 'width' => $width, 'height' => $height, 'type' => 'image/jpeg'];

        if ($disk->exists($file)) {
            return $info;
        }

        try {
            $image = $this->read($disk->path("{$media->directory}/{$largest}.webp"));
            $sourceWidth = imagesx($image);
            $sourceHeight = imagesy($image);
            $scale = max($width / $sourceWidth, $height / $sourceHeight);
            $cropWidth = (int) round($width / $scale);
            $cropHeight = (int) round($height / $scale);

            $canvas = imagecreatetruecolor($width, $height);
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255)); // JPEG has no transparency
            imagecopyresampled($canvas, $image, 0, 0, intdiv($sourceWidth - $cropWidth, 2), intdiv($sourceHeight - $cropHeight, 2), $width, $height, $cropWidth, $cropHeight);

            return @imagejpeg($canvas, $disk->path($file), 85) ? $info : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /** Resolve a seed image key to a Media record, creating a placeholder when the file is missing. */
    public function fromSource(string $source, string $alt, int $width = 1200, int $height = 800): Media
    {
        $source = $this->key($source);
        $existing = Media::withTrashed()->where('source', $source)->first();
        // The same picture again: bring it back from the Trash.
        $existing?->trashed() && $existing->restore();

        if ($existing && ! $existing->is_placeholder) {
            return $existing;
        }

        if ($file = $this->find($source)) {
            return $this->ingest($file, $alt, $source, $existing);
        }

        return $existing ?? Media::create([
            'source' => $source,
            'alt' => $alt,
            'width' => $width,
            'height' => $height,
            'is_placeholder' => true,
        ]);
    }

    /** Locate the file for a source key in the committed seed images or the import folder. */
    public function find(string $source): ?string
    {
        foreach ([database_path('seeders/media'), storage_path('app/import/uploads')] as $directory) {
            if ($file = $this->index($directory)[$this->key($source)] ?? null) {
                return $file;
            }
        }

        return null;
    }

    /** "2025/05/Dunkeld-1024x576.jpg" -> "2025/05/dunkeld" */
    public function key(string $path): string
    {
        $path = strtolower(str_replace('\\', '/', $path));
        $path = preg_replace('/\.(jpe?g|png|webp|gif)$/', '', $path);

        return preg_replace('/(-\d+x\d+|-scaled)$/', '', $path);
    }

    private function index(string $directory): array
    {
        if (isset($this->indexes[$directory])) {
            return $this->indexes[$directory];
        }

        $index = [];
        if (is_dir($directory)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if (! preg_match('/\.(jpe?g|png|webp|gif)$/i', $file->getFilename())) {
                    continue;
                }
                $key = $this->key(substr($file->getPathname(), strlen($directory) + 1));
                // WordPress keeps several sizes of each upload; keep the largest file.
                if (! isset($index[$key]) || filesize($index[$key]) < $file->getSize()) {
                    $index[$key] = $file->getPathname();
                }
            }
        }

        return $this->indexes[$directory] = $index;
    }

    private function read(string $path): GdImage
    {
        $data = @file_get_contents($path);
        $image = $data === false ? false : @imagecreatefromstring($data);

        if (! $image) {
            throw new RuntimeException("Not a readable image: {$path}");
        }

        imagepalettetotruecolor($image);

        // Rotate photos that carry an EXIF orientation flag.
        if (function_exists('exif_read_data') && (getimagesize($path)[2] ?? null) === IMAGETYPE_JPEG) {
            $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($path)['Orientation'] ?? 0] ?? 0;
            $image = $angle ? imagerotate($image, $angle, 0) : $image;
        }

        return $image;
    }
}

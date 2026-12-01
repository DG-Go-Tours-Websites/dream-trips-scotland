<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaLibrary;
use App\Services\MediaUsage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.media.index', [
            'media' => $this->search($request)->paginate(48)->withQueryString(),
            'search' => (string) $request->query('q'),
            'missingOnly' => $request->boolean('missing'),
            'missingCount' => Media::where('is_placeholder', true)->count(),
        ]);
    }

    /** JSON for the "choose an image" window. */
    public function picker(Request $request): JsonResponse
    {
        $page = $this->search($request)->simplePaginate(40);

        return response()->json([
            'items' => collect($page->items())->map(MediaLibrary::summary(...)),
            'more' => $page->hasMorePages(),
        ]);
    }

    public function store(Request $request, MediaLibrary $library): RedirectResponse|JsonResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => $this->imageRules(),
        ], ['files.required' => 'Choose at least one image.'], ['files.*' => 'file']);

        ini_set('memory_limit', '512M');

        $saved = collect($request->file('files'))->map(fn (UploadedFile $file) => $library->ingest(
            $file->getRealPath(),
            Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
            name: $file->getClientOriginalName(),
        ));

        return $request->expectsJson()
            ? response()->json(['items' => $saved->map(MediaLibrary::summary(...))])
            : back()->with('status', $saved->count().' image(s) uploaded. Check the descriptions.');
    }

    public function edit(Media $media, MediaUsage $usage): View
    {
        return view('admin.media.edit', ['media' => $media, 'uses' => $usage->of($media)]);
    }

    public function update(Request $request, Media $media, MediaLibrary $library): RedirectResponse
    {
        $data = $request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', ...$this->imageRules()],
        ], [], ['alt' => 'description']);

        if ($file = $request->file('file')) {
            ini_set('memory_limit', '512M');
            $library->ingest($file->getRealPath(), $data['alt'] ?? '', $media->source, $media, $file->getClientOriginalName());
        }

        $media->update(['alt' => $data['alt'] ?? '']);

        return back()->with('status', 'Saved.');
    }

    public function destroy(Media $media, MediaUsage $usage): RedirectResponse
    {
        if ($usage->of($media)) {
            return back()->with('error', 'This image is still used. Replace it where it is used, then delete it.');
        }

        // Two records can share one folder when the same file was added twice.
        if ($media->directory && ! Media::where('directory', $media->directory)->whereKeyNot($media->id)->exists()) {
            Storage::disk('public')->deleteDirectory($media->directory);
        }
        $media->delete();

        return redirect()->route('admin.media.index')->with('status', 'Image deleted.');
    }

    private function search(Request $request): Builder
    {
        $term = trim((string) $request->query('q'));

        return Media::query()
            ->when($term !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w->where('alt', 'like', "%{$term}%")
                ->orWhere('source', 'like', "%{$term}%")->orWhere('directory', 'like', "%{$term}%")))
            ->when($request->boolean('missing'), fn (Builder $q) => $q->where('is_placeholder', true))
            ->orderByDesc('id');
    }

    /** Real images only (checked by content), within a size the server can resize. */
    private function imageRules(): array
    {
        return [File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'gif'])->max(10 * 1024), 'dimensions:max_width=8000,max_height=8000'];
    }
}

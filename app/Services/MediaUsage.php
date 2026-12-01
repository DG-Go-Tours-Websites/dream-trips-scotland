<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ItineraryDay;
use App\Models\Media;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Partner;
use App\Models\QuizOption;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Support\Arr;

/** Where an image is used, so the admin never deletes one that is still on the website. */
class MediaUsage
{
    /** @return array<int, string> */
    public function of(Media $media): array
    {
        $id = $media->id;
        $uses = [];

        foreach (Setting::where('key', 'like', '%_media_id')->where('value', (string) $id)->pluck('key') as $key) {
            $uses[] = 'Site settings: '.str_replace(['_media_id', '_'], ['', ' '], $key);
        }

        $columns = ['card_media_id', 'hero_media_id', 'map_media_id', 'social_media_id'];
        $packages = Package::where(function ($q) use ($columns, $id) {
            foreach ($columns as $column) {
                $q->orWhere($column, $id);
            }
        })->orWhereIn('id', PackageImage::where('media_id', $id)->select('package_id'))->pluck('title', 'id');

        $days = ItineraryDay::all(['package_id', 'media_ids'])->filter(fn ($day) => in_array($id, array_map('intval', $day->media_ids ?? []), true));
        $packages = $packages->union(Package::whereIn('id', $days->pluck('package_id'))->pluck('title', 'id'));

        foreach ($packages as $title) {
            $uses[] = "Package: {$title}";
        }

        foreach ([[TourType::class, 'Tour type', 'name', 'media_id'], [Testimonial::class, 'Testimonial', 'name', 'media_id'],
            [Partner::class, 'Partner', 'name', 'media_id'], [Article::class, 'Article', 'title', 'media_id'],
            [TeamMember::class, 'Staff', 'name', 'media_id'], [QuizOption::class, 'Survey option', 'label', 'media_id'],
            [Page::class, 'Page sharing image', 'title', 'social_media_id']] as [$model, $label, $name, $column]) {
            foreach ($model::where($column, $id)->pluck($name) as $value) {
                $uses[] = "{$label}: {$value}";
            }
        }

        foreach (PageSection::with('page')->get() as $section) {
            foreach (Arr::dot($section->data) as $key => $value) {
                if (($key === 'image' || str_ends_with($key, '.image')) && (int) $value === $id) {
                    $uses[] = "Page: {$section->page->title} ({$section->key})";
                }
            }
        }

        return array_values(array_unique($uses));
    }
}

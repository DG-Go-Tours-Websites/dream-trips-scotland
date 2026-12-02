<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;
use App\Services\PageSections;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PackageController extends Controller
{
    public function __construct(private PageSections $sections) {}

    /** All packages, filtered by ?type=slug and ?destination=slug. Works without JavaScript. */
    public function index(Request $request): View
    {
        $types = TourType::where('is_active', true)->orderBy('sort_order')->get();
        $destinations = Destination::whereHas('packages', fn ($q) => $q->published())->orderBy('sort_order')->get();

        // Unknown filter values are ignored rather than shown as errors.
        $type = $types->firstWhere('slug', $request->query('type'));
        $destination = $destinations->firstWhere('slug', $request->query('destination'));

        $packages = Package::published()
            ->when($type, fn ($q) => $q->where('tour_type_id', $type->id))
            ->when($destination, fn ($q) => $q->where('destination_id', $destination->id))
            ->orderByRaw('tour_type_id is null')->orderBy('tour_type_id')->orderBy('sort_order')->orderBy('id')
            ->with('cardImage')->get();

        $page = Page::with(['sections', 'socialImage'])->where('slug', 'packages')->first();

        return view('pages.packages', [
            'page' => $page,
            'intro' => $page?->sections->firstWhere('key', 'intro')?->data ?? [],
            'types' => $types,
            'destinations' => $destinations,
            'type' => $type,
            'destination' => $destination,
            'packages' => $packages,
        ]);
    }

    /**
     * Other published packages of the same category (tour type), starting with the ones listed after this one
     * so that neighbouring packages do not all show the same row. At most six.
     */
    private function related(Package $package): Collection
    {
        if (! $package->tour_type_id) {
            return collect();
        }

        $siblings = Package::published()
            ->where('tour_type_id', $package->tour_type_id)
            ->whereKeyNot($package->id)
            ->orderBy('sort_order')->orderBy('id')
            ->with('cardImage')->get();

        $after = Package::published()->where('tour_type_id', $package->tour_type_id)
            ->orderBy('sort_order')->orderBy('id')->pluck('id')->search($package->id);

        // Packages listed after this one first, then the ones before it.
        return $siblings->slice($after === false ? 0 : $after)->concat($siblings->slice(0, $after === false ? 0 : $after))->take(6)->values();
    }

    public function show(Package $package): View
    {
        abort_unless($package->is_published, 404);

        $package->load(['tourType', 'destination', 'cardImage', 'heroImage', 'mapImage', 'socialImage', 'images.media', 'itineraryDays', 'faqs']);

        // Wording shared by every package page.
        $template = Page::with('sections')->where('slug', 'package-template')->first();
        $sections = $template ? $this->sections->for($template) : collect();
        $wording = $template ? $template->sections->keyBy('key')->map->data : collect();

        return view('pages.package', [
            'package' => $package,
            'related' => $this->related($package),
            'wording' => $wording,
            'reviews' => $sections->firstWhere('type', 'customer-reviews'),
            'dayImages' => Media::findMany($package->itineraryDays->pluck('media_ids')->flatten()->filter())->keyBy('id'),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Ordering;
use App\Http\Controllers\Controller;
use App\Http\Requests\PackageRequest;
use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\TourType;
use App\Services\MediaLibrary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $type = (string) $request->query('type');

        $packages = Package::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($type === 'none', fn ($q) => $q->whereNull('tour_type_id'))
            ->when(ctype_digit($type), fn ($q) => $q->where('tour_type_id', $type))
            ->orderByRaw('tour_type_id is null')->orderBy('tour_type_id')->orderBy('sort_order')->orderBy('id')
            ->with(['tourType', 'cardImage'])
            ->paginate(100)->withQueryString();

        return view('admin.packages.index', [
            'packages' => $packages,
            'types' => TourType::orderBy('sort_order')->get(),
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Package(['currency' => 'USD', 'review_noun' => 'Customer Reviews', 'is_published' => false]));
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $package = $this->save($request, new Package);

        return redirect()->route('admin.packages.edit', $package)->with('status', 'Package added.');
    }

    public function edit(Package $package): View
    {
        return $this->form($package);
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        $this->save($request, $package);

        return redirect()->route('admin.packages.edit', $package)->with('status', $package->is_published
            ? "“{$package->title}” saved. The changes are live on the website."
            : "“{$package->title}” saved. It is not published, so the website does not show it yet.");
    }

    /** A hidden copy, ready to be changed. */
    public function duplicate(Package $package): RedirectResponse
    {
        $package->load(['images', 'itineraryDays', 'faqs']);

        $copy = DB::transaction(function () use ($package) {
            $copy = $package->replicate();
            $copy->title = Str::limit($package->title, 240, '').' (copy)';
            $slug = Str::limit($package->slug, 130, '').'-copy';
            for ($i = 2; Package::withTrashed()->where('slug', $slug)->exists(); $i++) {
                $slug = Str::limit($package->slug, 130, '')."-copy-{$i}";
            }
            $copy->forceFill(['slug' => $slug, 'is_published' => false, 'is_featured' => false])->save();

            foreach (['images', 'itineraryDays', 'faqs'] as $relation) {
                foreach ($package->{$relation} as $row) {
                    $copy->{$relation}()->save($row->replicate(['package_id']));
                }
            }

            return $copy;
        });

        return redirect()->route('admin.packages.edit', $copy)->with('status', 'Copy made. It is not published yet.');
    }

    /** Publish or feature from the list. */
    public function toggle(Request $request, Package $package): RedirectResponse
    {
        $field = $request->input('field') === 'is_featured' ? 'is_featured' : 'is_published';
        $package->update([$field => ! $package->{$field}]);

        return back()->with('status', $package->title.': '.($field === 'is_featured'
            ? ($package->is_featured ? 'shown on the home page.' : 'removed from the home page.')
            : ($package->is_published ? 'published.' : 'unpublished.')));
    }

    /** Reorder within its tour type. */
    public function move(Request $request, Package $package): RedirectResponse
    {
        Ordering::move(Package::where('tour_type_id', $package->tour_type_id), $package, $request->input('direction') === 'up' ? 'up' : 'down');

        return back();
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('admin.packages.index')->with('status', 'Package moved to Trash.');
    }

    private function form(Package $package): View
    {
        if ($package->exists) {
            $package->load(['images', 'itineraryDays', 'faqs']);
        }

        // Rows for the repeating fields: what was just typed, else what is saved.
        $gallery = old('gallery', $package->exists ? $package->images->map(fn ($i) => ['media_id' => $i->media_id])->all() : []);
        $itinerary = old('itinerary', $package->exists ? $package->itineraryDays->map->only(['title', 'body', 'media_ids'])->all() : []);
        $faqs = old('faqs', $package->exists ? $package->faqs->map->only(['question', 'answer'])->all() : []);

        $ids = collect($gallery)->pluck('media_id')->merge(collect($itinerary)->pluck('media_ids')->flatten())->filter();
        $media = Media::findMany($ids->all())->keyBy('id');
        $summary = fn ($id) => isset($media[$id]) ? MediaLibrary::summary($media[$id]) : null;

        return view('admin.packages.form', [
            'package' => $package,
            'types' => TourType::orderBy('sort_order')->pluck('name', 'id'),
            'destinations' => Destination::orderBy('sort_order')->pluck('name', 'id'),
            'gallery' => collect($gallery)->values()->map(fn ($row) => [
                'media' => $summary($row['media_id'] ?? 0),
                'alt' => $row['alt'] ?? ($media[$row['media_id'] ?? 0]->alt ?? ''),
            ])->filter(fn ($row) => $row['media'])->values(),
            'itinerary' => collect($itinerary)->values()->map(fn ($row) => [
                'title' => $row['title'] ?? '',
                'body' => $row['body'] ?? '',
                'photos' => collect($row['media_ids'] ?? [])->map($summary)->filter()->values(),
            ]),
            'faqs' => collect($faqs)->values()->map(fn ($row) => ['question' => $row['question'] ?? '', 'answer' => $row['answer'] ?? '']),
        ]);
    }

    public function save(PackageRequest $request, Package $package): Package
    {
        return DB::transaction(function () use ($request, $package) {
            $data = $request->attributesToSave();
            if (! $package->exists && ! $data['sort_order']) {
                $data['sort_order'] = Package::where('tour_type_id', $data['tour_type_id'] ?? null)->max('sort_order') + 1;
            }
            $package->forceFill($data)->save();

            $package->images()->get()->each->delete();
            foreach (array_values($request->validated('gallery') ?? []) as $order => $row) {
                $package->images()->create(['media_id' => $row['media_id'], 'sort_order' => $order + 1]);
                // The description belongs to the image itself.
                Media::find($row['media_id'])?->update(['alt' => $row['alt']]);
            }

            $package->itineraryDays()->get()->each->delete();
            foreach (array_values($request->validated('itinerary') ?? []) as $order => $row) {
                $package->itineraryDays()->create([
                    'title' => $row['title'],
                    'body' => $row['body'] ?? null,
                    'media_ids' => array_values(array_map('intval', $row['media_ids'] ?? [])),
                    'sort_order' => $order + 1,
                ]);
            }

            $package->faqs()->get()->each->delete();
            foreach (array_values($request->validated('faqs') ?? []) as $order => $row) {
                $package->faqs()->create($row + ['sort_order' => $order + 1]);
            }

            return $package;
        });
    }
}

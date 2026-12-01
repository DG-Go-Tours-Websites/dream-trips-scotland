<x-layouts.app :title="$page?->seo_title" :description="$page?->meta_description" :image="$page?->socialImage" :noindex="$page?->noindex ?? false"
               :breadcrumbs="['Tour Packages' => route('packages.index')]">
    <x-page-banner :title="$intro['heading'] ?? 'Tour Packages'" :text="$intro['text'] ?? null" />

    <section class="bg-[#f2f2f2] py-10 lg:py-14" aria-label="Packages">
        <div class="container-site">
            <form method="get" action="{{ route('packages.index') }}" class="flex flex-col gap-4 bg-white p-5 shadow-card sm:flex-row sm:items-end">
                <div class="grow">
                    <label for="filter-type" class="mb-1 block font-ui text-sm font-medium">Tour type</label>
                    <select id="filter-type" name="type" class="field">
                        <option value="">All tour types</option>
                        @foreach ($types as $option)
                            <option value="{{ $option->slug }}" @selected($type?->is($option))>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grow">
                    <label for="filter-destination" class="mb-1 block font-ui text-sm font-medium">Destination</label>
                    <select id="filter-destination" name="destination" class="field">
                        <option value="">All destinations</option>
                        @foreach ($destinations as $option)
                            <option value="{{ $option->slug }}" @selected($destination?->is($option))>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-button type="submit" class="min-h-[46px]">Show packages</x-button>
            </form>

            @if ($packages->isNotEmpty())
                <h2 class="mt-8 font-ui text-sm font-normal text-muted">Showing 1–{{ $packages->count() }} of {{ $packages->count() }} Packages</h2>
                <ul class="mt-4 grid justify-items-center gap-[30px] sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <li class="w-full max-w-[460px]"><x-package-card :package="$package" heading="h3" /></li>
                    @endforeach
                </ul>
            @else
                <p class="mt-10 text-center text-lg">No packages match those choices. <a href="{{ route('packages.index') }}" class="text-brand-dark underline">Show all packages</a></p>
            @endif

            <p class="mt-10 text-center">
                <x-enquiry-link form="Ask Us A Question" class="inline-flex min-h-11 items-center gap-2 font-medium text-cta-dark hover:underline">Ask Us A Question <x-icon name="arrow-right" class="size-4" /></x-enquiry-link>
            </p>
        </div>
    </section>
</x-layouts.app>

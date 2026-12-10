{{-- A grid of package cards chosen by tour type and destination (or the featured ones, or a list of package addresses). --}}
@php $id = \Illuminate\Support\Str::slug($content['heading']); @endphp
<section class="bg-[#f2f2f2] py-14 lg:py-[90px]" aria-labelledby="{{ $id }}">
    <div class="container-site">
        <x-section-heading :id="$id" :eyebrow="$content['eyebrow'] ?? null" :heading="$content['heading']" :text="$content['text'] ?? null" />

        @if ($packages->isNotEmpty())
            @empty($content['featured'])
                <p class="mt-10 text-sm text-muted">Showing 1–{{ $packages->count() }} of {{ $packages->count() }} Packages</p>
            @endempty
            <ul class="mt-4 grid justify-items-center gap-[30px] sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <li class="w-full max-w-[460px]"><x-package-card :package="$package" heading="h3" /></li>
                @endforeach
            </ul>
        @elseif (! empty($content['empty']))
            <p class="mx-auto mt-8 max-w-[600px] text-center text-lg">{{ $content['empty'] }}</p>
        @endif

        @if (! empty($content['note']) || ! empty($content['ask']))
            <p class="mt-8 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center text-[15px]">
                @if (! empty($content['note']))
                    <span>{{ $content['note'] }}</span>
                @endif
                @if (! empty($content['ask']))
                    <x-enquiry-link :form="$content['ask']" class="inline-flex min-h-11 items-center gap-2 font-medium text-cta-dark hover:underline">
                        {{ $content['ask'] }} <x-icon name="arrow-right" class="size-4" />
                    </x-enquiry-link>
                @endif
            </p>
        @endif

        @if (! empty($content['more']))
            <p class="mt-8 text-center"><x-button href="/packages">{{ $content['more'] }}</x-button></p>
        @endif
    </div>
</section>

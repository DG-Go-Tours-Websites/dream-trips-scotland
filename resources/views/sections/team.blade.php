{{-- Staff, as photo cards ("cards") or photo-beside-text rows ("rows"). --}}
@php
    $rows = ($content['layout'] ?? 'cards') === 'rows';
    $hasHeading = ! empty($content['heading']);
@endphp
<section class="bg-white py-14 lg:py-[80px]" @if ($hasHeading) aria-labelledby="team-heading" @else aria-label="Our team" @endif>
    <div class="container-site">
        @if ($hasHeading)
            <div class="text-center font-ui">
                <h2 id="team-heading" class="font-ui text-[30px] font-bold">{{ $content['heading'] }} <span class="text-brand">{{ $content['highlight'] ?? '' }}</span></h2>
                <p class="mt-2">{{ $content['text'] ?? '' }}</p>
            </div>
        @endif

        <ul @class(['mx-auto mt-8 grid max-w-[1180px] gap-5', 'lg:grid-cols-2' => $rows, 'sm:grid-cols-2 lg:grid-cols-4' => ! $rows])>
            @foreach ($members as $member)
                <li @class(['overflow-hidden rounded-xl bg-white font-ui shadow-card', 'flex flex-col gap-4 p-5 sm:flex-row' => $rows])>
                    <x-media :media="$member->image" :alt="$member->name" sizes="(min-width: 1024px) 300px, 50vw"
                             @class(['mx-auto size-[220px] shrink-0 object-cover' => $rows, 'h-[260px] w-full object-cover object-top' => ! $rows]) />
                    <div @class(['grow text-center' => $rows, 'p-5' => ! $rows])>
                        <h3 @class(['font-ui text-lg font-bold', 'text-brand' => $rows])>{{ $member->name }}</h3>
                        <p class="mt-3 whitespace-pre-line text-[15px] leading-6 text-[#323232]">{{ $member->bio }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

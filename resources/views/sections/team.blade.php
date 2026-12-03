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

        <ul x-data @class(['mx-auto mt-8 grid max-w-[1180px] gap-5', 'lg:grid-cols-2' => $rows, 'sm:grid-cols-2 lg:grid-cols-4' => ! $rows])>
            @foreach ($members as $member)
                <li @class(['overflow-hidden rounded-xl bg-white font-ui shadow-card', 'flex flex-col gap-4 p-5 sm:flex-row' => $rows])>
                    <x-media :media="$member->image" :alt="$member->name" sizes="(min-width: 1024px) 300px, 50vw"
                             @class(['mx-auto size-[220px] shrink-0 object-cover' => $rows, 'h-[260px] w-full object-cover object-top' => ! $rows]) />
                    <div @class(['grow text-center' => $rows, 'p-5' => ! $rows])>
                        <h3 @class(['font-ui text-lg font-bold', 'text-brand' => $rows])>{{ $member->name }}</h3>
                        <p class="mt-3 whitespace-pre-line text-[15px] leading-6 text-[#323232]">{{ $member->bio }}</p>
                        @if (filled($member->details))
                            <p class="mt-5">
                                <button type="button" class="inline-flex min-h-11 items-center rounded-full bg-cta px-8 font-ui text-base font-medium text-white hover:bg-cta-hover"
                                        @click="$refs.story{{ $member->id }}.showModal()" aria-haspopup="dialog">
                                    See More<span class="sr-only"> about {{ $member->name }}</span>
                                </button>
                            </p>
                        @endif
                    </div>

                    @if (filled($member->details))
                        {{-- A native dialog: Escape and the close button shut it, focus returns to the button. --}}
                        <dialog x-ref="story{{ $member->id }}" aria-labelledby="story-title-{{ $member->id }}" @click.self="$el.close()"
                                class="m-auto w-[min(720px,calc(100%-24px))] max-h-[calc(100svh-24px)] overflow-hidden rounded-lg bg-white p-0 text-left shadow-2xl backdrop:bg-black/70">
                            <div class="relative bg-brand px-12 py-4 text-center text-white">
                                <h3 id="story-title-{{ $member->id }}" class="font-ui text-2xl font-medium">{{ $member->name }}</h3>
                                <button type="button" class="absolute right-2 top-1/2 flex size-10 -translate-y-1/2 items-center justify-center text-navy hover:text-white"
                                        @click="$refs.story{{ $member->id }}.close()" aria-label="Close">
                                    <x-icon name="close" class="size-5" />
                                </button>
                            </div>
                            <div class="max-h-[calc(100svh-110px)] overflow-y-auto p-5 font-ui text-base leading-7 text-[#323232] sm:p-8 sm:text-lg">
                                <x-media :media="$member->image" :alt="$member->name" sizes="(min-width: 640px) 315px, 100vw"
                                         class="mb-4 aspect-square w-full rounded-xl object-cover object-top sm:float-left sm:mb-3 sm:mr-6 sm:w-[315px]" />
                                @foreach (preg_split('/\R{2,}/', trim($member->details)) as $paragraph)
                                    <p @class(['mt-4' => ! $loop->first])>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </dialog>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{--
    Hero survey card. Steps and options come from the database (quiz_steps, quiz_options).
    With JavaScript off, only the contact form is shown so no enquiry is lost.
--}}
@props(['steps', 'content'])
@php
    $returning = old('uid') === 'quiz';
@endphp
<div class="w-full overflow-hidden rounded-[15px] bg-[#fafafa] text-center text-ink shadow-lg"
     x-data="quiz({{ Js::from($steps->pluck('key')) }}, {{ $returning ? $steps->count() : 0 }}, {{ Js::from($returning ? (object) old('quiz', []) : (object) []) }}, {{ Js::from($steps->where('type', 'select')->pluck('key')->values()) }})">

    <div class="bg-brand-deep p-5 text-white">
        <h2 @class(['font-bold', 'text-xl leading-6 tracking-[0.6px] lg:text-2xl lg:leading-[28.8px] lg:tracking-[0.72px]' => empty($content['compact']), 'text-[22px] leading-[23.1px] tracking-[-0.22px] md:text-xl md:leading-6 md:tracking-[0.6px] lg:text-2xl lg:leading-[28.8px] lg:tracking-[0.72px]' => ($content['compact'] ?? null) === true, 'text-[22px] leading-[23.1px] tracking-[-0.22px] md:text-[26px] md:leading-[27.3px] md:tracking-[-0.26px]' => ($content['compact'] ?? null) === 'lg'])>{{ $content['heading'] }}</h2>
        @if (! empty($content['stats']))
            {{-- Short facts instead of the rating line (Escorted Tours): icon and capitals, divided by bars. --}}
            <p class="mt-4 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 font-ui text-[10px] uppercase leading-4 lg:text-[11px]">
                @foreach ($content['stats'] as $stat)
                    <span class="inline-flex items-center gap-1.5"><x-icon :name="$stat['icon']" class="size-3" /> {{ $stat['text'] }}</span>
                    @unless ($loop->last)<span aria-hidden="true">|</span>@endunless
                @endforeach
            </p>
        @else
        <p class="mt-5 flex items-center justify-center gap-2 font-tight text-[11px] lg:text-sm">
            <x-icon name="star" class="size-4 text-star" /> {{ $content['rating'] }}
        </p>
        @endif
    </div>

    <div class="p-2.5">
        <div class="min-h-[256px] rounded bg-white/85 p-5 lg:min-h-[284px]">
            <div class="js-only mb-4" x-show="index > 0" x-cloak>
                <div class="flex items-center justify-between font-ui text-sm">
                    <button type="button" class="flex min-h-8 items-center gap-1 text-brand-dark underline" @click="back()">
                        <x-icon name="chevron-left" class="size-4" /> Back
                    </button>
                    <span class="text-muted">Step <span x-text="index + 1"></span> of <span x-text="total"></span></span>
                </div>
            </div>
            <div class="js-only mb-3 h-1.5 overflow-hidden rounded-full bg-pale" role="progressbar" aria-label="Survey progress"
                 aria-valuemin="1" :aria-valuemax="total" :aria-valuenow="index + 1" x-show="index > 0" x-cloak>
                <span class="block h-full bg-brand-bright transition-all" :style="`width: ${((index + 1) / total) * 100}%`"></span>
            </div>

            @foreach ($steps as $i => $step)
                <div class="js-only" data-step="{{ $i }}" x-show="index === {{ $i }}" @if ($i > 0 || $returning) x-cloak @endif>
                    @if ($step->type === 'select')
                        <label for="quiz-{{ $step->key }}" class="block font-ui text-lg font-medium leading-[27px] text-[#333]">{{ $step->question }}</label>
                        <select id="quiz-{{ $step->key }}" class="field mx-auto mt-4 max-w-xs" data-focus aria-describedby="quiz-hint-{{ $step->key }}"
                                @pointerdown="browsing = false" @keydown="keyed($event, '{{ $step->key }}')"
                                @change="pick('{{ $step->key }}', $event.target.value)" :value="answers['{{ $step->key }}'] || ''">
                            <option value="">Please select...</option>
                            @foreach ($step->options as $option)
                                <option value="{{ $option->value }}">{{ $option->label }}</option>
                            @endforeach
                        </select>
                        <p id="quiz-hint-{{ $step->key }}" class="sr-only">Choosing with a mouse or touch moves on straight away. With the keyboard, choose an option, then press Enter to continue.</p>
                    @else
                        <p id="quiz-q-{{ $step->key }}" class="font-ui text-lg font-medium leading-[27px] text-[#333]">{{ $step->question }}</p>
                        <div class="mt-4 flex flex-wrap justify-center gap-3" role="group" aria-labelledby="quiz-q-{{ $step->key }}">
                            @foreach ($step->options as $j => $option)
                                <button type="button" @if ($j === 0) data-focus @endif
                                        class="flex min-h-[145px] w-[118px] flex-col items-center justify-center gap-2 rounded border bg-white p-3 text-[15px] leading-5 text-[#333] hover:border-brand lg:text-base"
                                        :class="answers['{{ $step->key }}'] === {{ Js::from($option->value) }} ? 'border-brand ring-2 ring-brand' : 'border-[#d1d1d1]'"
                                        :aria-pressed="answers['{{ $step->key }}'] === {{ Js::from($option->value) }}"
                                        @click="choose('{{ $step->key }}', {{ Js::from($option->value) }})">
                                    @if ($option->image && ! $option->image->is_placeholder)
                                        <img src="{{ $option->image->url() }}" alt="" width="50" height="50" @if ($i > 0 || $returning) loading="lazy" @endif decoding="async" class="size-[50px] object-contain">
                                    @elseif ($option->icon)
                                        <x-icon :name="$option->icon" class="size-[50px] text-brand" />
                                    @endif
                                    <span>{{ $option->label }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            {{-- Final step: contact details. --}}
            <div data-step="{{ $steps->count() }}" x-show="index === {{ $steps->count() }}" @unless ($returning) x-cloak @endunless>
                <p class="mb-3 font-ui text-lg font-medium leading-[27px] text-[#333]" tabindex="-1" data-focus>Where should we send your quote?</p>
                <x-enquiry-form uid="quiz" form="Hero quiz" :second-quote="false">
                    @foreach ($steps as $step)
                        <input type="hidden" name="quiz[{{ $step->key }}]" :value="answers['{{ $step->key }}'] || ''">
                    @endforeach
                </x-enquiry-form>
            </div>
        </div>
    </div>

    <div class="bg-brand-deep p-5 text-white">
        <ul class="flex flex-wrap items-center justify-center gap-x-9 gap-y-1.5 font-tight text-[10px] lg:text-xs">
            @foreach ($content['trust'] as $item)
                <li class="flex items-center gap-2"><x-icon :name="$item['icon']" class="size-3.5 text-accent" /> {{ $item['text'] }}</li>
            @endforeach
        </ul>
        <p class="mt-3 font-tight text-[11px] text-mist">{{ $content['note'] }}</p>
    </div>
</div>

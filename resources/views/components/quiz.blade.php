{{--
    Hero survey card. Steps and options come from the database (quiz_steps, quiz_options).
    With JavaScript off, only the contact form is shown so no enquiry is lost.
--}}
@props(['steps', 'content'])
@php
    $returning = old('uid') === 'quiz';
    $labels = $steps->mapWithKeys(fn ($s) => [$s->key => $s->options->pluck('label', 'value')]);
@endphp
<div class="w-full overflow-hidden rounded-[15px] bg-[#fafafa] text-center text-ink shadow-lg"
     x-data="quiz({{ Js::from($steps->pluck('key')) }}, {{ $returning ? $steps->count() : 0 }}, {{ Js::from($returning ? (object) old('quiz', []) : (object) []) }})">

    <div class="bg-brand-deep p-5 text-white">
        <h2 class="text-xl font-bold leading-6 tracking-[0.6px] lg:text-2xl lg:leading-[28.8px] lg:tracking-[0.72px]">{{ $content['heading'] }}</h2>
        <p class="mt-5 flex items-center justify-center gap-2 font-tight text-[11px] lg:text-sm">
            <x-icon name="star" class="size-4 text-star" /> {{ $content['rating'] }}
        </p>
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
                        <select id="quiz-{{ $step->key }}" class="field mx-auto mt-4 max-w-xs" data-focus
                                @change="answers['{{ $step->key }}'] = $event.target.value" :value="answers['{{ $step->key }}'] || ''">
                            <option value="">Please select...</option>
                            @foreach ($step->options as $option)
                                <option value="{{ $option->value }}">{{ $option->label }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="mt-4 min-h-[46px] min-w-32 bg-cta px-8 font-sans text-base font-medium text-white hover:bg-cta-dark disabled:cursor-not-allowed disabled:opacity-50"
                                :disabled="!answers['{{ $step->key }}']" @click="next()">Next</button>
                    @else
                        <p id="quiz-q-{{ $step->key }}" class="font-ui text-lg font-medium leading-[27px] text-[#333]">{{ $step->question }}</p>
                        <div class="mt-4 flex flex-wrap justify-center gap-3" role="group" aria-labelledby="quiz-q-{{ $step->key }}">
                            @foreach ($step->options as $j => $option)
                                <button type="button" @if ($j === 0) data-focus @endif
                                        class="flex min-h-[92px] min-w-20 max-w-[130px] flex-col items-center justify-center gap-2 rounded border bg-white p-3 text-[15px] leading-5 text-[#333] hover:border-brand lg:text-base"
                                        :class="answers['{{ $step->key }}'] === {{ Js::from($option->value) }} ? 'border-brand ring-2 ring-brand' : 'border-[#d1d1d1]'"
                                        :aria-pressed="answers['{{ $step->key }}'] === {{ Js::from($option->value) }}"
                                        @click="choose('{{ $step->key }}', {{ Js::from($option->value) }})">
                                    @if ($option->image && ! $option->image->is_placeholder)
                                        <img src="{{ $option->image->url() }}" alt="" width="50" height="50" class="size-[50px] object-contain">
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

            {{-- Final step: contact details with a summary of the answers. --}}
            <div data-step="{{ $steps->count() }}" x-show="index === {{ $steps->count() }}" @unless ($returning) x-cloak @endunless>
                <p class="mb-3 font-ui text-lg font-medium leading-[27px] text-[#333]" tabindex="-1" data-focus>Where should we send your quote?</p>
                <dl class="js-only mb-4 grid gap-x-4 gap-y-1 rounded bg-pale p-3 text-left font-ui text-xs sm:grid-cols-2" x-show="Object.keys(answers).length">
                    @foreach ($steps as $step)
                        <div x-show="answers['{{ $step->key }}']">
                            <dt class="text-muted">{{ $step->question }}</dt>
                            <dd class="font-semibold" x-text="({{ Js::from($labels[$step->key]) }})[answers['{{ $step->key }}']] || ''"></dd>
                        </div>
                    @endforeach
                </dl>
                <x-enquiry-form uid="quiz" form="Hero quiz">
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

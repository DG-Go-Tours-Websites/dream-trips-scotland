{{--
    The opening of a page, with the survey card. Variants:
    (default) badge, two-colour heading, text, figures or tick list beside the survey
    classic   capitals heading with a featured review (group, help and contact pages)
    banner    centred heading above the survey
--}}
@php
    $variant = $content['variant'] ?? 'default';
    $banner = $variant === 'banner';
    $classic = $variant === 'classic';
    // "fit" => "sgt": the sizes of the old Small Group Tours opening (as tall as the screen like the old page, 680 + 610 columns, 48px heading).
    $sgt = in_array($content['fit'] ?? null, ['sgt', 'esc'], true);
    $esc = ($content['fit'] ?? null) === 'esc';
    // "tone" => "lux": the Luxury Tours opening (gold highlight, rule and figures, tight heading).
    $lux = ($content['tone'] ?? null) === 'lux';
@endphp
<section class="relative isolate flex items-center overflow-hidden bg-[#031927] text-white {{ $sgt ? 'min-h-screen' : 'lg:min-h-[max(50rem,100svh)]' }}">
    <x-media :media="$images[$content['image'] ?? 0] ?? null" alt="" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div @class([
        'absolute inset-0 -z-10',
        'bg-[linear-gradient(106deg,#031927_39%,#031927a1_100%)] opacity-85' => ! $classic && ! $banner,
        'bg-black/55' => $classic || $banner,
    ])></div>

    <div @class([
        'container-site grid w-full items-center gap-6 pb-12 pt-[110px] lg:!px-5 lg:pb-16 lg:pt-[120px]',
        'max-md:!pb-[84px] max-md:!pt-10 lg:!pb-[54px]' => $sgt,
        'lg:grid-cols-2 lg:gap-[50px]' => ! $banner && ! $sgt,
        '!max-w-[1330px] md:grid-cols-[1fr_357px] md:justify-between md:gap-10 lg:grid-cols-[680px_610px]' => $sgt,
        'justify-items-center' => $banner,
    ])>
        <div @class(['min-w-0 text-center', 'lg:text-left' => ! $banner])>
            @if (! empty($content['badge']))
                <p @class(['inline-flex items-center gap-2 rounded-full border px-4 py-1 font-ui text-[11px] font-medium lg:text-xs', 'border-[#046dae]/10 bg-[#eaeef1] text-[#0b73ba]' => ! $esc, '!rounded-[2px]' => $lux, 'border-transparent bg-black/40 text-white lg:!text-sm lg:!leading-[21px]' => $esc])>
                    <x-icon :name="$content['badge_icon'] ?? 'flag'" class="size-3 {{ $esc ? 'text-star' : 'text-cta' }}" /> {{ $content['badge'] }}
                </p>
            @endif

            @if ($classic || $banner)
                <h1 class="font-ui text-[28px] font-bold uppercase leading-[1.2] lg:text-[44px]">
                    {{ $content['heading'] }}
                    @if (! empty($content['highlight']))
                        <span class="block text-accent">{{ $content['highlight'] }}</span>
                    @endif
                </h1>
                <p class="mt-4 font-ui text-xl font-bold capitalize lg:text-[28px]">{{ $content['text'] }}</p>
                @if (! empty($content['review']))
                    <figure class="mx-auto mt-6 hidden max-w-[480px] rounded-3xl border-2 border-cta bg-black/40 p-5 text-center lg:mx-0 lg:block">
                        <blockquote class="font-ui text-sm leading-6">
                            <p class="font-bold">{{ $content['review']['title'] }}</p>
                            <p class="mt-1">{{ $content['review']['quote'] }}</p>
                        </blockquote>
                        <figcaption class="mt-3 flex flex-col items-center gap-1">
                            <img src="{{ asset('images/google-g.webp') }}" alt="Google review" width="32" height="32">
                            <x-stars class="text-star" />
                        </figcaption>
                    </figure>
                @endif
            @else
                {{-- The home page opening (the one with figures) is letter-spaced; the others are set tighter and bold. --}}
                @php $spaced = ! empty($content['stats']); @endphp
                <h1 @class(['mt-5 font-semibold', 'text-[30px] leading-[1.2] lg:text-[56px]' => ! $sgt, 'text-[33px] leading-[39.6px] tracking-[1.65px] md:text-[48px] md:leading-[57.6px] md:tracking-[2.4px]' => $sgt, 'tracking-[1.5px] lg:tracking-[2.8px]' => $spaced, '!tracking-[-0.48px]' => $lux])>
                    {{ $content['heading'] }} <span @class(['text-accent' => ! $lux, 'text-[#c8a97e]' => $lux, 'font-normal' => $spaced])>{{ $content['highlight'] }}</span>
                </h1>
                <div @class(['mx-auto mt-3 h-0.5 w-[80px] lg:mx-0', 'lg:mt-5' => ! $lux, 'lg:mt-2.5' => $lux, 'bg-cta' => ! $lux, 'bg-[#c8a97e]' => $lux])></div>
                <p @class(['mt-5 hidden text-lg lg:block', 'leading-[27px]' => ! $sgt, 'leading-[30.6px]' => $sgt && ! $lux, 'max-w-[636px] leading-[26px]' => $lux])>{{ $content['text'] }}</p>
                @if (! empty($content['stats']))
                    <dl class="mt-6 hidden gap-8 lg:flex">
                        @foreach ($content['stats'] as $stat)
                            <div class="flex flex-col-reverse">
                                <dt class="text-xs uppercase leading-[14px]">{{ $stat['label'] }}</dt>
                                <dd @class(['font-display', 'text-2xl font-bold leading-[30px] text-mist' => ! $lux, 'text-[26px] font-normal leading-[31.2px] text-[#c8a97e]' => $lux])>{{ $stat['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                @if (! empty($content['bullets']))
                    <ul class="mt-6 hidden space-y-3 rounded-lg border border-white/15 bg-white/5 p-5 text-left font-ui text-sm lg:block">
                        @foreach ($content['bullets'] as $bullet)
                            <li class="flex items-center gap-3"><x-icon name="check-circle" class="size-4" /> {{ $bullet }}</li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>

        @if (! empty($quiz) && $quizSteps->isNotEmpty())
            <div @class(['w-full min-w-0', 'lg:max-w-[640px] lg:justify-self-end' => ! $banner && ! $sgt, 'md:max-w-[357px] lg:max-w-[610px] md:justify-self-end' => $sgt, 'max-w-[640px]' => $banner])>
                <x-quiz :steps="$quizSteps" :content="$quiz" />
            </div>
        @endif
    </div>
</section>

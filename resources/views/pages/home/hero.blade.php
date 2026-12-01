<section class="relative isolate flex items-center overflow-hidden bg-[#031927] text-white lg:min-h-[max(50rem,100svh)]">
    <x-media :media="$images[$content['image']] ?? null" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(106deg,#031927_39%,#031927a1_100%)] opacity-85"></div>

    <div class="container-site grid w-full items-center gap-6 pb-12 pt-[110px] lg:grid-cols-2 lg:gap-[50px] lg:!px-5 lg:pb-16 lg:pt-[120px]">
        <div class="min-w-0 text-center lg:text-left">
            <p class="inline-flex items-center gap-2 rounded-full border border-[#046dae]/10 bg-[#eaeef1] px-4 py-1 font-ui text-[11px] font-medium text-[#0b73ba] lg:text-xs">
                <x-icon name="flag" class="size-3 text-cta" /> {{ $content['badge'] }}
            </p>
            <h1 class="mt-5 text-[30px] font-semibold leading-[1.2] tracking-[1.5px] lg:text-[56px] lg:tracking-[2.8px]">
                {{ $content['heading'] }} <span class="font-normal text-accent">{{ $content['highlight'] }}</span>
            </h1>
            <div class="mx-auto mt-3 h-0.5 w-[80px] bg-cta lg:mx-0 lg:mt-5"></div>
            <p class="mt-5 hidden text-lg leading-[27px] lg:block">{{ $content['text'] }}</p>
            <dl class="mt-6 hidden gap-8 lg:flex">
                @foreach ($content['stats'] as $stat)
                    <div class="flex flex-col-reverse">
                        <dt class="text-xs uppercase leading-[14px]">{{ $stat['label'] }}</dt>
                        <dd class="font-display text-2xl font-bold leading-[30px] text-mist">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="min-w-0 lg:max-w-[577px] lg:justify-self-end lg:w-full">
            <x-quiz :steps="$quizSteps" :content="$sections['quiz']" />
        </div>
    </div>
</section>

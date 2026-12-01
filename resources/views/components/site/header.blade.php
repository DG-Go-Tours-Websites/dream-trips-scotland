{{-- Top bar, logo and navigation. Over a page's opening photo the bar is transparent until you scroll. --}}
@props(['overlay' => false])
@php
    $logo = site()->media('logo_media_id');
    $links = [['Home', '/'], ['Self Drive', '/self-drive'], ['Chauffeur Driven', '/private-escorted']];
    $coach = [
        ['Scotland Tours', '/scotland-tour', 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
        ['Scotland and Ireland Tours', '/scotland-and-ireland', 'Discover the timeless allure of Scotland and Ireland with curated tours through historic cities, legendary castles, and breathtaking landscapes — crafted for comfort, culture, and lasting memories.'],
    ];
    $about = [
        ['Meet The Team', '/meet-the-team', 'Are you ready to treat yourself to the vacation you truly deserve? We’re here to answer any questions or queries you may have.'],
        ['Testimonial', '/testimonial', 'Hear from travellers who’ve experienced the magic of our tours and discovered why exploring with us is the journey of a lifetime.'],
        ['Terms and Conditions', '/terms-and-conditions', 'Read our Terms and Conditions to understand the guidelines, policies, and important information for booking and travelling with us.'],
    ];
    $navLink = 'flex min-h-[50px] items-center gap-1 px-[25px] font-ui text-[17px] text-white hover:text-mist';
@endphp
<header x-data="siteHeader" @keydown.escape.window="close()">
    {{-- Top bar --}}
    <div class="bg-navy text-white">
        <div class="mx-auto flex min-h-[44px] max-w-site items-center justify-between gap-3 px-4 py-1.5 lg:min-h-[70px] lg:px-2.5">
            <ul class="flex flex-wrap items-center gap-x-6 font-ui text-sm">
                <li><a href="{{ site()->telHref() }}" class="flex min-h-8 items-center gap-2"><x-icon name="phone" class="size-3.5 text-cta" />{{ site('phone') }}</a></li>
                <li><a href="mailto:{{ site('email') }}" class="flex min-h-8 items-center gap-2"><x-icon name="mail" class="size-3.5 text-cta" /><span class="max-sm:sr-only">{{ site('email') }}</span></a></li>
            </ul>
            <x-enquiry-link class="inline-flex min-h-9 items-center border-2 border-white px-4 font-ui text-sm font-medium text-white hover:bg-white hover:text-navy lg:min-h-10 lg:px-10 lg:text-base">Enquire Now</x-enquiry-link>
        </div>
    </div>

    <div class="relative z-40">
        <div @class(['inset-x-0 z-40', 'absolute' => $overlay, 'relative bg-navy' => ! $overlay])
             :class="stuck ? '!fixed top-0 !bg-navy shadow-lg' : ''">
            <div class="mx-auto flex max-w-site items-center justify-between px-[15px] py-2.5 lg:px-2.5">
                <a href="/" class="shrink-0" aria-label="{{ site('brand_name') }} home">
                    <x-media :media="$logo" alt="{{ site('brand_name') }}" eager sizes="198px"
                             class="h-[69px] w-40 object-contain lg:h-[85px] lg:w-[198px]" x-bind:class="stuck && 'lg:!h-[60px] lg:!w-[140px]'" />
                </a>

                <button type="button" class="js-only flex size-11 items-center justify-center border border-brand-bright text-white xl:hidden"
                        @click="menu = !menu" :aria-expanded="menu" aria-controls="site-menu">
                    <x-icon name="menu" class="size-7" x-show="!menu" />
                    <x-icon name="close" class="size-7" x-show="menu" x-cloak />
                    <span class="sr-only">Menu</span>
                </button>

                <nav id="site-menu" aria-label="Main"
                     class="max-xl:absolute max-xl:inset-x-0 max-xl:top-full max-xl:max-h-[70vh] max-xl:overflow-y-auto max-xl:bg-navy max-xl:shadow-xl max-xl:[html:not(.js)_&]:static [.js_&]:max-xl:hidden"
                     :class="menu && '!block'">
                    <ul class="flex flex-col xl:flex-row xl:items-center" @click.outside="dropdown = null">
                        @foreach ($links as [$label, $url])
                            <li><a href="{{ $url }}" class="{{ $navLink }}" @if (request()->is(ltrim($url, '/') ?: '/')) aria-current="page" @endif>{{ $label }}</a></li>
                        @endforeach

                        @foreach (['coach' => ['Coach Tours', '/coach-tours'], 'about' => ['About Us', '/about-us']] as $key => [$label, $url])
                            <li class="group xl:relative">
                                <div class="flex items-center">
                                    <a href="{{ $url }}" class="{{ $navLink }} !pr-1">{{ $label }}</a>
                                    <button type="button" class="js-only flex size-11 items-center justify-center text-white xl:size-8 xl:mr-3 xl:group-last:mr-0"
                                            @click="toggle('{{ $key }}')" :aria-expanded="dropdown === '{{ $key }}'" aria-label="{{ $label }} menu">
                                        <x-icon name="chevron-down" class="size-4" />
                                    </button>
                                </div>
                                <div class="hidden bg-white text-ink shadow-2xl xl:absolute xl:right-0 xl:top-full xl:group-hover:block xl:group-focus-within:block {{ $key === 'coach' ? 'xl:w-[720px]' : 'xl:w-[360px]' }}"
                                     :class="dropdown === '{{ $key }}' && '!block'">
                                    <div class="{{ $key === 'coach' ? 'xl:grid xl:grid-cols-2' : '' }}">
                                        <ul class="p-3">
                                            @foreach ($key === 'coach' ? $coach : $about as [$title, $link, $text])
                                                <li><a href="{{ $link }}" class="block p-3 hover:bg-pale">
                                                    <span class="block font-display text-lg font-bold text-heading">{{ $title }}</span>
                                                    <span class="mt-1 hidden text-sm leading-5 text-muted xl:block">{{ $text }}</span>
                                                </a></li>
                                            @endforeach
                                        </ul>
                                        @if ($key === 'coach' && $menuPackages->isNotEmpty())
                                            <div class="hidden bg-pale p-6 xl:block">
                                                <p class="font-display text-lg font-bold leading-6 text-heading">Explore More of Scotland with Our Exclusive Tours!</p>
                                                <ul class="mt-3 space-y-2">
                                                    @foreach ($menuPackages as $package)
                                                        <li><a href="/package/{{ $package->slug }}" class="text-sm text-brand-dark hover:underline">{{ $package->title }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>

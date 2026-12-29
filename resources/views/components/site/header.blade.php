{{-- Top bar, logo and navigation. Over a page's opening photo the bar is transparent until you scroll. --}}
@props(['overlay' => false, 'landing' => null])
@php
    $logo = site()->media('logo_media_id');
    $links = [['Home', '/'], ['Self Drive', '/self-drive'], ['Chauffeur Driven', '/private-escorted']];
    // The mega menus ($menu, $menuImages, $menuPackages) are set by a view composer in AppServiceProvider.
    $dropdowns = [['coach', 'Coach Tours', '/coach-tours'], ['about', 'About Us', '/about-us']];
    $navLink = 'flex min-h-[50px] items-center gap-1 px-[25px] font-ui text-[17px] text-white hover:text-mist';
    // The phone menu: Coach Tours opens two photo cards (Scotland and Ireland first); more links sit below the main list.
    $coachCards = collect($menu['coach']['items'] ?? [])->sortBy(fn ($item) => $item['url'] === '/scotland-and-ireland' ? 0 : 1)->values();
    $moreLinks = [['FAQs', '/faqs']];
    $mobileRow = 'flex min-h-[52px] flex-1 items-center font-ui text-[17px] font-semibold text-navy';
@endphp
@if ($landing)
    {{-- Phones: a white bar that stays at the top, as on the old page: logo, short offer line and the quote button. --}}
    @php $mobileLogo = ! empty($landing['logo']) ? \App\Models\Media::find($landing['logo']) : null; @endphp
    <div class="sticky top-0 z-50 flex h-[62px] items-center justify-between gap-2 bg-white px-[10px] shadow-[0_2px_6px_rgba(0,0,0,0.12)] md:hidden">
        <a href="/" aria-label="{{ site('brand_name') }} home"><x-media :media="$mobileLogo ?? $logo" alt="{{ site('brand_name') }}" eager sizes="96px" class="h-[42px] w-24 object-contain" /></a>
        @if (! empty($landing['mobile_tagline']))
            <p class="font-ui text-xs font-bold leading-[13px] text-ink">{!! preg_replace('/(\$\d[\d,]*)/', '<em class="text-cta">$1</em>', e($landing['mobile_tagline'])) !!}</p>
        @endif
        <x-enquiry-link :form="$landing['button'] ?? 'Start Your Adventure'" class="inline-flex h-[42px] w-[109px] items-center justify-center bg-cta px-2 text-center font-ui text-[11px] font-medium leading-[11px] text-white">{{ $landing['button'] ?? 'Start Your Adventure' }}</x-enquiry-link>
    </div>
@endif
<header x-data="siteHeader" @keydown.escape.window="close()" @class(['max-md:hidden' => $landing])>
    {{-- Top bar. A landing page shows it from tablet width, 1370 wide, with the tagline between the phone and email. --}}
    {{-- landing "topbar" => "dark" (Luxury Tours): navy bar, white text, 54px tall. --}}
    @php $darkBar = ($landing['topbar'] ?? null) === 'dark'; @endphp
    <div @class(['hidden', 'lg:block bg-navy text-white' => ! $landing, 'md:block' => $landing, 'bg-[#e5ecf2] text-ink' => $landing && ! $darkBar, 'bg-navy text-white' => $darkBar])>
        <div @class(['mx-auto flex items-center justify-between gap-3', 'min-h-[44px] max-w-site px-4 py-1.5 lg:min-h-[70px] lg:px-2.5' => ! $landing, 'min-h-[72px] w-full max-w-[1370px] px-[10px] py-[15px] lg:px-0' => $landing, 'lg:min-h-[51px]' => $landing && ! $darkBar, 'lg:min-h-[54px]' => $darkBar])>
            @if ($landing)
                <a href="{{ site()->telHref() }}" class="flex shrink-0 items-center gap-[7px] text-sm"><x-icon name="phone" class="size-3.5 {{ $darkBar ? 'text-white' : 'text-[#cc3366]' }}" />{{ site('phone') }}</a>
                @if (! empty($landing['tagline']))
                    <p class="max-w-[627px] text-center font-ui text-sm font-medium leading-[14px] tracking-[1.4px]">{{ $landing['tagline'] }}</p>
                @endif
                <a href="mailto:{{ site('email') }}" class="flex items-center gap-2 text-sm"><x-icon name="mail" class="size-[18px] shrink-0 {{ $darkBar ? 'text-white' : 'text-[#01406d]' }}" /><span class="break-all max-lg:max-w-[160px]">{{ site('email') }}</span></a>
            @else
                <ul class="flex flex-wrap items-center gap-x-6 font-ui text-sm">
                    <li><a href="{{ site()->telHref() }}" class="flex min-h-8 items-center gap-2"><x-icon name="phone" class="size-3.5 text-cta" />{{ site('phone') }}</a></li>
                    <li><a href="mailto:{{ site('email') }}" class="flex min-h-8 items-center gap-2"><x-icon name="mail" class="size-3.5 text-cta" /><span class="max-sm:sr-only">{{ site('email') }}</span></a></li>
                </ul>
                <x-enquiry-link class="inline-flex min-h-9 items-center border-2 border-white px-4 font-ui text-sm font-medium text-white hover:bg-white hover:text-navy lg:min-h-10 lg:px-10 lg:text-base">Enquire Now</x-enquiry-link>
            @endif
        </div>
    </div>

    <div class="relative z-40">
        {{-- Full width, so the mega menus (positioned against this bar) can span the screen. --}}
        <div @class(['inset-x-0 z-40', 'absolute' => $overlay, 'relative bg-navy' => ! $overlay])
             :class="stuck ? '!fixed top-0 {{ $landing ? '!bg-white' : '!bg-navy' }} {{ $darkBar ? 'shadow-[1px_2px_5px_rgba(0,0,0,0.15)]' : 'shadow-lg' }}' : ''">
            <div @class(['mx-auto flex items-center justify-between', 'max-w-site px-[15px] py-2.5 lg:px-2.5' => ! $landing, 'min-h-[110px] max-w-[1330px] px-[10px] lg:pl-0 lg:pr-[10px]' => $landing && ! $darkBar, 'min-h-[104px] max-w-[1440px] px-[10px] lg:px-[65px]' => $darkBar]) @if ($landing) x-bind:class="stuck && '{{ $darkBar ? '!min-h-[88px]' : '!min-h-[100px]' }}'" @endif>
                @if ($landing)
                    @php $stickyLogo = ! empty($landing['logo']) ? \App\Models\Media::find($landing['logo']) : null; @endphp
                    {{-- Scrolled: a white bar with the coloured logo, the offer and the button (as on the old page). --}}
                    <div class="relative flex w-full items-center justify-between gap-4 py-0.5 lg:py-0" x-show="stuck" x-cloak>
                        <a href="/" class="shrink-0" aria-label="{{ site('brand_name') }} home"><x-media :media="$stickyLogo ?? $logo" alt="{{ site('brand_name') }}" sizes="160px" class="h-[55px] w-[120px] object-contain {{ $darkBar ? 'lg:h-[68px] lg:w-[156px]' : 'lg:h-[63px] lg:w-[154px]' }}" /></a>
                        @if (! empty($landing['sticky_text']))
                            <p class="flex items-center gap-3 font-ui text-lg text-ink {{ $darkBar ? 'font-medium lg:absolute lg:left-1/2 lg:-translate-x-1/2' : 'font-semibold' }}"><x-stars class="text-star" /><span aria-hidden="true">|</span> <span>{!! preg_replace('/(\$\d[\d,]*)/', '<span class="text-cta">$1</span>', e($landing['sticky_text'])) !!}</span></p>
                        @endif
                        <x-enquiry-link :form="$landing['button'] ?? 'Start Your Adventure'" class="inline-flex min-h-[67px] w-[168px] items-center justify-center bg-cta px-4 text-center font-ui text-lg font-medium leading-5 text-white hover:bg-cta-hover {{ $darkBar ? 'lg:mr-9 lg:min-h-[49px] lg:w-[245px]' : 'lg:min-h-[44px] lg:w-[228px]' }} lg:whitespace-nowrap lg:px-4">{{ $landing['button'] ?? 'Start Your Adventure' }}</x-enquiry-link>
                    </div>
                @endif
                <a href="/" class="shrink-0" aria-label="{{ site('brand_name') }} home" @if ($landing) x-show="!stuck" @endif>
                    <x-media :media="$logo" alt="{{ site('brand_name') }}" eager sizes="198px"
                             class="object-contain {{ $landing ? 'h-[85px] w-[198px]' : 'h-[69px] w-40 lg:h-[85px] lg:w-[198px]' }}" x-bind:class="stuck && 'lg:!h-[60px] lg:!w-[140px]'" />
                </a>

                @if ($landing)
                    {{-- A landing page has no menu: just the logo and one button. --}}
                    <x-enquiry-link x-show="!stuck" :form="$landing['button'] ?? 'Start Your Adventure'" class="inline-flex items-center justify-center border-2 border-white px-5 py-3 text-center font-ui text-lg font-medium leading-5 text-white hover:bg-white hover:text-navy max-lg:w-[172px] lg:min-h-[53px] lg:px-10 lg:py-[15px] {{ $darkBar ? 'lg:text-lg lg:leading-[18px]' : 'lg:text-xl lg:leading-6' }}">{{ $landing['button'] ?? 'Start Your Adventure' }}</x-enquiry-link>
                @else
                <button type="button" class="js-only flex size-11 items-center justify-center border border-brand-bright text-white xl:hidden"
                        @click="menu = !menu" :aria-expanded="menu" aria-controls="mobile-menu">
                    <x-icon name="menu" class="size-7" x-show="!menu" />
                    <x-icon name="close" class="size-7" x-show="menu" x-cloak />
                    <span class="sr-only">Menu</span>
                </button>

                {{-- On wide screens the links are as tall as the bar, so the pointer never leaves them on its way to a mega menu. --}}
                <nav id="site-menu" aria-label="Main"
                     class="max-xl:absolute max-xl:inset-x-0 max-xl:top-full max-xl:max-h-[70vh] max-xl:overflow-y-auto max-xl:bg-navy max-xl:shadow-xl max-xl:[html:not(.js)_&]:static [.js_&]:max-xl:!hidden xl:self-stretch">
                    <ul class="flex flex-col xl:h-full xl:flex-row xl:items-stretch" @click.outside="dropdown = null">
                        @foreach ($links as [$label, $url])
                            <li class="xl:flex xl:items-center"><a href="{{ $url }}" class="{{ $navLink }}" @if (request()->is(ltrim($url, '/') ?: '/')) aria-current="page" @endif>{{ $label }}</a></li>
                        @endforeach

                        @foreach ($dropdowns as [$key, $label, $url])
                            @php $items = $menu[$key]['items'] ?? []; @endphp
                            <li class="group xl:flex xl:items-center">
                                <div class="flex items-center">
                                    <a href="{{ $url }}" class="{{ $navLink }} !pr-1">{{ $label }}</a>
                                    <button type="button" class="js-only flex size-11 items-center justify-center text-white xl:mr-3 xl:size-8 xl:group-last:mr-0"
                                            @click="toggle('{{ $key }}')" :aria-expanded="dropdown === '{{ $key }}'" aria-label="{{ $label }} menu">
                                        <x-icon name="chevron-down" class="size-4" />
                                    </button>
                                </div>

                                @if ($items)
                                    <div class="hidden bg-brand text-white shadow-2xl xl:absolute xl:inset-x-0 xl:top-[calc(100%-10px)] xl:group-hover:block xl:group-focus-within:block"
                                         :class="dropdown === '{{ $key }}' && '!block'">
                                        {{-- Phones and tablets: a plain list of links. --}}
                                        <ul class="bg-navy pb-2 xl:hidden">
                                            @foreach ($items as $item)
                                                <li><a href="{{ $item['url'] }}" class="flex min-h-11 items-center px-[25px] pl-10 font-ui text-base text-white">{{ $item['title'] }}</a></li>
                                            @endforeach
                                        </ul>

                                        {{-- Wide screens: photo cards, plus the package list on the coach menu. Sizes follow the old site:
                                             titles 20px, text 14px (coach) or 16px (about), list 18px, heading 25px. --}}
                                        <div class="mx-auto hidden w-[min(1390px,calc(100%-120px))] xl:flex">
                                            @php $single = $key === 'coach' && count($items) === 1; @endphp
                                            @foreach ($items as $item)
                                                <a href="{{ $item['url'] }}" @class(['flex flex-col gap-[15px] px-[15px] pb-[25px] pt-[15px] hover:bg-[#127bbb] focus-visible:bg-[#127bbb]', 'w-[41.2%]' => $single, 'w-1/3' => ! $single])>
                                                    <x-media :media="$menuImages[$item['image'] ?? 0] ?? null" alt="" sizes="470px"
                                                             @class(['h-[195px] w-full object-cover', 'object-right' => ($item['focus'] ?? '') === 'right']) />
                                                    <span class="font-ui text-xl font-semibold leading-[1.2]">{{ $item['title'] }}</span>
                                                    <span @class(['font-ui font-normal leading-[1.3]', 'text-sm' => $key === 'coach', 'text-base' => $key !== 'coach'])>{{ $item['text'] }}</span>
                                                </a>
                                            @endforeach

                                            @if ($key === 'coach' && $menuPackages->isNotEmpty())
                                                <div @class(['pb-5 pr-[15px] pt-[15px]', 'flex-1 pl-[50px]' => $single, 'w-1/3 pl-[30px]' => ! $single])>
                                                    <p class="font-ui text-[25px] font-semibold leading-[1.2]">{{ $menu['coach']['heading'] ?? '' }}</p>
                                                    <ul class="mt-[15px]">
                                                        @foreach ($menuPackages as $package)
                                                            <li><a href="/package/{{ $package['slug'] }}" class="flex items-center gap-2.5 py-[5px] font-ui text-lg leading-[1.2] hover:text-[#f0c7c5]">
                                                                <x-icon name="flag-outline" class="size-5" /> {{ $package['label'] }}
                                                            </a></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                        <li class="xl:flex xl:items-center"><a href="/contact-us" class="{{ $navLink }}" @if (request()->is('contact-us')) aria-current="page" @endif>Contact Us</a></li>
                    </ul>
                </nav>

                {{-- Phone and tablet menu (JavaScript on): white sheet, two buttons, the main links, more links, contact details. --}}
                <div id="mobile-menu" class="js-only absolute inset-x-0 top-full z-50 max-h-[calc(100svh-90px)] overflow-y-auto bg-white text-navy shadow-xl xl:hidden"
                     x-show="menu" x-cloak @click="if ($event.target.closest('a[data-enquiry]')) close()">
                    <div class="grid grid-cols-2 gap-3 px-4 pb-3 pt-4">
                        <x-enquiry-link form="Mobile menu" class="flex min-h-12 items-center justify-center bg-cta px-4 font-ui text-sm font-bold uppercase tracking-[1px] text-white hover:bg-cta-hover">Free Quote</x-enquiry-link>
                        <a href="{{ site()->telHref() }}" class="flex min-h-12 items-center justify-center gap-2 border-2 border-brand px-4 font-ui text-sm font-bold uppercase tracking-[1px] text-brand-dark hover:bg-brand-dark hover:text-white">
                            <x-icon name="phone" class="size-4" /> Call Us
                        </a>
                    </div>

                    <ul class="px-4">
                        @foreach ($links as [$label, $url])
                            <li class="border-b border-[#e6edf2]">
                                <a href="{{ $url }}" class="{{ $mobileRow }}" @if (request()->is(ltrim($url, '/') ?: '/')) aria-current="page" @endif>{{ $label }}</a>
                            </li>
                        @endforeach

                        @foreach ($dropdowns as [$key, $label, $url])
                            @php $items = $menu[$key]['items'] ?? []; @endphp
                            <li class="border-b border-[#e6edf2]">
                                <div class="flex items-center">
                                    <a href="{{ $url }}" class="{{ $mobileRow }}">{{ $label }}</a>
                                    @if ($items)
                                        <button type="button" class="flex size-11 shrink-0 items-center justify-center" @click="toggle('{{ $key }}')"
                                                :aria-expanded="dropdown === '{{ $key }}'" aria-label="{{ $label }} menu">
                                            <span class="flex size-8 items-center justify-center rounded-full bg-[#e8f3fb] text-brand-dark">
                                                <x-icon name="chevron-down" class="size-4 transition-transform" ::class="dropdown === '{{ $key }}' && 'rotate-180'" />
                                            </span>
                                        </button>
                                    @endif
                                </div>

                                @if ($key === 'coach' && $coachCards->isNotEmpty())
                                    <div class="pb-4" x-show="dropdown === 'coach'" x-cloak>
                                        <ul @class(['grid gap-3', 'grid-cols-2' => $coachCards->count() > 1])>
                                            @foreach ($coachCards as $item)
                                                <li>
                                                    <a href="{{ $item['url'] }}" class="relative isolate flex h-[120px] items-end overflow-hidden rounded-md p-2.5 font-ui text-base font-bold leading-[1.15] text-white">
                                                        <x-media :media="$menuImages[$item['image'] ?? 0] ?? null" alt="" sizes="180px" class="absolute inset-0 -z-20 h-full w-full object-cover" />
                                                        <span class="absolute inset-0 -z-10 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></span>
                                                        {{ $item['title'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <ul class="mt-2">
                                            @foreach ($menuPackages as $package)
                                                <li><a href="/package/{{ $package['slug'] }}" class="flex min-h-11 items-center gap-2.5 font-ui text-base text-navy">
                                                    <x-icon name="flag-outline" class="size-4 shrink-0 text-brand" /> {{ $package['label'] }}
                                                </a></li>
                                            @endforeach
                                        </ul>
                                        <a href="{{ $url }}" class="mt-3 inline-flex min-h-11 items-center gap-1.5 font-ui text-sm font-bold uppercase tracking-[0.5px] text-brand-dark">
                                            View all Coach Tours <x-icon name="arrow-right" class="size-4" />
                                        </a>
                                    </div>
                                @elseif ($items)
                                    <ul class="pb-3" x-show="dropdown === '{{ $key }}'" x-cloak>
                                        @foreach ($items as $item)
                                            <li><a href="{{ $item['url'] }}" class="flex min-h-11 items-center pl-3 font-ui text-base text-navy">{{ $item['title'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                        <li class="border-b border-[#e6edf2]">
                            <a href="/contact-us" class="{{ $mobileRow }}" @if (request()->is('contact-us')) aria-current="page" @endif>Contact Us</a>
                        </li>
                    </ul>

                    <ul class="grid grid-cols-2 gap-x-6 px-4 pb-4 pt-2">
                        @foreach ($moreLinks as [$label, $url])
                            <li class="border-b border-[#e6edf2]">
                                <a href="{{ $url }}" class="flex min-h-12 items-center justify-between gap-2 font-ui text-[15px] font-semibold text-navy">
                                    {{ $label }} <x-icon name="arrow-right" class="size-4 shrink-0 text-brand" />
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="space-y-1 bg-[#eaf5fd] px-4 py-4 font-ui text-[15px] text-navy">
                        <a href="{{ site()->telHref() }}" class="flex min-h-11 items-center gap-3 font-medium"><x-icon name="phone" class="size-4 shrink-0 text-brand" /> {{ site('phone') }}</a>
                        <a href="mailto:{{ site('email') }}" class="flex min-h-11 items-center gap-3 break-all font-medium"><x-icon name="mail" class="size-4 shrink-0 text-brand" /> {{ site('email') }}</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</header>

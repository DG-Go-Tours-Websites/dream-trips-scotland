@props(['landing' => null])
@php
    $quickLinks = ['Home' => '/', 'Self Drive' => '/self-drive', 'Coach Tours' => '/coach-tours', 'Chauffeur Driven' => '/private-escorted'];
    $support = ['About Us' => '/about-us', 'Contact Us' => '/contact-us', 'Terms and Conditions' => '/terms-and-conditions', 'Privacy Policy' => '/privacy-policy', 'FAQs' => '/faqs'];
    $columns = ['Quick Links' => $quickLinks, 'Support' => $support];
    // Shown only for the profiles saved in the site settings.
    $social = array_filter(['Facebook' => site('facebook_url'), 'Instagram' => site('instagram_url'), 'Pinterest' => site('pinterest_url'), 'YouTube' => site('youtube_url')]);
@endphp
<footer @class(['text-white', 'bg-footer' => ! $landing, 'bg-[#021a29]' => $landing])>
@if ($landing)
    <div class="mx-auto max-w-[1330px] px-[10px] font-ui lg:px-[10px]">
        <div class="flex flex-col items-center gap-6 pb-[26px] pt-10 md:flex-row md:justify-between md:gap-4 md:pb-11 md:pt-[78px] lg:pb-[27px] lg:pt-[60px]">
            <x-media :media="site()->media('footer_logo_media_id')" sizes="168px" class="h-[77px] w-[237px] object-contain md:h-[45px] md:w-[98px] md:object-left lg:h-[77px] lg:w-[168px]" />
            <p class="flex items-center justify-center gap-x-2.5 text-xs md:text-sm">
                <a href="{{ site()->telHref() }}" class="inline-flex min-h-7 items-center lg:min-h-[21px] gap-2"><svg viewBox="0 0 20 20" class="size-4" fill="currentColor" aria-hidden="true"><path d="M2 3a1 1 0 011-1h2.15a1 1 0 01.99.84l.72 4.32a1 1 0 01-.5 1.04L4.8 9.2a11 11 0 006 6l1.01-1.56a1 1 0 011.04-.5l4.32.72a1 1 0 01.84.99V17a1 1 0 01-1 1h-1C8.72 18 2 11.28 2 3z"/></svg>{{ site('phone') }}</a>
                <span aria-hidden="true" class="h-3.5 w-px bg-white/40"></span>
                <a href="mailto:{{ site('email') }}" class="inline-flex min-h-7 items-center lg:min-h-[21px] gap-2"><svg viewBox="0 0 24 18" class="h-3.5 w-4" fill="currentColor" aria-hidden="true"><path d="M0 1.5A1.5 1.5 0 011.5 0h21A1.5 1.5 0 0124 1.5v.4l-12 7.5L0 1.9v-.4zM0 4.2l12 7.5 12-7.5v12.3a1.5 1.5 0 01-1.5 1.5h-21A1.5 1.5 0 010 16.5V4.2z"/></svg>{{ site('email') }}</a>
            </p>
        </div>
        <div class="flex flex-col items-center gap-9 border-t border-white/25 max-md:-mx-[10px] max-md:px-[10px] pb-8 pt-5 text-center text-sm md:flex-row md:justify-between md:gap-3 md:py-0 md:pb-10 md:pt-5 md:text-left lg:pt-6">
            <p class="font-serif">&copy; Dreamtripscotland All rights reserved</p>
            <p class="flex items-center gap-4 text-xs md:text-sm"><a href="/terms-and-conditions" class="inline-flex min-h-7 items-center lg:min-h-[21px] hover:underline">Terms and Conditions</a> <span aria-hidden="true" class="h-3.5 w-px bg-white/40"></span> <a href="/privacy-policy" class="inline-flex min-h-7 items-center lg:min-h-[21px] hover:underline">Privacy Policy</a></p>
        </div>
    </div>
@else
    <div class="container-site grid gap-10 pb-12 pt-20 md:grid-cols-[1fr_auto_auto] lg:grid-cols-[640px_1fr_1fr] lg:gap-5 lg:pt-[110px]">
        <div>
            <x-media :media="site()->media('footer_logo_media_id')" sizes="198px" class="h-[85px] w-[198px] object-contain object-left" />
            <dl class="mt-5 space-y-4 font-ui">
                <div>
                    <dt class="flex items-center gap-2 text-base font-medium text-[#bdbdbd]"><x-icon name="phone" class="size-4" /> Call Now</dt>
                    <dd class="mt-1 text-lg font-medium"><a href="{{ site()->telHref() }}" class="inline-block min-h-7">{{ site('phone') }}</a></dd>
                </div>
                <div>
                    <dt class="flex items-center gap-2 text-base font-medium text-[#bdbdbd]"><x-icon name="mail" class="size-4" /> Email</dt>
                    <dd class="mt-1 text-lg font-medium"><a href="mailto:{{ site('email') }}" class="inline-block min-h-7 break-all">{{ site('email') }}</a></dd>
                </div>
                <div>
                    <dt class="flex items-center gap-2 text-base font-medium text-[#bdbdbd]"><x-icon name="map-pin" class="size-4" /> Address</dt>
                    <dd class="mt-1 text-lg font-medium">{{ site('address') }}</dd>
                </div>
            </dl>
            @if ($social)
                <ul class="mt-5 flex flex-wrap gap-x-5 font-ui">
                    @foreach ($social as $label => $url)
                        <li><a href="{{ $url }}" class="inline-block min-h-7 underline" rel="noopener" target="_blank">{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
        @foreach ($columns as $heading => $links)
            <nav aria-label="{{ $heading }}">
                <h2 class="text-2xl font-bold leading-8">{{ $heading }}</h2>
                <ul class="mt-5">
                    @foreach ($links as $label => $url)
                        <li><a href="{{ $url }}" class="inline-block min-h-[30px] text-xl font-light leading-[30px] hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>
@endif
@unless ($landing)
    <div class="border-t border-white/10">
        <p class="container-site flex flex-wrap items-center justify-center gap-x-6 py-5 text-center font-serif text-sm">
            <span>{{ site('footer_text') }}</span>
            <button type="button" class="js-only min-h-7 underline" x-data @click="$dispatch('open-cookie-settings')">Cookie settings</button>
        </p>
    </div>
@endunless
</footer>

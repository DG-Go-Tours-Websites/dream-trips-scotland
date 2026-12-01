@php
    $quickLinks = ['Self Drive' => '/self-drive', 'Small Groups' => '/small-group', 'Large Groups' => '/large-group', 'Coach Tours' => '/coach-tours', 'Chauffeur Driven' => '/private-escorted', 'Get Quotes' => '/get-quote'];
    $support = ['About Us' => '/about-us', 'Travel Guides' => '/travel-guides', 'Contact Us' => '/contact-us', 'Terms and Conditions' => '/terms-and-conditions', 'Privacy Policy' => '/privacy-policy', 'FAQs' => '/faqs'];
    $columns = ['Quick Links' => $quickLinks, 'Support' => $support];
@endphp
<footer class="bg-footer text-white">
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
        </div>
        @foreach ($columns as $heading => $links)
            <nav aria-label="{{ $heading }}">
                <h2 class="text-2xl font-bold leading-8">{{ $heading }}</h2>
                <ul class="mt-5">
                    @foreach ($links as $label => $url)
                        <li><a href="{{ $url }}" class="inline-block min-h-[35px] text-xl font-light leading-[30px] hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>
    <div class="border-t border-white/10">
        <p class="container-site py-5 text-center font-serif text-sm">{{ site('footer_text') }}</p>
    </div>
</footer>

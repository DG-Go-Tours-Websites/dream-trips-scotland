<section class="bg-brand-deep py-14 text-white lg:py-[100px]" aria-labelledby="partners-heading">
    <div class="container-site grid items-center gap-8 lg:grid-cols-[481px_1fr] lg:gap-0">
        <x-section-heading id="partners-heading" align="left" light :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" class="max-md:[&>p.mt-5]:hidden lg:border-r lg:border-white/20 lg:pl-2.5 lg:pr-5" />
        <div class="marquee-box min-w-0 overflow-hidden" tabindex="0" role="group" aria-label="Partner companies">
            <div class="marquee">
                {{-- The list is repeated once so the loop has no gap; the copy is hidden from screen readers. --}}
                @foreach ([false, true] as $copy)
                    <ul class="flex shrink-0 items-center motion-reduce:flex-wrap motion-reduce:justify-center" @if ($copy) aria-hidden="true" @endif>
                        @foreach ($partners as $partner)
                            <li @class(['flex h-20 w-[240px] items-center justify-center px-4', 'motion-reduce:hidden' => $copy])>
                                <x-media :media="$partner->image" :alt="$copy ? '' : $partner->name" sizes="240px" class="max-h-[70px] w-full object-contain" />
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>

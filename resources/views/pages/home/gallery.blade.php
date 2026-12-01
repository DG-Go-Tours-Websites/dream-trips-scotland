<section class="bg-pale py-14 lg:py-[90px]" aria-labelledby="gallery-heading">
    <div class="container-site">
        <x-section-heading id="gallery-heading" :eyebrow="$content['eyebrow']" :heading="$content['heading']" :text="$content['text']" />
        {{-- Six-photo mosaic, shown from tablet width up. --}}
        <ul class="mt-12 hidden gap-5 md:grid md:grid-cols-[586fr_317fr_317fr] lg:[&>li]:h-[350px]">
            @foreach (array_slice($content['items'], 0, 3) as $item)
                @include('pages.home.gallery-item', ['item' => $item])
            @endforeach
        </ul>
        <ul class="mt-5 hidden gap-5 md:grid md:grid-cols-[292fr_292fr_636fr] lg:[&>li]:h-[350px]">
            @foreach (array_slice($content['items'], 3) as $item)
                @include('pages.home.gallery-item', ['item' => $item])
            @endforeach
        </ul>
    </div>
</section>

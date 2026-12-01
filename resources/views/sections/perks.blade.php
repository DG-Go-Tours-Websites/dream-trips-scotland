{{-- Reasons to book, shown on the thank-you page. --}}
<section class="bg-pale py-14 lg:py-[80px]" aria-labelledby="perks-heading">
    <div class="container-site">
        <h2 id="perks-heading" class="mx-auto max-w-[620px] text-center text-[28px] font-bold leading-[1.25] text-ink lg:text-4xl">{{ $content['heading'] }}</h2>
        <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($content['items'] as $item)
                <li class="bg-brand-card p-6 text-center text-white">
                    <span class="mx-auto flex size-[70px] items-center justify-center rounded-full bg-brand-bright"><x-icon :name="$item['icon']" class="size-9" /></span>
                    <h3 class="mt-5 text-xl font-bold leading-6">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-base leading-6">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

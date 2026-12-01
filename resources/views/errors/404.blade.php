<x-layouts.app :title="'Page not found | '.site('brand_name')" noindex>
    <x-page-banner title="Page not found" text="The page you were looking for has moved or no longer exists." />
    <div class="container-site py-16 text-center">
        <ul class="flex flex-wrap items-center justify-center gap-4">
            <li><x-button href="/">Go to the home page</x-button></li>
            <li><x-button href="/packages" variant="outline">View tour packages</x-button></li>
            <li><x-button href="/contact-us" variant="outline">Contact us</x-button></li>
        </ul>
        <p class="mt-8 text-lg">Or call <a href="{{ site()->telHref() }}" class="text-brand-dark underline">{{ site('phone') }}</a>.</p>
    </div>
</x-layouts.app>

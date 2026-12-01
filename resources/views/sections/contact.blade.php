{{-- Contact details, the enquiry form and a map of the office address. --}}
@php
    $details = [
        ['mail', 'Email', site('email'), 'mailto:'.site('email'), null],
        ['phone', 'Telephone', site('phone'), site()->telHref(), $content['phone_note'] ?? null],
        ['map-pin', 'Location', site('address'), null, null],
    ];
@endphp
<section class="bg-white py-14 lg:py-[80px]" aria-labelledby="contact-heading">
    <div class="container-site grid items-start gap-10 lg:grid-cols-2">
        <div>
            <h2 id="contact-heading" class="text-center text-[30px] font-bold text-brand lg:text-[40px]">{{ $content['heading'] }}</h2>
            <dl class="mt-8 space-y-4">
                @foreach ($details as [$icon, $label, $value, $link, $note])
                    <div class="rounded-lg border border-brand-bright/30 bg-white p-4 shadow-card">
                        <dt class="flex items-center gap-2 font-ui text-base text-muted"><x-icon :name="$icon" class="size-4 text-brand" /> {{ $label }}:</dt>
                        <dd class="mt-1 break-words font-ui text-lg">
                            @if ($link)
                                <a href="{{ $link }}" class="inline-block min-h-7 hover:underline">{{ $value }}</a>
                            @else
                                {{ $value }}
                            @endif
                            {{ $note }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
        <x-form-card>
            <h2 class="sr-only">Send us a message</h2>
            <x-enquiry-form uid="contact" form="Contact page" extended />
        </x-form-card>
    </div>

    <div class="container-site mt-14">
        <h2 class="text-center text-[28px] font-bold text-heading">{{ $content['map_heading'] }}</h2>
        <iframe class="mt-6 h-[360px] w-full border-0 bg-pale" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Map showing {{ site('address') }}"
                src="https://www.google.com/maps?q={{ urlencode(site('address')) }}&output=embed"></iframe>
    </div>
</section>

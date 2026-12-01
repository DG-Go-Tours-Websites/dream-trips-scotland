{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($urls as [$address, $updated])
    <url>
        <loc>{{ $address }}</loc>
@if ($updated)
        <lastmod>{{ $updated->toDateString() }}</lastmod>
@endif
    </url>
@endforeach
</urlset>

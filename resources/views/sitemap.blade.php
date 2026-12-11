{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    {{-- XML-deklaratsioon peab olema faili esimene rida, seetõttu on kommentaar siin. Kirjed: App\Support\Sitemap --}}
@foreach ($entries as $entry)
    <url>
        <loc>{{ $entry['loc'] }}</loc>
@if ($entry['lastmod'])
        <lastmod>{{ $entry['lastmod']->copy()->utc()->toAtomString() }}</lastmod>
@endif
    </url>
@endforeach
</urlset>

{{-- Saidi logo: SVG lisatakse tekstina, et värv tuleks CSS-ist (currentColor); fail on usaldusväärne (public/img) --}}
<span class="site-logo" aria-hidden="true">{!! file_get_contents(public_path('img/radiant-cross-logo.svg')) !!}</span>

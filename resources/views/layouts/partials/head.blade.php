{{-- Ühine <head> sisu: meta, Bootstrap (public/vendor) ja saidi oma stiilid (public/build) --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ isset($title) ? $title.' – ' : '' }}{{ config('app.name') }}</title>

{{-- Kirjeldus ja jagamise eelvaade (Open Graph), kui leht need annab --}}
@isset($description)
    <meta name="description" content="{{ Str::limit($description, 160) }}">
    <meta property="og:description" content="{{ Str::limit($description, 200) }}">
@endisset
<meta property="og:title" content="{{ $title ?? config('app.name') }}">
<meta property="og:site_name" content="{{ config('app.name') }}">
@isset($image)
    <meta property="og:image" content="{{ $image }}">
@endisset

{{-- Saidi ikoon (SVG, tumeda teema jaoks eraldi värv faili sees) --}}
<link rel="icon" href="{{ App\Support\Asset::url('img/favicon.svg') }}" type="image/svg+xml">

<link rel="stylesheet" href="{{ App\Support\Asset::url('vendor/bootstrap/css/bootstrap.min.css') }}">
{{-- Bootstrap Icons: ettevalmistuse ajal CDN-ist, hiljem kohalikuks (public/vendor/bootstrap-icons) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ App\Support\Asset::url('build/style/app.css') }}">
@stack('styles')

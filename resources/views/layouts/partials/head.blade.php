{{-- Ühine <head> sisu: meta, Bootstrap (public/vendor) ja saidi oma stiilid (public/build) --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ isset($title) ? $title.' – ' : '' }}{{ config('app.name') }}</title>

<link rel="stylesheet" href="{{ App\Support\Asset::url('vendor/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ App\Support\Asset::url('build/style/app.css') }}">
@stack('styles')

<!doctype html>
<html lang="et">
<head>
    @include('layouts.partials.head')
</head>
<body class="d-flex flex-column min-vh-100 @yield('body_class')">
    {{-- Avaliku poole paigutus --}}
    @php
        // Otsing peamenüüs: otsitakse aktiivses jaotises (laulud või dokumendid).
        // Loendilehel jääb otsing samasse kategooriasse, sisulehel otsitakse kogu jaotisest.
        $siteSearch = match (true) {
            request()->routeIs('songs.*') => [
                'action' => request()->routeIs('songs.index', 'songs.category') ? url()->current() : route('songs.index'),
                'placeholder' => 'Otsi laule',
            ],
            request()->routeIs('documents.*', 'chapters.*') => [
                'action' => request()->routeIs('documents.index', 'documents.category') ? url()->current() : route('documents.index'),
                'placeholder' => 'Otsi dokumente ja jutlusi',
            ],
            default => null,
        };
    @endphp
    <nav class="navbar navbar-expand-md bg-body border-bottom site-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold" href="{{ route('home') }}">
                @include('partials.logo')
                {{ config('app.name') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Menüü">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('songs.*')) active @endif" href="{{ route('songs.index') }}">Laulud</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('documents.*', 'chapters.*')) active @endif" href="{{ route('documents.index') }}">Dokumendid</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('authors.*')) active @endif" href="{{ route('authors.index') }}">Autorid</a>
                    </li>
                </ul>
            </div>

            {{-- Otsinguväli: laial ekraanil menüü paremas servas, mobiilis eraldi real logo all --}}
            @if ($siteSearch)
                <form method="GET" action="{{ $siteSearch['action'] }}" class="site-search" role="search">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" value="{{ request()->query('q') }}" class="form-control" data-clear-search
                               placeholder="{{ $siteSearch['placeholder'] }}" aria-label="{{ $siteSearch['placeholder'] }}">
                        <button type="submit" class="btn btn-outline-primary">Otsi</button>
                    </div>
                </form>
            @endif
        </div>
    </nav>

    @include('partials.verse-bar')

    <main class="flex-grow-1 py-4">
        @yield('content')
    </main>

    <footer class="border-top py-3 small text-body-secondary site-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>
                {{ config('app.name') }} · Autoriõigused kuuluvad materjalide autoritele või teistele õiguste omajatele,
                kui ei ole märgitud teisiti.
            </span>
            <span class="d-flex flex-wrap column-gap-3">
                <a href="{{ route('copyright') }}" class="link-secondary">Autoriõigus</a>
                <a href="{{ route('privacy') }}" class="link-secondary">Privaatsus</a>
                {{-- Avab küpsiste nõusoleku dialoogi uuesti (resources/js/cookie-consent.js) --}}
                <button type="button" class="btn btn-sm btn-link link-secondary p-0 border-0" data-cookie-settings>Küpsiste seaded</button>
            </span>
            {{-- Halduse link on alati nähtav; sisselogimata kasutaja suunatakse sisselogimislehele --}}
            <a href="{{ route('admin.dashboard') }}" class="link-secondary" rel="nofollow">Haldus</a>
        </div>
    </footer>

    @include('partials.cookie-consent')
    @include('layouts.partials.scripts')
</body>
</html>

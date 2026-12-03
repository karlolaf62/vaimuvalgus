<!doctype html>
<html lang="et">
<head>
    @include('layouts.partials.head')
</head>
<body class="admin-body">
    {{-- Administreerimisliidese paigutus --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">{{ config('app.name') }} · haldus</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                    aria-controls="adminNav" aria-expanded="false" aria-label="Menüü">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif"
                           href="{{ route('admin.dashboard') }}">Töölaud</a>
                    </li>
                    {{-- Menüüpunktid ilmuvad, kui vastavad marsruudid on olemas (2. etapp) --}}
                    @foreach ([
                        'admin.categories.index' => 'Kategooriad',
                        'admin.songs.index' => 'Laulud',
                        'admin.documents.index' => 'Dokumendid',
                        'admin.authors.index' => 'Autorid',
                        'admin.verses.index' => 'Salmid',
                    ] as $routeName => $label)
                        @if (Route::has($routeName))
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs(Str::beforeLast($routeName, '.').'.*')) active @endif"
                                   href="{{ route($routeName) }}">{{ $label }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}" target="_blank">Vaata saiti</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logi välja</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sulge"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sulge"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.scripts')
</body>
</html>

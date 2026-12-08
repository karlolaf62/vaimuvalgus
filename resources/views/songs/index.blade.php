@extends('layouts.app', ['title' => $category?->name ?? 'Laulud'])

@section('content')
<div class="container">
    <div class="reading mx-auto">
        <h1 class="h4 mb-3">
            {{ $category?->name ?? 'Laulud' }}
            @if ($category?->is_hidden)
                <span class="badge text-bg-warning align-middle fs-6">peidetud – avalikult nähtamatu</span>
            @endif
        </h1>

        {{-- Kategooriad --}}
        @if ($categories->isNotEmpty())
            <ul class="nav nav-pills flex-wrap gap-1 mb-3">
                <li class="nav-item">
                    <a class="nav-link py-1 @if (! $category) active @endif" href="{{ route('songs.index') }}">Kõik</a>
                </li>
                @foreach ($categories as $item)
                    <li class="nav-item">
                        <a class="nav-link py-1 @if ($category?->id === $item->id) active @endif"
                           href="{{ route('songs.category', $item->slug) }}">{{ $item->name }}</a>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Otsing --}}
        <form method="GET" class="mb-4" role="search">
            <div class="input-group">
                <input type="search" name="q" value="{{ $search }}" class="form-control" data-clear-search
                       placeholder="Otsi pealkirja, märksõna või numbri järgi" aria-label="Otsi laulu">
                <button type="submit" class="btn btn-outline-primary">Otsi</button>
            </div>
        </form>

        @if ($groups->isNotEmpty())
            <div class="letter-list">
                @foreach ($groups as $letter => $items)
                    <section class="letter-group">
                        <h2 class="letter-group-letter">{{ $letter }}</h2>
                        <ul class="letter-group-items">
                            @foreach ($items as $song)
                                <li class="py-1 d-flex justify-content-between gap-2">
                                    <a href="{{ route('songs.show', $song->slug) }}">{{ $song->title }}</a>
                                    <span class="small text-body-secondary text-nowrap">
                                        @if ($song->source_number)
                                            nr {{ $song->source_number }}
                                        @endif
                                        @if ($song->music_key)
                                            · {{ $song->music_key }}
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        @else
            <p class="text-body-secondary">
                {{ $search !== '' ? 'Otsingule vastavaid laule ei leitud.' : 'Laule pole veel lisatud.' }}
            </p>
        @endif
    </div>
</div>
@endsection

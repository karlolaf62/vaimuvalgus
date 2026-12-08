@extends('layouts.app', ['title' => 'Autorid'])

@section('content')
<div class="container">
    <div class="reading mx-auto">
        <h1 class="h4 mb-3">Autorid</h1>

        {{-- Otsing --}}
        <form method="GET" class="mb-4" role="search">
            <div class="input-group">
                <input type="search" name="q" value="{{ $search }}" class="form-control" data-clear-search
                       placeholder="Otsi nime või märksõna järgi" aria-label="Otsi autorit">
                <button type="submit" class="btn btn-outline-primary">Otsi</button>
            </div>
        </form>

        @if ($groups->isNotEmpty())
            <div class="letter-list">
                @foreach ($groups as $letter => $items)
                    <section class="letter-group">
                        <h2 class="letter-group-letter">{{ $letter }}</h2>
                        <ul class="letter-group-items">
                            @foreach ($items as $author)
                                <li class="d-flex gap-3 py-2 position-relative">
                                    <div class="flex-shrink-0" style="width: 3rem">
                                        @if ($author->photo)
                                            <img src="{{ $author->photoUrl() }}" alt="" width="48" height="64"
                                                 class="rounded border object-fit-cover" loading="lazy">
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('authors.show', $author->slug) }}" class="stretched-link fw-semibold">{{ $author->name }}</a>
                                        @if ($author->lifespan() || $author->occupation)
                                            <div class="small text-body-secondary">
                                                {{ $author->lifespan() }}
                                                @if ($author->lifespan() && $author->occupation) · @endif
                                                {{ $author->occupation }}
                                            </div>
                                        @endif
                                        @if ($author->summary)
                                            <div class="small">{{ Str::limit($author->summary, 200) }}</div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        @else
            <p class="text-body-secondary">
                {{ $search !== '' ? 'Otsingule vastavaid autoreid ei leitud.' : 'Autoreid pole veel lisatud.' }}
            </p>
        @endif
    </div>
</div>
@endsection

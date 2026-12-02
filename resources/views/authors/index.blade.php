@extends('layouts.app', ['title' => 'Autorid'])

@section('content')
<div class="container">
    <div class="reading mx-auto">
        <h1 class="h3 mb-3">Autorid</h1>

        {{-- Otsing --}}
        <form method="GET" class="mb-4" role="search">
            <div class="input-group">
                <input type="search" name="q" value="{{ $search }}" class="form-control" data-clear-search
                       placeholder="Otsi nime või märksõna järgi" aria-label="Otsi autorit">
                <button type="submit" class="btn btn-outline-primary">Otsi</button>
            </div>
        </form>

        @forelse ($groups as $letter => $items)
            <h2 class="h6 text-body-secondary border-bottom pb-1 mt-4 mb-2">{{ $letter }}</h2>
            <ul class="list-unstyled mb-0">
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
        @empty
            <p class="text-body-secondary">
                {{ $search !== '' ? 'Otsingule vastavaid autoreid ei leitud.' : 'Autoreid pole veel lisatud.' }}
            </p>
        @endforelse
    </div>
</div>
@endsection

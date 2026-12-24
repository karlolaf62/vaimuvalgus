@extends('layouts.admin', ['title' => 'Laulud'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Laulud</h1>
    <a href="{{ route('admin.songs.create', ctype_digit((string) $filters['category']) ? ['category' => $filters['category']] : []) }}"
       class="btn btn-primary">Lisa laul</a>
</div>

{{-- Filtrid --}}
<form method="GET" action="{{ route('admin.songs.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-sm-6 col-lg-4">
        <label for="q" class="form-label small mb-1">Otsi pealkirjast või numbri järgi</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" data-clear-search>
    </div>
    <div class="col-sm-6 col-lg-3">
        <label for="category" class="form-label small mb-1">Kategooria</label>
        <select id="category" name="category" class="form-select">
            <option value="">Kõik kategooriad</option>
            <option value="none" @selected($filters['category'] === 'none')>— kategooriata —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6 col-lg-2">
        <label for="status" class="form-label small mb-1">Staatus</label>
        <select id="status" name="status" class="form-select">
            <option value="">Kõik</option>
            <option value="published" @selected($filters['status'] === 'published')>Avaldatud</option>
            <option value="draft" @selected($filters['status'] === 'draft')>Mustand</option>
        </select>
    </div>
    <div class="col-sm-6 col-lg-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary">Filtreeri</button>
        <a href="{{ route('admin.songs.index') }}" class="btn btn-outline-secondary">Tühjenda</a>
    </div>
</form>

@include('admin.partials.list-count', ['count' => $songs->total()])

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Pealkiri</th>
                    <th>Kategooria</th>
                    <th>Helistik</th>
                    <th>Allikas</th>
                    <th>Staatus</th>
                    <th>Muudetud</th>
                    <th class="text-end">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($songs as $song)
                    <tr>
                        <td><a href="{{ route('admin.songs.edit', $song) }}">{{ $song->title }}</a></td>
                        <td>{{ $song->category?->name ?? '—' }}</td>
                        <td>
                            {{ $song->music_key ?? '—' }}
                            @if ($song->capo)
                                <span class="small text-body-secondary">(capo {{ $song->capo }})</span>
                            @endif
                        </td>
                        <td class="small">
                            {{ $song->source }}@if ($song->source_number) nr {{ $song->source_number }}@endif
                        </td>
                        <td>
                            @if ($song->is_published)
                                <span class="badge text-bg-success">avaldatud</span>
                            @else
                                <span class="badge text-bg-secondary">mustand</span>
                            @endif
                        </td>
                        <td class="text-nowrap small">{{ $song->updated_at->format('d.m.Y H:i') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.songs.edit', $song) }}" class="btn btn-sm btn-outline-secondary">Muuda</a>
                            <form method="POST" action="{{ route('admin.songs.destroy', $song) }}" class="d-inline"
                                  data-confirm="Kas kustutada laul „{{ $song->title }}” koos viidetega?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary py-4">Laule pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $songs->links() }}
</div>
@endsection

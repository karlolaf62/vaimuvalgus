@extends('layouts.admin', ['title' => 'Dokumendid'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Dokumendid</h1>
    <a href="{{ route('admin.documents.create', ['category' => $filters['category']]) }}" class="btn btn-primary">
        Lisa dokument
    </a>
</div>

{{-- Filtrid --}}
<form method="GET" action="{{ route('admin.documents.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-sm-6 col-lg-4">
        <label for="q" class="form-label small mb-1">Otsi pealkirjast või peatükkidest</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" data-clear-search>
    </div>
    <div class="col-sm-6 col-lg-3">
        <label for="category" class="form-label small mb-1">Kategooria</label>
        <select id="category" name="category" class="form-select">
            <option value="">Kõik kategooriad</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($filters['category'] === $category->id)>{{ $category->name }}</option>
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
        <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">Tühjenda</a>
    </div>
</form>

@unless ($filters['category'])
    <p class="small text-body-secondary">Järjekorra muutmiseks vali kategooria.</p>
@endunless

@include('admin.partials.list-count', ['count' => $documents->total()])

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    @if ($filters['category'])
                        <th style="width: 6rem">Järjekord</th>
                    @endif
                    <th>Pealkiri</th>
                    <th>Kategooria</th>
                    <th>Staatus</th>
                    <th>Muudetud</th>
                    <th class="text-end">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $document)
                    <tr>
                        @if ($filters['category'])
                            <td class="text-nowrap">
                                @include('admin.partials.move-buttons', [
                                    'upUrl' => route('admin.documents.move', [$document, 'up']),
                                    'downUrl' => route('admin.documents.move', [$document, 'down']),
                                    'isFirst' => $loop->first && $documents->onFirstPage(),
                                    'isLast' => $loop->last && ! $documents->hasMorePages(),
                                ])
                            </td>
                        @endif
                        <td>
                            <a href="{{ route('admin.documents.edit', $document) }}">{{ $document->title }}</a>
                        </td>
                        <td>{{ $document->category->name }}</td>
                        <td>
                            @if ($document->is_published)
                                <span class="badge text-bg-success">avaldatud</span>
                            @else
                                <span class="badge text-bg-secondary">mustand</span>
                            @endif
                        </td>
                        <td class="text-nowrap small">{{ $document->updated_at->format('d.m.Y H:i') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.documents.edit', $document) }}" class="btn btn-sm btn-outline-secondary">Muuda</a>
                            <form method="POST" action="{{ route('admin.documents.destroy', $document) }}" class="d-inline"
                                  data-confirm="Kas kustutada dokument „{{ $document->title }}” koos piltide ja viidetega?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">Dokumente pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $documents->links() }}
</div>
@endsection

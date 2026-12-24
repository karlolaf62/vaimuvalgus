@extends('layouts.admin', ['title' => 'Autorid'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Autorid</h1>
    <a href="{{ route('admin.authors.create') }}" class="btn btn-primary">Lisa autor</a>
</div>

{{-- Filtrid --}}
<form method="GET" action="{{ route('admin.authors.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-sm-6 col-lg-4">
        <label for="q" class="form-label small mb-1">Otsi nime järgi</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" data-clear-search>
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
        <a href="{{ route('admin.authors.index') }}" class="btn btn-outline-secondary">Tühjenda</a>
    </div>
</form>

@include('admin.partials.list-count', ['count' => $authors->total()])

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 3.5rem"></th>
                    <th>Nimi</th>
                    <th>Eluaastad</th>
                    <th class="text-center">Laule</th>
                    <th class="text-center">Dokumente</th>
                    <th>Staatus</th>
                    <th class="text-end">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($authors as $author)
                    <tr>
                        <td>
                            @if ($author->photo)
                                <img src="{{ $author->photoUrl() }}" alt="" width="36" height="48" class="rounded border object-fit-cover">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.authors.edit', $author) }}">{{ $author->sort_name }}</a>
                            @if ($author->occupation)
                                <div class="small text-body-secondary">{{ $author->occupation }}</div>
                            @endif
                        </td>
                        <td class="small">{{ $author->lifespan() ?? '—' }}</td>
                        <td class="text-center">{{ $author->songs_count }}</td>
                        <td class="text-center">{{ $author->documents_count }}</td>
                        <td>
                            @if ($author->is_published)
                                <span class="badge text-bg-success">avaldatud</span>
                            @else
                                <span class="badge text-bg-secondary">mustand</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.authors.edit', $author) }}" class="btn btn-sm btn-outline-secondary">Muuda</a>
                            <form method="POST" action="{{ route('admin.authors.destroy', $author) }}" class="d-inline"
                                  data-confirm="Kas kustutada autor „{{ $author->name }}” koos portree, viidete ja seostega?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-body-secondary py-4">Autoreid pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $authors->links() }}
</div>
@endsection

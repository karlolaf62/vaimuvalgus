@extends('layouts.admin', ['title' => 'Muuda autorit'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h4 mb-0">Muuda autorit</h1>
    {{-- Avalik autori leht lisandub hiljem --}}
    @if (Route::has('authors.show'))
        <a href="{{ route('authors.show', $author->slug) }}" target="_blank" class="btn btn-outline-secondary ms-auto">Vaata saidil</a>
    @endif
    <form method="POST" action="{{ route('admin.authors.destroy', $author) }}" class="@unless (Route::has('authors.show')) ms-auto @endunless"
          data-confirm="Kas kustutada autor „{{ $author->name }}” koos portree, viidete ja seostega?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Kustuta autor</button>
    </form>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.authors.update', $author) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.authors._form')
        </form>
    </div>
</div>

@include('admin.links._manage', ['linkable' => $author, 'linkableType' => 'author'])

{{-- Seotud laulud ja dokumendid (seoseid lisatakse laulu/dokumendi muutmislehel) --}}
<div class="row g-3 mt-1">
    @foreach ([
        'Laulud' => [$author->songs, 'admin.songs.edit'],
        'Dokumendid' => [$author->documents, 'admin.documents.edit'],
    ] as $heading => [$items, $editRoute])
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">{{ $heading }}</div>
                <ul class="list-group list-group-flush">
                    @forelse ($items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route($editRoute, $item) }}">{{ $item->title }}</a>
                            <span class="badge text-bg-light border">{{ App\Enums\AuthorRole::from($item->pivot->role)->label() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-body-secondary">Seoseid pole.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection

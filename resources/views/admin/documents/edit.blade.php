@extends('layouts.admin', ['title' => 'Muuda dokumenti'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Muuda dokumenti</h1>
    <a href="{{ route('documents.show', $document->slug) }}" target="_blank" class="btn btn-outline-secondary ms-auto">Vaata saidil</a>
    <form method="POST" action="{{ route('admin.documents.destroy', $document) }}"
          data-confirm="Kas kustutada dokument „{{ $document->title }}” koos piltide ja viidetega?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Kustuta dokument</button>
    </form>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.documents.update', $document) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.documents._form')
        </form>
    </div>
</div>

<div class="mb-4">
    @include('admin.authorables._manage', ['authorable' => $document, 'authorableType' => 'document'])
</div>

@include('admin.links._manage', ['linkable' => $document, 'linkableType' => 'document'])

<div class="mt-4">
    @include('admin.chapters._manage', ['document' => $document])
</div>
@endsection

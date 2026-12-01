@extends('layouts.admin', ['title' => 'Muuda laulu'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Muuda laulu</h1>
    <a href="{{ route('songs.show', $song->slug) }}" target="_blank" class="btn btn-outline-secondary ms-auto">Vaata saidil</a>
    <form method="POST" action="{{ route('admin.songs.destroy', $song) }}"
          data-confirm="Kas kustutada laul „{{ $song->title }}” koos viidetega?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Kustuta laul</button>
    </form>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.songs.update', $song) }}">
            @method('PUT')
            @include('admin.songs._form')
        </form>
    </div>
</div>

<div class="mb-4">
    @include('admin.authorables._manage', ['authorable' => $song, 'authorableType' => 'song'])
</div>

@include('admin.links._manage', ['linkable' => $song, 'linkableType' => 'song'])
@endsection

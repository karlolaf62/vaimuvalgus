@extends('layouts.admin', ['title' => 'Muuda kategooriat'])

@section('content')
<div class="row">
    <div class="col-lg-8 col-xl-6">
        <h1 class="h3 mb-4">Muuda kategooriat</h1>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @method('PUT')
                    @include('admin.categories._form')
                </form>
            </div>
        </div>

        {{-- Kustutamine: lubatud ainult tühja kategooria puhul (kontrollitakse ka serveris) --}}
        <div class="card border-danger-subtle">
            <div class="card-body">
                <h2 class="h6">Kustuta kategooria</h2>

                @if ($hasContent)
                    <p class="small text-body-secondary mb-2">
                        Kategooriat ei saa kustutada, sest selles on
                        @if ($documentsCount) {{ $documentsCount }} dokumenti @endif
                        @if ($documentsCount && $songsCount) ja @endif
                        @if ($songsCount) {{ $songsCount }} laulu @endif.
                        Vii sisu enne teise kategooriasse või kustuta see.
                    </p>
                    @if ($songsCount)
                        <a href="{{ route('admin.songs.index', ['category' => $category->id]) }}" class="btn btn-sm btn-outline-secondary">Näita laule</a>
                    @endif
                    @if ($documentsCount)
                        <a href="{{ route('admin.documents.index', ['category' => $category->id]) }}" class="btn btn-sm btn-outline-secondary">Näita dokumente</a>
                    @endif
                @else
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                          data-confirm="Kas kustutada kategooria „{{ $category->name }}”?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta kategooria</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

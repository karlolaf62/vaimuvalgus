@extends('layouts.app', ['description' => 'Kristlik infoportaal: dokumendid ja laulud.'])

@section('content')
<div class="container">
    {{-- Viimati lisatud dokumendid --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-baseline mb-3">
            <h1 class="h4 mb-0">Viimati lisatud</h1>
            <a href="{{ route('documents.index') }}" class="small">Kõik dokumendid →</a>
        </div>

        @if ($latestDocuments->isNotEmpty())
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @foreach ($latestDocuments as $document)
                    <div class="col">
                        @include('documents._card', ['document' => $document, 'showCategory' => true])
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-body-secondary">Dokumente pole veel avaldatud.</p>
        @endif
    </section>

    <div class="row g-4">
        {{-- Laulude kategooriad --}}
        <section class="col-md-6">
            <h2 class="h5 mb-3">Laulud</h2>
            <div class="list-group">
                <a href="{{ route('songs.index') }}" class="list-group-item list-group-item-action fw-semibold">Kõik laulud</a>
                @foreach ($songCategories as $category)
                    <a href="{{ route('songs.category', $category->slug) }}" class="list-group-item list-group-item-action">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Dokumentide kategooriad --}}
        @if ($documentCategories->isNotEmpty())
            <section class="col-md-6">
                <h2 class="h5 mb-3">Dokumendid</h2>
                <div class="list-group">
                    @foreach ($documentCategories as $category)
                        <a href="{{ route('documents.category', $category->slug) }}" class="list-group-item list-group-item-action">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection

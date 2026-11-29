@extends('layouts.app', [
    'title' => $document->title,
    'description' => $document->summary,
    'image' => $document->headerImageUrl(),
])

@section('content')
<div class="container">
    <article class="reading mx-auto document">
        <nav class="small mb-2" aria-label="Asukoht">
            <a href="{{ route('documents.index') }}">Dokumendid</a>
            / <a href="{{ route('documents.category', $document->category->slug) }}">{{ $document->category->name }}</a>
        </nav>

        <h1 class="mb-3">
            {{ $document->title }}
            @unless ($document->is_published)
                <span class="badge text-bg-warning align-middle fs-6">mustand – avalikult nähtamatu</span>
            @endunless
            @if ($document->is_published && $document->category->is_hidden)
                <span class="badge text-bg-warning align-middle fs-6">peidetud kategoorias – avalikult nähtamatu</span>
            @endif
        </h1>

        @auth
            <p class="small"><a href="{{ route('admin.documents.edit', $document) }}">Muuda halduses</a></p>
        @endauth

        @if ($document->header_image)
            <img src="{{ $document->headerImageUrl() }}" alt="" class="img-fluid rounded mb-4 document-header-image">
        @endif

        @if ($document->summary)
            <p class="lead">{{ $document->summary }}</p>
        @endif

        {{-- Tekst on salvestamisel puhastatud (App\Support\HtmlCleaner::document) --}}
        <div class="document-body">
            {!! $document->body !!}
        </div>

        @if ($document->links->isNotEmpty())
            <section class="mt-5 pt-3 border-top">
                <h2 class="h5">Viited</h2>
                <ul class="list-unstyled mb-0">
                    @foreach ($document->links as $link)
                        <li class="mb-2">
                            <a href="{{ $link->href() }}" target="_blank" rel="noopener">{{ $link->label }}</a>
                            @if ($link->isFile())
                                @include('partials.pdf-badge', ['link' => $link])
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</div>
@endsection

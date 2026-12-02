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

        {{-- Autorid (autor, koostaja, tõlkija) lingiga autori lehele --}}
        @php($credits = App\Support\Credits::build($document->authors, App\Enums\AuthorRole::forDocuments()))
        @if ($credits)
            <p class="text-body-secondary mb-3 document-credits">
                @include('partials.credits', ['credits' => $credits])
            </p>
        @endif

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

        {{-- Sisukord: peatükid / jutlused koos lingiga PDF-i leheküljele --}}
        @if ($document->chapters->isNotEmpty())
            @php($pdfUrl = $document->firstPdfLink()?->href())
            <section class="mt-5 pt-3 border-top" id="sisukord">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 mb-0">Sisukord <span class="text-body-secondary fw-normal small">({{ $document->chapters->count() }})</span></h2>
                    @if ($document->chapters->count() > 5)
                        <input type="search" class="form-control form-control-sm" style="max-width: 16rem"
                               placeholder="Filtreeri sisukorda" aria-label="Filtreeri sisukorda"
                               data-filter-list="#chapter-list">
                    @endif
                </div>

                <ol class="list-unstyled chapter-list mb-0" id="chapter-list">
                    @foreach ($document->chapters as $chapter)
                        <li class="chapter py-2 border-bottom" data-filter-item>
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <span class="text-body-secondary me-1">{{ $loop->iteration }}.</span>
                                    <strong>{{ $chapter->title }}</strong>
                                    @if ($chapter->bible_passage || $chapter->date)
                                        <div class="small text-body-secondary">
                                            {{ $chapter->bible_passage }}
                                            @if ($chapter->bible_passage && $chapter->date) · @endif
                                            {{ $chapter->date?->format('d.m.Y') }}
                                        </div>
                                    @endif
                                </div>
                                @if ($pageUrl = $chapter->pdfPageUrl($pdfUrl))
                                    <a href="{{ $pageUrl }}" target="_blank" rel="noopener" class="small text-nowrap">lk {{ $chapter->pdf_page }} →</a>
                                @endif
                            </div>
                            @if ($chapter->description)
                                <p class="small mb-0 mt-1">{!! nl2br(e($chapter->description)) !!}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
                <p class="text-body-secondary small mt-2" data-filter-empty hidden>Sisukorrast ei leitud.</p>
            </section>
        @endif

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

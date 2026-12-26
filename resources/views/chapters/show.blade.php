@extends('layouts.app', [
    'title' => $chapter->title.' – '.$document->title,
    'description' => $chapter->description,
])

@section('content')
<div class="container">
    <article class="reading mx-auto chapter-page">
        <nav class="small mb-2" aria-label="Asukoht">
            <a href="{{ route('documents.index') }}">Dokumendid</a>
            / <a href="{{ route('documents.category', $document->category->slug) }}">{{ $document->category->name }}</a>
            / <a href="{{ route('documents.show', $document->slug) }}#sisukord">{{ $document->title }}</a>
        </nav>

        <h1 class="h4 mb-2">
            {{ $chapter->title }}
            @unless ($document->isPubliclyVisible())
                <span class="badge text-bg-warning align-middle fs-6">eelvaade – avalikult nähtamatu</span>
            @endunless
        </h1>

        @php($credits = App\Support\Credits::build($document->authors, App\Enums\AuthorRole::forDocuments()))
        @if ($credits)
            <p class="text-body-secondary mb-1 document-credits">
                @include('partials.credits', ['credits' => $credits])
            </p>
        @endif

        @if ($chapter->bible_passage || $chapter->date || $chapter->pdf_page)
            <p class="small text-body-secondary mb-3">
                {{ collect([
                    $chapter->bible_passage,
                    $chapter->date?->format('d.m.Y'),
                    $chapter->pdf_page ? 'lk '.$chapter->pdf_page : null,
                ])->filter()->implode(' · ') }}
            </p>
        @endif

        @auth
            <p class="small"><a href="{{ route('admin.chapters.edit', $chapter) }}">Muuda halduses</a></p>
        @endauth

        <p class="small text-body-secondary border-start border-3 ps-2 mb-4">
            Tekst on masinkirjast arvutiga tuvastatud ja selles võib olla vigu.
            Hallid numbrid näitavad algse lehekülje algust,
            [?] ebakindlat sõna ja [...] loetamatut kohta.
        </p>

        {{-- Tekst on puhastatud: impordil python/tark_sql.py, halduses App\Support\ChapterText --}}
        <div class="chapter-body">
            {!! $chapter->body !!}
        </div>

        @if ($previous || $next)
            <nav class="d-flex justify-content-between gap-3 mt-5 pt-3 border-top" aria-label="Teised jutlused">
                <div>
                    @if ($previous)
                        <a href="{{ route('chapters.show', $previous->urlKey()) }}" rel="prev">← {{ $previous->title }}</a>
                    @endif
                </div>
                <div class="text-end">
                    @if ($next)
                        <a href="{{ route('chapters.show', $next->urlKey()) }}" rel="next">{{ $next->title }} →</a>
                    @endif
                </div>
            </nav>
        @endif
    </article>
</div>
@endsection

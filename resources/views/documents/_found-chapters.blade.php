{{-- Otsingus leitud peatükid (jutlused) koos tekstikatkega. Parameetrid: $foundChapters (paginaator), $searchWords --}}
<section class="mt-4" id="jutlused">
    <h2 class="h5 mb-2">Leitud jutlused <span class="text-body-secondary fw-normal small">({{ $foundChapters->total() }})</span></h2>

    <ol class="list-unstyled mb-3">
        @foreach ($foundChapters as $chapter)
            <li class="py-2 border-bottom">
                <a href="{{ $chapter->body ? route('chapters.show', $chapter->urlKey()) : route('documents.show', $chapter->document->slug) }}"
                   class="fw-bold">{{ $chapter->title }}</a>
                <div class="small text-body-secondary">
                    {{ $chapter->document->title }}
                    @if ($chapter->bible_passage) · {{ $chapter->bible_passage }} @endif
                    @if ($chapter->pdf_page) · lk {{ $chapter->pdf_page }} @endif
                </div>
                @if ($snippet = App\Support\ChapterSearch::snippet($chapter, $searchWords))
                    <p class="small mb-0 mt-1">{{ $snippet }}</p>
                @elseif ($chapter->description)
                    <p class="small mb-0 mt-1">{{ Str::limit($chapter->description, 260) }}</p>
                @endif
            </li>
        @endforeach
    </ol>

    {{ $foundChapters->links() }}
</section>

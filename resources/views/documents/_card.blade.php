{{-- Dokumendi kaart loendis (parameeter: $document; $showCategory = kas näidata kategooriat) --}}
<article class="card h-100 document-card">
    @if ($document->header_image)
        <a href="{{ route('documents.show', $document->slug) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $document->headerImageUrl() }}" alt="" class="card-img-top" loading="lazy">
        </a>
    @endif
    <div class="card-body">
        @if ($showCategory ?? false)
            <div class="small text-body-secondary mb-1">{{ $document->category->name }}</div>
        @endif
        <h3 class="h5 card-title mb-2">
            <a href="{{ route('documents.show', $document->slug) }}" class="stretched-link text-decoration-none">{{ $document->title }}</a>
        </h3>
        @if ($document->summary)
            <p class="card-text text-body-secondary mb-0">{{ Str::limit($document->summary, 180) }}</p>
        @endif
    </div>
</article>

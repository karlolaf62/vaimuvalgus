@extends('layouts.app', ['title' => $song->title])

@section('body_class', 'song-page')

@section('content')
<div class="container">
    <article id="song" class="song reading mx-auto"
             data-song-id="{{ $song->id }}"
             data-key="{{ $song->music_key }}"
             data-scroll-speed="{{ $song->scroll_speed }}">

        <header class="mb-3 song-header">
            <nav class="small mb-1 no-print" aria-label="Asukoht">
                <a href="{{ route('songs.index') }}">Laulud</a>
                @if ($song->category)
                    / <a href="{{ route('songs.category', $song->category->slug) }}">{{ $song->category->name }}</a>
                @endif
            </nav>

            <h1 class="h4 mb-1">
                {{ $song->title }}
                @unless ($song->is_published)
                    <span class="badge text-bg-warning align-middle fs-6 no-print">mustand – avalikult nähtamatu</span>
                @endunless
                @if ($song->is_published && $song->category?->is_hidden)
                    <span class="badge text-bg-warning align-middle fs-6 no-print">peidetud kategoorias – avalikult nähtamatu</span>
                @endif
            </h1>

            <div class="small text-body-secondary">
                @if ($song->music_key)
                    Helistik: <strong data-key-label>{{ $song->music_key }}</strong>
                @endif
                @if ($song->capo)
                    · capo {{ $song->capo }}
                @endif
            </div>

            @auth
                <a href="{{ route('admin.songs.edit', $song) }}" class="small no-print">Muuda halduses</a>
            @endauth
        </header>

        {{-- Tööriistariba (resources/js/song.js); täisekraanil kinnitatud ekraani alla --}}
        <div class="song-toolbar no-print d-flex flex-wrap align-items-center gap-2 py-2 mb-3" role="toolbar" aria-label="Laulu tööriistad">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-action="chords" aria-pressed="true"
                    title="Näita või peida akordid">Akordid</button>

            <div class="btn-group btn-group-sm" role="group" aria-label="Transponeerimine">
                <button type="button" class="btn btn-outline-secondary" data-action="transpose-down" title="Pooltoon madalamale">−♭</button>
                <span class="btn btn-outline-secondary disabled text-body" data-transpose-label>0</span>
                <button type="button" class="btn btn-outline-secondary" data-action="transpose-up" title="Pooltoon kõrgemale">♯+</button>
                <button type="button" class="btn btn-outline-secondary" data-action="transpose-reset" title="Algne helistik">↺</button>
            </div>

            <div class="btn-group btn-group-sm" role="group" aria-label="Kirja suurus">
                <button type="button" class="btn btn-outline-secondary" data-action="font-down" title="Väiksem kiri">A−</button>
                <button type="button" class="btn btn-outline-secondary" data-action="font-up" title="Suurem kiri">A+</button>
            </div>

            <div class="btn-group btn-group-sm" role="group" aria-label="Automaatne kerimine">
                <button type="button" class="btn btn-outline-secondary" data-action="scroll-toggle" title="Automaatne kerimine (tühik)">▶ Keri</button>
                <button type="button" class="btn btn-outline-secondary" data-action="scroll-slower" title="Aeglasemalt (↓)">−</button>
                <span class="btn btn-outline-secondary disabled text-body" data-scroll-label>3</span>
                <button type="button" class="btn btn-outline-secondary" data-action="scroll-faster" title="Kiiremini (↑)">+</button>
            </div>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-action="presentation" title="Täisekraan / esitlusrežiim">⛶ Täisekraan</button>

            <div class="dropdown">
                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">⋯</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    {{-- Näidatakse ainult siis, kui laulus on refrääni viiteid (muidu ei muudaks valik midagi) --}}
                    @if ($song->hasChorusRefs())
                        <li><button type="button" class="dropdown-item" data-action="full-chorus" aria-pressed="false">Refrään täielikult</button></li>
                    @endif
                    <li><button type="button" class="dropdown-item" data-action="two-columns" aria-pressed="false">Prindi kahes veerus</button></li>
                    <li><button type="button" class="dropdown-item" data-action="theme" aria-pressed="false">Tume taust</button></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><button type="button" class="dropdown-item" data-action="print">Prindi</button></li>
                </ul>
            </div>
        </div>

        {{-- Sõnad (puhastatud salvestamisel, akordid teisendatud App\Support\ChordRenderer abil) --}}
        <div class="song-lyrics" data-lyrics>
            {!! $lyrics !!}
        </div>

        @php
            // Seotud autorid (lingiga autori lehele); kui rollis autorit pole, näidatakse tekstivälja
            $credits = App\Support\Credits::build($song->authors, App\Enums\AuthorRole::forSongs(), [
                'lyrics' => $song->lyrics_author,
                'music' => $song->music_author,
                'translation' => $song->translator,
            ]);
            $source = trim($song->source.($song->source_number ? ' nr '.$song->source_number : ''));
            $hasMeta = $credits || $source !== '';
        @endphp

        {{-- Autorid ja allikas; prinditud lehel paremal saidi domeen (ekraanil peidetud) --}}
        <footer class="song-meta small text-body-secondary mt-4 pt-2 border-top d-flex flex-wrap justify-content-between gap-2 {{ $hasMeta ? '' : 'd-none d-print-flex' }}">
            <div>
                @include('partials.credits', ['credits' => $credits])
                @if ($source !== '')
                    <span class="me-3">Allikas: {{ $source }}</span>
                @endif
            </div>
            <span class="d-none d-print-inline ms-auto">{{ parse_url(config('app.url'), PHP_URL_HOST) }}</span>
        </footer>

        @if ($song->links->isNotEmpty())
            <section class="song-links mt-4 no-print">
                <h2 class="h6">Viited</h2>
                <ul class="list-unstyled mb-0">
                    @foreach ($song->links as $link)
                        <li class="mb-1">@include('partials.link', ['link' => $link])</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</div>
@endsection

@push('scripts')
    <script type="module" src="{{ App\Support\Asset::url('build/js/song.js') }}"></script>
@endpush

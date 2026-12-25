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
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="modal" data-bs-target="#transpose-modal"
                        title="Transponeeri helistikku või intervalli võrra"><span data-transpose-label>{{ $song->music_key ?? '0' }}</span></button>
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
                <ul class="list-unstyled mb-0 link-list">
                    @foreach ($song->links as $link)
                        <li>@include('partials.link', ['link' => $link])</li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- Transponeerimise dialoog MuseScore'i eeskujul; valikud täidab resources/js/song.js --}}
        <div class="modal fade no-print" id="transpose-modal" tabindex="-1" aria-labelledby="transpose-title" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="transpose-title">Transponeeri</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Sulge"></button>
                    </div>
                    <div class="modal-body">
                        <fieldset data-transpose-key-mode>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="mode" id="transpose-mode-key" value="key" checked>
                                <label class="form-check-label" for="transpose-mode-key">Helistikku</label>
                            </div>
                            <div class="ms-4 mb-3">
                                <select class="form-select" name="key" aria-label="Uus helistik (mažoor / minoor)"></select>
                                @unless ($song->music_key)
                                    <div class="form-text">Laulu helistik pole märgitud, kasuta intervalli.</div>
                                @endunless
                            </div>
                        </fieldset>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="mode" id="transpose-mode-interval" value="interval">
                            <label class="form-check-label" for="transpose-mode-interval">Intervalli võrra</label>
                        </div>
                        <div class="ms-4">
                            <div class="mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="direction" id="transpose-up" value="up" checked>
                                    <label class="form-check-label" for="transpose-up">Üles</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="direction" id="transpose-down" value="down">
                                    <label class="form-check-label" for="transpose-down">Alla</label>
                                </div>
                            </div>
                            <select class="form-select" name="interval" aria-label="Intervall"></select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary me-auto" data-action="transpose-reset" data-bs-dismiss="modal">Algne helistik</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tühista</button>
                        <button type="submit" class="btn btn-primary">Transponeeri</button>
                    </div>
                </form>
            </div>
        </div>
    </article>
</div>
@endsection

@push('scripts')
    <script type="module" src="{{ App\Support\Asset::url('build/js/song.js') }}"></script>
@endpush

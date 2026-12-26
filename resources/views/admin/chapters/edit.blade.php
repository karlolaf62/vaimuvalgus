@extends('layouts.admin', ['title' => 'Muuda peatükki'])

@section('content')
<nav class="small mb-2" aria-label="Asukoht">
    <a href="{{ route('admin.documents.edit', $chapter->document) }}#chapters">← {{ $chapter->document->title }}</a>
</nav>

<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <h1 class="h4 mb-0 me-auto">Muuda peatükki: {{ $chapter->title }}</h1>
    @if ($previous)
        <a href="{{ route('admin.chapters.edit', $previous) }}" class="btn btn-sm btn-outline-secondary" title="{{ $previous->title }}">← Eelmine</a>
    @endif
    @if ($next)
        <a href="{{ route('admin.chapters.edit', $next) }}" class="btn btn-sm btn-outline-secondary" title="{{ $next->title }}">Järgmine →</a>
    @endif
    @if ($chapter->body)
        <a href="{{ route('chapters.show', $chapter->urlKey()) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Vaata saidil</a>
    @endif
</div>

<form method="POST" action="{{ route('admin.chapters.update-text', $chapter) }}" class="card card-body">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="mb-3">
                <label for="title" class="form-label">Pealkiri</label>
                <input type="text" id="title" name="title" value="{{ old('title', $chapter->title) }}"
                       class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Tekst</label>
                {{-- TinyMCE redaktor (resources/js/editor.js); tähised: App\Support\ChapterText --}}
                <textarea id="body" name="body" rows="25" data-editor="chapter"
                          data-base-url="{{ asset('vendor/tinymce') }}"
                          class="form-control @error('body') is-invalid @enderror">{{ old('body', App\Support\ChapterText::toEditor($chapter->body)) }}</textarea>
                <div class="form-text">
                    <code>[35]</code> algse lehekülje 35 algus,
                    <code>[?]</code> ebakindel sõna (parandamisel kustuta),
                    <code>[...]</code> loetamatu koht.
                </div>
                @error('body')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mb-3">
                <label for="bible_passage" class="form-label">Kirjakoht</label>
                <input type="text" id="bible_passage" name="bible_passage" maxlength="255" placeholder="nt Lk 15:11–32"
                       value="{{ old('bible_passage', $chapter->bible_passage) }}"
                       class="form-control @error('bible_passage') is-invalid @enderror">
                @error('bible_passage')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-2 mb-3">
                <div class="col-7">
                    <label for="date" class="form-label">Kuupäev</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $chapter->date?->format('Y-m-d')) }}"
                           class="form-control @error('date') is-invalid @enderror">
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-5">
                    <label for="pdf_page" class="form-label">Lehekülg</label>
                    <input type="number" id="pdf_page" name="pdf_page" min="1" max="100000"
                           value="{{ old('pdf_page', $chapter->pdf_page) }}"
                           class="form-control @error('pdf_page') is-invalid @enderror">
                    @error('pdf_page')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Lühikirjeldus</label>
                <textarea id="description" name="description" rows="6" maxlength="2000"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $chapter->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check form-switch">
                <input type="hidden" name="protect_text" value="0">
                <input class="form-check-input" type="checkbox" role="switch" id="protect_text" name="protect_text" value="1"
                       @checked(old('protect_text', $chapter->text_edited_at !== null))>
                <label class="form-check-label" for="protect_text">Kaitse teksti Wordi impordi eest</label>
            </div>
            <div class="form-text">
                Lülitub teksti muutmisel ise sisse: järgmine import jätab selle teksti vahele.
                Välja lülitades asendab järgmine import teksti Wordi faili omaga.
                @if ($chapter->text_edited_at)
                    <br>Kaitstud alates {{ $chapter->text_edited_at->timezone('Europe/Tallinn')->format('d.m.Y H:i') }}.
                @endif
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary">Salvesta</button>
        <a href="{{ route('admin.documents.edit', $chapter->document) }}#chapters" class="btn btn-outline-secondary">Tagasi dokumendi juurde</a>
    </div>
</form>

@push('scripts')
    <script src="{{ App\Support\Asset::url('vendor/tinymce/tinymce.min.js') }}"></script>
    <script type="module" src="{{ App\Support\Asset::url('build/js/editor.js') }}"></script>
@endpush
@endsection

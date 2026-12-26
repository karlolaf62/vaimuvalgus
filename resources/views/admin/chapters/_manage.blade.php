{{-- Dokumendi peatükkide (jutluste) haldus muutmislehel. Parameeter: $document (laaditud: chapters, links) --}}
@php
    $addErrors = $errors->getBag('chapter');
    $bulkErrors = $errors->getBag('chapterBulk');
    $pdfLink = $document->firstPdfLink();
@endphp

<div class="card mb-4" id="chapters">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Peatükid / jutlused</span>
        <span class="badge text-bg-secondary">{{ $document->chapters->count() }}</span>
    </div>

    <div class="card-body small text-body-secondary pb-0">
        Peatükid on valikulised: lühikirjeldused aitavad leida õiget kohta suurest PDF-ist ja on otsingus leitavad.
        @if ($pdfLink)
            Lehekülje number viitab failile <strong>{{ $pdfLink->original_filename }}</strong> (esimene PDF-viide).
        @else
            Leheküljelingid hakkavad tööle, kui dokumendile on lisatud PDF-viide.
        @endif
        Täisteksti saab muuta nupuga „Muuda teksti”; muudetud teksti järgmine Wordi import üle ei kirjuta.
    </div>

    <ul class="list-group list-group-flush mt-2">
        @forelse ($document->chapters as $chapter)
            @php($bag = $errors->getBag('chapter'.$chapter->id))
            <li class="list-group-item">
                <div class="d-flex flex-wrap align-items-start gap-2">
                    @include('admin.partials.move-buttons', [
                        'upUrl' => route('admin.chapters.move', [$chapter, 'up']),
                        'downUrl' => route('admin.chapters.move', [$chapter, 'down']),
                        'isFirst' => $loop->first,
                        'isLast' => $loop->last,
                    ])

                    <div class="flex-grow-1" style="min-width: 12rem">
                        <span class="text-body-secondary me-1">{{ $loop->iteration }}.</span>
                        <strong>{{ $chapter->title }}</strong>
                        <span class="small text-body-secondary">
                            @if ($chapter->bible_passage) · {{ $chapter->bible_passage }} @endif
                            @if ($chapter->date) · {{ $chapter->date->format('d.m.Y') }} @endif
                            @if ($chapter->pdf_page) · lk {{ $chapter->pdf_page }} @endif
                            @if ($chapter->has_text) · <a href="{{ route('chapters.show', $chapter->urlKey()) }}" target="_blank">täistekst</a> @endif
                            @if ($chapter->text_edited_at) · muudetud halduses @endif
                        </span>
                        @if ($chapter->description)
                            <div class="small text-body-secondary">{{ Str::limit($chapter->description, 160) }}</div>
                        @endif
                    </div>

                    <a href="{{ route('admin.chapters.edit', $chapter) }}" class="btn btn-sm btn-outline-primary">Muuda teksti</a>
                    <form method="POST" action="{{ route('admin.chapters.destroy', $chapter) }}"
                          data-confirm="Kas kustutada peatükk „{{ $chapter->title }}”?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                    </form>
                </div>

                {{-- Muutmine (avaneb klikiga; vea korral avatud) --}}
                <details class="mt-2" @if ($bag->any()) open @endif>
                    <summary class="small">Muuda</summary>
                    <form method="POST" action="{{ route('admin.chapters.update', $chapter) }}" class="mt-2">
                        @csrf
                        @method('PUT')
                        @include('admin.chapters._fields', ['chapter' => $chapter, 'bag' => $bag, 'prefix' => 'chapter'.$chapter->id])
                        <button type="submit" class="btn btn-sm btn-primary mt-2">Salvesta</button>
                    </form>
                </details>
            </li>
        @empty
            <li class="list-group-item text-body-secondary">Peatükke pole.</li>
        @endforelse
    </ul>

    {{-- Ühe peatüki lisamine --}}
    <div class="card-body border-top">
        <h2 class="h6 mb-3">Lisa peatükk</h2>
        <form method="POST" action="{{ route('admin.chapters.store', $document) }}">
            @csrf
            @include('admin.chapters._fields', ['chapter' => null, 'bag' => $addErrors, 'prefix' => 'new_chapter'])
            <button type="submit" class="btn btn-sm btn-primary mt-2">Lisa peatükk</button>
        </form>
    </div>

    {{-- Mitme peatüki lisamine loendist --}}
    <div class="card-body border-top">
        <details @if ($bulkErrors->any()) open @endif>
            <summary class="h6 mb-0">Lisa mitu korraga (kleebi loend)</summary>

            <form method="POST" action="{{ route('admin.chapters.bulk', $document) }}" class="mt-3">
                @csrf
                <p class="small text-body-secondary mb-2">
                    Üks peatükk real, lehekülg ja pealkiri eraldatud püstkriipsuga:
                    <code>lehekülg | pealkiri</code>.
                    Lehekülje võib jätta vahele; ilma püstkriipsuta rida on ainult pealkiri.
                    Peatükid lisatakse olemasolevate lõppu.
                </p>
                <textarea name="lines" rows="10" class="form-control font-monospace small @if ($bulkErrors->any()) is-invalid @endif"
                          placeholder="87 | Kadunud poeg&#10;95 | Halastaja samaarlane&#10;Advendiaja ootus">{{ $bulkErrors->any() ? old('lines') : '' }}</textarea>
                @if ($bulkErrors->any())
                    <div class="invalid-feedback">
                        <ul class="mb-0 ps-3">
                            @foreach ($bulkErrors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <button type="submit" class="btn btn-sm btn-primary mt-2">Lisa loendist</button>
            </form>
        </details>
    </div>
</div>

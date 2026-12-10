{{-- Peatüki väljad (lisamise ja muutmise vorm). Parameetrid: $chapter (Chapter|null), $bag (MessageBag), $prefix (id eesliide).
     Väljade nimed on kujul chapter[...], et need ei läheks segamini dokumendi vormi väljadega samal lehel. --}}
@php
    // Pärast valideerimisviga täidetakse sisestatud väärtustega ainult see vorm, kus viga tekkis
    $value = fn (string $field, $default = null) => $bag->any() ? old('chapter.'.$field, $default) : $default;
    $invalid = fn (string $field) => $bag->has('chapter.'.$field) ? 'is-invalid' : '';
@endphp

<div class="row g-2">
    <div class="col-8 col-md-4">
        <label for="{{ $prefix }}_title" class="form-label small mb-1">Pealkiri</label>
        <input type="text" id="{{ $prefix }}_title" name="chapter[title]" maxlength="255" required
               value="{{ $value('title', $chapter?->title) }}"
               class="form-control form-control-sm {{ $invalid('title') }}">
    </div>
    <div class="col-4 col-md-2">
        <label for="{{ $prefix }}_page" class="form-label small mb-1">Lk</label>
        <input type="number" id="{{ $prefix }}_page" name="chapter[pdf_page]" min="1" max="100000"
               value="{{ $value('pdf_page', $chapter?->pdf_page) }}" title="Lehekülg dokumendi esimeses PDF-is"
               class="form-control form-control-sm {{ $invalid('pdf_page') }}">
    </div>
    <div class="col-6 col-md-3">
        <label for="{{ $prefix }}_passage" class="form-label small mb-1">Kirjakoht</label>
        <input type="text" id="{{ $prefix }}_passage" name="chapter[bible_passage]" maxlength="255" placeholder="nt Lk 15:11–32"
               value="{{ $value('bible_passage', $chapter?->bible_passage) }}"
               class="form-control form-control-sm {{ $invalid('bible_passage') }}">
    </div>
    <div class="col-6 col-md-3">
        <label for="{{ $prefix }}_date" class="form-label small mb-1">Kuupäev</label>
        <input type="date" id="{{ $prefix }}_date" name="chapter[date]"
               value="{{ $value('date', $chapter?->date?->toDateString()) }}"
               class="form-control form-control-sm {{ $invalid('date') }}">
    </div>
    <div class="col-12">
        <label for="{{ $prefix }}_description" class="form-label small mb-1">Lühikirjeldus</label>
        <textarea id="{{ $prefix }}_description" name="chapter[description]" rows="2" maxlength="2000"
                  class="form-control form-control-sm {{ $invalid('description') }}">{{ $value('description', $chapter?->description) }}</textarea>
    </div>
    @if ($bag->any())
        <div class="col-12">
            <div class="invalid-feedback d-block">
                @foreach ($bag->all() as $message)
                    <div>{{ $message }}</div>
                @endforeach
            </div>
        </div>
    @endif
</div>

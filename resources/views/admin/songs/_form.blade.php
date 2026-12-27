{{-- Muusikapala vorm (kasutatakse lisamisel ja muutmisel) --}}
@csrf

<div class="row g-3">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Pealkiri</label>
            <input type="text" id="title" name="title" value="{{ old('title', $song->title) }}"
                   class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="lyrics" class="form-label">Sõnad</label>
            {{-- TinyMCE redaktor 'lyrics' seadistusega (akordide plugin: resources/js/tinymce/chords.js) --}}
            <textarea id="lyrics" name="lyrics" rows="20" data-editor="lyrics"
                      data-base-url="{{ asset('vendor/tinymce') }}"
                      class="form-control @error('lyrics') is-invalid @enderror">{{ old('lyrics', $song->lyrics) }}</textarea>
            <div class="form-text">
                Iga rida eraldi lõiguna (Enter). <b>Akord</b> (Ctrl+Shift+K) lisab akordi kursori kohale, topeltklikk akordil muudab seda.
                <b>Transponeeri</b> viib kogu laulu teise helistikku ja muudab ka välja „Helistik”.
                <b>Laulu osa</b> märgib valitud read salmiks, refrääniks vms. <b>↳ Refr.</b> lisab refrääni viite.
                <b>Impordi</b> teisendab kleebitud teksti (ChordPro või akordid rea kohal) või MuseScore Studio <code>.musicxml</code> faili.
            </div>
            @error('lyrics')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategooria</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">— kategooriata —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $song->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_published" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1"
                   @checked(old('is_published', $song->is_published))>
            <label class="form-check-label" for="is_published">Avaldatud</label>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label for="music_key" class="form-label">Helistik</label>
                <input type="text" id="music_key" name="music_key" value="{{ old('music_key', $song->music_key) }}"
                       class="form-control @error('music_key') is-invalid @enderror" maxlength="10" placeholder="nt G, Em">
                @error('music_key')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-6">
                <label for="capo" class="form-label">Kapodaster</label>
                <input type="number" id="capo" name="capo" value="{{ old('capo', $song->capo) }}" min="0" max="12"
                       class="form-control @error('capo') is-invalid @enderror">
                @error('capo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @foreach ([
            ['lyrics_author', 'Sõnade autor', 255],
            ['music_author', 'Viisi autor', 255],
            ['translator', 'Tõlkija', 255],
        ] as [$field, $label, $max])
            <div class="mb-3">
                <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $song->{$field}) }}" maxlength="{{ $max }}"
                       class="form-control @error($field) is-invalid @enderror">
                @error($field)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <div class="row g-2 mb-3">
            <div class="col-8">
                <label for="source" class="form-label">Allikas / laulik</label>
                <input type="text" id="source" name="source" value="{{ old('source', $song->source) }}" maxlength="255"
                       class="form-control @error('source') is-invalid @enderror">
                @error('source')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-4">
                <label for="source_number" class="form-label">Number</label>
                <input type="text" id="source_number" name="source_number" value="{{ old('source_number', $song->source_number) }}" maxlength="20"
                       class="form-control @error('source_number') is-invalid @enderror">
                @error('source_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="scroll_speed" class="form-label">Kerimise kiirus</label>
            <input type="number" id="scroll_speed" name="scroll_speed" value="{{ old('scroll_speed', $song->scroll_speed) }}" min="1" max="10"
                   class="form-control @error('scroll_speed') is-invalid @enderror" style="max-width: 8rem">
            <div class="form-text">1–10, automaatse kerimise vaikekiirus avalikul lehel.</div>
            @error('scroll_speed')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">URL-i lühinimi</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $song->slug) }}"
                   class="form-control @error('slug') is-invalid @enderror" maxlength="255"
                   pattern="[a-z0-9]+(-[a-z0-9]+)*">
            <div class="form-text">Tühjaks jätmisel tehakse pealkirjast automaatselt.</div>
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">Märksõnad</label>
            <textarea id="keywords" name="keywords" rows="3" maxlength="2000"
                      class="form-control @error('keywords') is-invalid @enderror">{{ old('keywords', $song->keywords) }}</textarea>
            <div class="form-text">Avalikul lehel ei näidata, kasutatakse ainult otsingus.</div>
            @error('keywords')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.songs.index') }}" class="btn btn-outline-secondary">Tagasi loendisse</a>
</div>

@push('scripts')
    <script src="{{ App\Support\Asset::url('vendor/tinymce/tinymce.min.js') }}"></script>
    <script type="module" src="{{ App\Support\Asset::url('build/js/editor.js') }}"></script>
@endpush

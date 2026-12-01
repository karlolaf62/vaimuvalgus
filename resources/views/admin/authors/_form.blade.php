{{-- Autori vorm (kasutatakse lisamisel ja muutmisel) --}}
@csrf

<div class="row g-3">
    <div class="col-lg-8">
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Nimi</label>
                <input type="text" id="name" name="name" value="{{ old('name', $author->name) }}"
                       class="form-control @error('name') is-invalid @enderror" maxlength="150" required>
                <div class="form-text">Kuvatakse saidil, nt „Martin Luther”.</div>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="sort_name" class="form-label">Nimi järjestamiseks</label>
                <input type="text" id="sort_name" name="sort_name" value="{{ old('sort_name', $author->sort_name) }}"
                       class="form-control @error('sort_name') is-invalid @enderror" maxlength="150">
                <div class="form-text">Nt „Luther, Martin”. Tühjaks jätmisel sama mis nimi.</div>
                @error('sort_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-2 mb-3">
            @foreach ([['born', 'Sündinud'], ['died', 'Surnud']] as [$field, $label])
                <div class="col-md-6">
                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $author->{$field}) }}"
                           class="form-control @error($field) is-invalid @enderror" maxlength="150"
                           placeholder="nt 10.11.1483, Eisleben">
                    @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
            <div class="col-12 form-text mt-1">Vabas vormis: kuupäev, aasta või ligikaudne aeg („u 1483”) ja soovi korral koht.</div>
        </div>

        <div class="mb-3">
            <label for="occupation" class="form-label">Amet / tegevus</label>
            <input type="text" id="occupation" name="occupation" value="{{ old('occupation', $author->occupation) }}"
                   class="form-control @error('occupation') is-invalid @enderror" maxlength="255"
                   placeholder="nt kirikuõpetaja, laulukirjutaja">
            @error('occupation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Lühitutvustus</label>
            <textarea id="summary" name="summary" rows="3" maxlength="2000"
                      class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $author->summary) }}</textarea>
            <div class="form-text">Näidatakse autorite loendis.</div>
            @error('summary')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="biography" class="form-label">Elulugu</label>
            {{-- TinyMCE redaktor (resources/js/editor.js), sama seadistus mis dokumentidel --}}
            <textarea id="biography" name="biography" rows="16" data-editor="document"
                      data-base-url="{{ asset('vendor/tinymce') }}"
                      class="form-control @error('biography') is-invalid @enderror">{{ old('biography', $author->biography) }}</textarea>
            @error('biography')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_published" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1"
                   @checked(old('is_published', $author->is_published))>
            <label class="form-check-label" for="is_published">Avaldatud</label>
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Portree</label>
            @if ($author->photo)
                <div class="mb-2">
                    <img src="{{ $author->photoUrl() }}" alt="" class="img-fluid rounded border" style="max-width: 12rem">
                </div>
                <div class="form-check mb-2">
                    <input type="hidden" name="remove_photo" value="0">
                    <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1">
                    <label class="form-check-label" for="remove_photo">Eemalda pilt</label>
                </div>
            @endif
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('photo') is-invalid @enderror">
            <div class="form-text">
                JPG, PNG või WebP, max 8 MB. Kärbitakse keskelt 3:4 ja vähendatakse
                {{ App\Support\AuthorPhoto::WIDTH }}×{{ App\Support\AuthorPhoto::HEIGHT }} px-ni.
            </div>
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="photo_credit" class="form-label">Pildi allikas</label>
            <input type="text" id="photo_credit" name="photo_credit" value="{{ old('photo_credit', $author->photo_credit) }}"
                   class="form-control @error('photo_credit') is-invalid @enderror" maxlength="255"
                   placeholder="nt Wikimedia Commons, avalik omand">
            @error('photo_credit')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">URL-i lühinimi</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $author->slug) }}"
                   class="form-control @error('slug') is-invalid @enderror" maxlength="255"
                   pattern="[a-z0-9]+(-[a-z0-9]+)*">
            <div class="form-text">Tühjaks jätmisel tehakse nimest automaatselt.</div>
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">Märksõnad</label>
            <textarea id="keywords" name="keywords" rows="3" maxlength="2000"
                      class="form-control @error('keywords') is-invalid @enderror">{{ old('keywords', $author->keywords) }}</textarea>
            <div class="form-text">Avalikul lehel ei näidata, kasutatakse ainult otsingus.</div>
            @error('keywords')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.authors.index') }}" class="btn btn-outline-secondary">Tagasi loendisse</a>
</div>

@push('scripts')
    <script src="{{ App\Support\Asset::url('vendor/tinymce/tinymce.min.js') }}"></script>
    <script type="module" src="{{ App\Support\Asset::url('build/js/editor.js') }}"></script>
@endpush

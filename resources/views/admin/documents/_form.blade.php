{{-- Dokumendi vorm (kasutatakse lisamisel ja muutmisel) --}}
@csrf

@if ($categories->isEmpty())
    <div class="alert alert-warning">
        Dokumentide kategooriaid pole veel.
        <a href="{{ route('admin.categories.create', ['type' => 'document']) }}">Lisa kõigepealt kategooria</a>.
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Pealkiri</label>
            <input type="text" id="title" name="title" value="{{ old('title', $document->title) }}"
                   class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Lühimärkus</label>
            <textarea id="summary" name="summary" rows="3" maxlength="2000"
                      class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $document->summary) }}</textarea>
            @error('summary')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Tekst</label>
            {{-- TinyMCE redaktor (resources/js/editor.js); 'required' puudub, sest redaktor peidab välja --}}
            <textarea id="body" name="body" rows="20" data-editor="document"
                      data-base-url="{{ asset('vendor/tinymce') }}"
                      class="form-control @error('body') is-invalid @enderror">{{ old('body', $document->body) }}</textarea>
            @error('body')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategooria</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="1">Jutlused</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $document->category_id) === $category->id)>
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
                   @checked(old('is_published', $document->is_published))>
            <label class="form-check-label" for="is_published">Avaldatud</label>
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">URL-i lühinimi</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $document->slug) }}"
                   class="form-control @error('slug') is-invalid @enderror" maxlength="255"
                   pattern="[a-z0-9]+(-[a-z0-9]+)*">
            <div class="form-text">Tühjaks jätmisel tehakse pealkirjast automaatselt.</div>
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="header_image" class="form-label">Päise pilt</label>
            @if ($document->header_image)
                <img src="{{ $document->headerImageUrl() }}" alt="" class="img-fluid rounded border mb-2">
                <div class="form-check mb-2">
                    <input type="hidden" name="remove_header_image" value="0">
                    <input class="form-check-input" type="checkbox" id="remove_header_image" name="remove_header_image" value="1">
                    <label class="form-check-label" for="remove_header_image">Eemalda pilt</label>
                </div>
            @endif
            <input type="file" id="header_image" name="header_image" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('header_image') is-invalid @enderror">
            <div class="form-text">JPG, PNG või WebP, max 8 MB. Kärbitakse 16:9 ja vähendatakse 1600×900 px-ni.</div>
            @error('header_image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">Märksõnad</label>
            <textarea id="keywords" name="keywords" rows="3" maxlength="2000"
                      class="form-control @error('keywords') is-invalid @enderror">{{ old('keywords', $document->keywords) }}</textarea>
            <div class="form-text">Avalikul lehel ei näidata, kasutatakse ainult otsingus.</div>
            @error('keywords')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">Tagasi loendisse</a>
</div>

@push('scripts')
    <script src="{{ App\Support\Asset::url('vendor/tinymce/tinymce.min.js') }}"></script>
    <script type="module" src="{{ App\Support\Asset::url('build/js/editor.js') }}"></script>
@endpush

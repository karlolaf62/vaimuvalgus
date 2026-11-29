{{-- Kategooria vorm (kasutatakse lisamisel ja muutmisel) --}}
@csrf

<div class="mb-3">
    <label for="type" class="form-label">Liik</label>
    @if ($hasContent ?? false)
        {{-- Sisuga kategooria liiki muuta ei saa --}}
        <input type="hidden" name="type" value="{{ $category->type->value }}">
        <input type="text" id="type" class="form-control" value="{{ $category->type->label() }}" disabled>
        <div class="form-text">Liiki ei saa muuta, sest kategoorias on sisu.</div>
    @else
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach (App\Enums\CategoryType::cases() as $case)
                <option value="{{ $case->value }}" @selected(old('type', $category->type?->value) === $case->value)>
                    {{ $case->label() }}
                </option>
            @endforeach
        </select>
    @endif
    @error('type')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nimetus</label>
    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
           class="form-control @error('name') is-invalid @enderror" maxlength="150" required autofocus>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="slug" class="form-label">URL-i lühinimi</label>
    <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}"
           class="form-control @error('slug') is-invalid @enderror" maxlength="170"
           pattern="[a-z0-9]+(-[a-z0-9]+)*">
    <div class="form-text">Näiteks <code>joululaulud</code>. Tühjaks jätmisel tehakse nimetusest automaatselt.</div>
    @error('slug')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check form-switch mb-3">
    <input type="hidden" name="is_hidden" value="0">
    <input class="form-check-input" type="checkbox" role="switch" id="is_hidden" name="is_hidden" value="1"
           @checked(old('is_hidden', $category->is_hidden))>
    <label class="form-check-label" for="is_hidden">Peidetud</label>
    <div class="form-text">Peidetud kategooriat ja selle sisu avalikul lehel ei näidata (ka avaldatud laule). Sobib uue kategooria ettevalmistamiseks.</div>
</div>

<div class="mb-4">
    <label for="sort_order" class="form-label">Järjekord</label>
    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
           class="form-control @error('sort_order') is-invalid @enderror" min="0" max="65535" style="max-width: 10rem">
    <div class="form-text">Väiksem number on menüüs eespool.</div>
    @error('sort_order')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.categories.index', ['type' => $category->type?->value]) }}" class="btn btn-outline-secondary">Tühista</a>
</div>

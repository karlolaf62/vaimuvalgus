{{-- Salmi vorm (kasutatakse lisamisel ja muutmisel) --}}
@csrf

<div class="mb-3">
    <label for="section" class="form-label">Jaotis</label>
    <select id="section" name="section" class="form-select @error('section') is-invalid @enderror" required>
        @foreach (App\Enums\VerseSection::cases() as $case)
            <option value="{{ $case->value }}" @selected(old('section', $verse->section?->value) === $case->value)>
                {{ $case->label() }} ({{ $case->description() }})
            </option>
        @endforeach
    </select>
    @error('section')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="text" class="form-label">Tekst</label>
    <textarea id="text" name="text" rows="4" maxlength="500" required autofocus
              class="form-control @error('text') is-invalid @enderror">{{ old('text', $verse->text) }}</textarea>
    <div class="form-text">Lihttekst koos viitega, nt „Jumal on armastus. (1Jh 4:8)”. Kuni 500 märki.</div>
    @error('text')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check form-switch mb-4">
    <input type="hidden" name="is_pinned" value="0">
    <input class="form-check-input" type="checkbox" role="switch" id="is_pinned" name="is_pinned" value="1"
           @checked(old('is_pinned', $verse->is_pinned))>
    <label class="form-check-label" for="is_pinned">Püsiv</label>
    <div class="form-text">Püsivat salmi näidatakse selles jaotises alati, juhuslikku valikut ei tehta. Jaotises saab püsiv olla ainult üks salm – eelmine püsiv salm muutub tavaliseks.</div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvesta</button>
    <a href="{{ route('admin.verses.index', ['section' => $verse->section?->value]) }}" class="btn btn-outline-secondary">Tühista</a>
</div>

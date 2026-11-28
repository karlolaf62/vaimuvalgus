{{-- Viidete haldus muutmislehel (parameetrid: $linkable = Document|Song, $linkableType = 'document'|'song') --}}
@php($linkErrors = $errors->getBag('link'))

<div class="card" id="links">
    <div class="card-header">Viited</div>

    <ul class="list-group list-group-flush">
        @forelse ($linkable->links as $link)
            @php($bag = $errors->getBag('link'.$link->id))
            <li class="list-group-item">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @include('admin.partials.move-buttons', [
                        'upUrl' => route('admin.links.move', [$link, 'up']),
                        'downUrl' => route('admin.links.move', [$link, 'down']),
                        'isFirst' => $loop->first,
                        'isLast' => $loop->last,
                    ])

                    <span class="badge text-bg-light border">{{ $link->type->label() }}</span>

                    {{-- Nimetuse muutmine --}}
                    <form method="POST" action="{{ route('admin.links.update', $link) }}" class="d-flex gap-2 flex-grow-1">
                        @csrf
                        @method('PUT')
                        <input type="text" name="label" value="{{ $link->label }}" maxlength="255" required
                               class="form-control form-control-sm @if ($bag->has('label')) is-invalid @endif"
                               aria-label="Viite nimetus">
                        <button type="submit" class="btn btn-sm btn-outline-primary">Salvesta</button>
                    </form>

                    <a href="{{ $link->href() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Ava</a>

                    <form method="POST" action="{{ route('admin.links.destroy', $link) }}"
                          data-confirm="Kas kustutada viide „{{ $link->label }}”?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                    </form>
                </div>

                <div class="small text-body-secondary mt-1 text-break">
                    {{ $link->isFile() ? $link->original_filename : $link->url }}
                </div>
                @if ($bag->has('label'))
                    <div class="invalid-feedback d-block">{{ $bag->first('label') }}</div>
                @endif
            </li>
        @empty
            <li class="list-group-item text-body-secondary">Viiteid pole.</li>
        @endforelse
    </ul>

    {{-- Uue viite lisamine --}}
    <div class="card-body border-top">
        <h2 class="h6 mb-3">Lisa viide</h2>

        <form method="POST" action="{{ route('admin.links.store', [$linkableType, $linkable->id]) }}" enctype="multipart/form-data">
            @csrf

            @php($selectedType = old('type', 'url'))
            <div class="mb-3">
                @foreach (App\Enums\LinkType::cases() as $case)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" id="link_type_{{ $case->value }}"
                               value="{{ $case->value }}" data-link-type @checked($selectedType === $case->value)>
                        <label class="form-check-label" for="link_type_{{ $case->value }}">{{ $case->label() }}</label>
                    </div>
                @endforeach
            </div>

            <div class="row g-2">
                <div class="col-md-4">
                    <label for="link_label" class="form-label">Nimetus</label>
                    <input type="text" id="link_label" name="label" value="{{ old('type') ? old('label') : '' }}" maxlength="255"
                           class="form-control @if ($linkErrors->has('label')) is-invalid @endif" required>
                    @if ($linkErrors->has('label'))
                        <div class="invalid-feedback">{{ $linkErrors->first('label') }}</div>
                    @endif
                </div>

                <div class="col-md-6" data-link-field="url" @if ($selectedType !== 'url') hidden @endif>
                    <label for="link_url" class="form-label">Veebiaadress</label>
                    <input type="url" id="link_url" name="url" value="{{ old('url') }}" maxlength="2048" placeholder="https://"
                           class="form-control @if ($linkErrors->has('url')) is-invalid @endif">
                    @if ($linkErrors->has('url'))
                        <div class="invalid-feedback">{{ $linkErrors->first('url') }}</div>
                    @endif
                </div>

                <div class="col-md-6" data-link-field="file" @if ($selectedType !== 'file') hidden @endif>
                    <label for="link_file" class="form-label">PDF-fail (max 20 MB)</label>
                    <input type="file" id="link_file" name="file" accept="application/pdf"
                           class="form-control @if ($linkErrors->has('file')) is-invalid @endif">
                    @if ($linkErrors->has('file'))
                        <div class="invalid-feedback">{{ $linkErrors->first('file') }}</div>
                    @endif
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Lisa</button>
                </div>
            </div>
        </form>
    </div>
</div>

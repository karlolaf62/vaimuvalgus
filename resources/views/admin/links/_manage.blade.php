{{-- Viidete haldus muutmislehel (parameetrid: $linkable = Document|Song|Author, $linkableType = 'document'|'song'|'author') --}}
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

                    <span class="badge text-bg-light border">
                        <i class="bi {{ $link->iconClass() }} me-1" aria-hidden="true"></i>{{ $link->type->label() }}
                    </span>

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
                    @if ($link->isFile())
                        {{ $link->original_filename }}
                        @if ($size = $link->fileSizeLabel())
                            ({{ $size }})
                        @endif
                    @else
                        {{ $link->url }}
                    @endif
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

        {{-- PDF laaditakse üles tükkidena (resources/js/chunked-upload.js), seejärel saadetakse vorm upload_id-ga --}}
        <form method="POST" action="{{ route('admin.links.store', [$linkableType, $linkable->id]) }}" enctype="multipart/form-data"
              data-chunked-upload
              data-upload-url="{{ route('admin.uploads.chunk') }}"
              data-chunk-size="{{ App\Support\ChunkedUpload::chunkSize() }}"
              data-max-size="{{ App\Support\ChunkedUpload::maxSize() }}">
            @csrf
            <input type="hidden" name="upload_id" value="">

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
                    <label for="link_file" class="form-label">PDF-fail (max {{ config('uploads.max_mb') }} MB)</label>
                    <input type="file" id="link_file" name="file" accept="application/pdf" data-chunked
                           class="form-control @if ($linkErrors->has('file')) is-invalid @endif">
                    @if ($linkErrors->has('file'))
                        <div class="invalid-feedback">{{ $linkErrors->first('file') }}</div>
                    @endif
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Lisa</button>
                </div>
            </div>

            {{-- Üleslaadimise edenemine ja vead (chunked-upload.js) --}}
            <div class="progress mt-3" style="height: 1.5rem" role="progressbar" aria-label="Üleslaadimine"
                 aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-upload-progress hidden>
                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%">0%</div>
            </div>
            <div class="text-danger small mt-2" data-upload-error hidden></div>
        </form>
    </div>
</div>

{{-- Autorite sidumine muutmislehel (parameetrid: $authorable = Document|Song, $authorableType = 'document'|'song', $authorOptions) --}}
@php($authorErrors = $errors->getBag('authorable'))
@php($roles = App\Http\Controllers\Admin\AuthorableController::rolesFor($authorable))

<div class="card" id="authors">
    <div class="card-header">Autorid</div>

    <ul class="list-group list-group-flush">
        @forelse ($authorable->authors as $author)
            <li class="list-group-item d-flex flex-wrap align-items-center gap-2">
                @include('admin.partials.move-buttons', [
                    'upUrl' => route('admin.authorables.move', [$author->pivot->id, 'up']),
                    'downUrl' => route('admin.authorables.move', [$author->pivot->id, 'down']),
                    'isFirst' => $loop->first,
                    'isLast' => $loop->last,
                ])

                <span class="badge text-bg-light border">{{ App\Enums\AuthorRole::from($author->pivot->role)->label() }}</span>

                <a href="{{ route('admin.authors.edit', $author) }}" class="flex-grow-1">{{ $author->name }}</a>
                @if ($lifespan = $author->lifespan())
                    <span class="small text-body-secondary">{{ $lifespan }}</span>
                @endif

                <form method="POST" action="{{ route('admin.authorables.destroy', $author->pivot->id) }}"
                      data-confirm="Kas eemaldada autor „{{ $author->name }}”? Autori kirje ennast ei kustutata.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Eemalda</button>
                </form>
            </li>
        @empty
            <li class="list-group-item text-body-secondary">Autoreid pole seotud.</li>
        @endforelse
    </ul>

    {{-- Autori lisamine --}}
    <div class="card-body border-top">
        <h2 class="h6 mb-3">Lisa autor</h2>

        @if ($authorOptions->isEmpty())
            <p class="mb-0 text-body-secondary">
                Autoreid pole veel. <a href="{{ route('admin.authors.create') }}" target="_blank">Lisa autor</a>.
            </p>
        @else
            <form method="POST" action="{{ route('admin.authorables.store', [$authorableType, $authorable->id]) }}" class="row g-2">
                @csrf
                <div class="col-md-6">
                    <label for="authorable_author_id" class="form-label">Autor</label>
                    <select id="authorable_author_id" name="author_id" required
                            class="form-select @if ($authorErrors->has('author_id')) is-invalid @endif">
                        <option value="">— vali —</option>
                        @foreach ($authorOptions as $option)
                            <option value="{{ $option->id }}" @selected((int) old('author_id') === $option->id)>
                                {{ $option->sort_name }}@if ($lifespan = $option->lifespan()) ({{ $lifespan }})@endif
                            </option>
                        @endforeach
                    </select>
                    @if ($authorErrors->has('author_id'))
                        <div class="invalid-feedback">{{ $authorErrors->first('author_id') }}</div>
                    @endif
                </div>

                <div class="col-md-4">
                    <label for="authorable_role" class="form-label">Roll</label>
                    <select id="authorable_role" name="role" required
                            class="form-select @if ($authorErrors->has('role')) is-invalid @endif">
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @if ($authorErrors->has('role'))
                        <div class="invalid-feedback">{{ $authorErrors->first('role') }}</div>
                    @endif
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Lisa</button>
                </div>
            </form>
            <div class="form-text mt-2">
                Uue autori saab lisada <a href="{{ route('admin.authors.create') }}" target="_blank">autorite lehel</a>.
            </div>
        @endif
    </div>
</div>

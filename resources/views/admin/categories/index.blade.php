@extends('layouts.admin', ['title' => 'Kategooriad'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Kategooriad</h1>
    <a href="{{ route('admin.categories.create', ['type' => $type?->value]) }}" class="btn btn-primary">
        Lisa kategooria
    </a>
</div>

{{-- Filter liigi järgi --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link @if (! $type) active @endif" href="{{ route('admin.categories.index') }}">Kõik</a>
    </li>
    @foreach (App\Enums\CategoryType::cases() as $case)
        <li class="nav-item">
            <a class="nav-link @if ($type === $case) active @endif"
               href="{{ route('admin.categories.index', ['type' => $case->value]) }}">{{ $case->pluralLabel() }}</a>
        </li>
    @endforeach
</ul>

@include('admin.partials.list-count', ['count' => $categories->count()])

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nimetus</th>
                    <th>Liik</th>
                    <th>URL-i lühinimi</th>
                    <th class="text-end">Järjekord</th>
                    <th class="text-end">Sisu</th>
                    <th class="text-end">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    @php($contentCount = $category->documents_count + $category->songs_count)
                    <tr>
                        <td>
                            <a href="{{ route('admin.categories.edit', $category) }}">{{ $category->name }}</a>
                            @if ($category->is_hidden)
                                <span class="badge text-bg-warning ms-1">peidetud</span>
                            @endif
                        </td>
                        <td>{{ $category->type->label() }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td class="text-end">{{ $category->sort_order }}</td>
                        <td class="text-end">{{ $contentCount }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Muuda</a>

                            @if ($contentCount === 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                      data-confirm="Kas kustutada kategooria „{{ $category->name }}”?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-danger" disabled
                                        title="Kategoorias on sisu, seda ei saa kustutada">Kustuta</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">Kategooriaid pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

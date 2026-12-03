@extends('layouts.admin', ['title' => 'Töölaud'])

@section('content')
<h1 class="h3 mb-4">Töölaud</h1>

<div class="row g-3 mb-4">
    @foreach ($counts as $label => $count)
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary small">{{ $label }}</div>
                    <div class="fs-3 fw-semibold">{{ $count }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    @foreach ([
        'Viimati muudetud laulud' => [$latestSongs, 'admin.songs.edit'],
        'Viimati muudetud dokumendid' => [$latestDocuments, 'admin.documents.edit'],
    ] as $heading => [$items, $editRoute])
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">{{ $heading }}</div>
                <ul class="list-group list-group-flush">
                    @forelse ($items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                @if (Route::has($editRoute))
                                    <a href="{{ route($editRoute, $item) }}">{{ $item->title }}</a>
                                @else
                                    {{ $item->title }}
                                @endif
                                @unless ($item->is_published)
                                    <span class="badge text-bg-secondary ms-1">mustand</span>
                                @endunless
                            </span>
                            <small class="text-body-secondary">{{ $item->updated_at->format('d.m.Y H:i') }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-body-secondary">Kirjeid pole.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection

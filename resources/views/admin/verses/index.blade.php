@extends('layouts.admin', ['title' => 'Salmid'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Salmid</h1>
    <a href="{{ route('admin.verses.create', ['section' => $filters['section']?->value]) }}" class="btn btn-primary">Lisa salm</a>
</div>

<p class="text-body-secondary small">
    Salmiriba näidatakse avalehel ja loendilehtedel (dokumendid, laulud, autorid). Näidatakse jaotise püsivat salmi,
    selle puudumisel juhuslikku salmi jaotisest. Kui jaotises salme pole, kasutatakse üldisi salme.
</p>

{{-- Filter jaotise järgi --}}
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link @if (! $filters['section']) active @endif"
           href="{{ route('admin.verses.index', ['q' => $filters['q'] ?: null]) }}">Kõik</a>
    </li>
    @foreach (App\Enums\VerseSection::cases() as $case)
        <li class="nav-item">
            <a class="nav-link @if ($filters['section'] === $case) active @endif"
               href="{{ route('admin.verses.index', ['section' => $case->value, 'q' => $filters['q'] ?: null]) }}">{{ $case->label() }}</a>
        </li>
    @endforeach
</ul>

{{-- Otsing --}}
<form method="GET" action="{{ route('admin.verses.index') }}" class="row g-2 align-items-end mb-3">
    @if ($filters['section'])
        <input type="hidden" name="section" value="{{ $filters['section']->value }}">
    @endif
    <div class="col-sm-8 col-lg-5">
        <label for="q" class="form-label small mb-1">Otsi teksti järgi</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" data-clear-search>
    </div>
    <div class="col-sm-4 col-lg-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary">Otsi</button>
    </div>
</form>

@include('admin.partials.list-count', ['count' => $verses->total()])

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tekst</th>
                    <th>Jaotis</th>
                    <th>Püsiv</th>
                    <th class="text-end">Tegevused</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($verses as $verse)
                    <tr>
                        <td>
                            <a href="{{ route('admin.verses.edit', $verse) }}">{{ Str::limit($verse->text, 140) }}</a>
                        </td>
                        <td class="small">{{ $verse->section->label() }}</td>
                        <td>
                            @if ($verse->is_pinned)
                                <span class="badge text-bg-primary">püsiv</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.verses.edit', $verse) }}" class="btn btn-sm btn-outline-secondary">Muuda</a>
                            <form method="POST" action="{{ route('admin.verses.destroy', $verse) }}" class="d-inline"
                                  data-confirm="Kas kustutada salm?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Kustuta</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-body-secondary py-4">Salme pole.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $verses->links() }}
</div>
@endsection

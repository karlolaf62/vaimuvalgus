@extends('layouts.app', ['title' => $category?->name ?? 'Dokumendid'])

@section('content')
<div class="container">
    <h1 class="h4 mb-3">
        {{ $category?->name ?? 'Dokumendid' }}
        @if ($category?->is_hidden)
            <span class="badge text-bg-warning align-middle fs-6">peidetud – avalikult nähtamatu</span>
        @endif
    </h1>

    @if ($category)
        <p class="small mb-4"><a href="{{ route('documents.index') }}">← Kõik dokumendid</a></p>
    @endif

    @forelse ($categories as $item)
        <section class="mb-5">
            {{-- Kõigi kategooriate vaates kategooria pealkiri lingiga --}}
            @unless ($category)
                <h2 class="h5 mb-3">
                    <a href="{{ route('documents.category', $item->slug) }}" class="text-decoration-none">{{ $item->name }}</a>
                </h2>
            @endunless

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @foreach ($item->documents as $document)
                    <div class="col">
                        @include('documents._card', ['document' => $document])
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <p class="text-body-secondary">Dokumente pole veel avaldatud.</p>
    @endforelse
</div>
@endsection

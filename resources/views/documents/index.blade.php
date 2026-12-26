@extends('layouts.app', ['title' => $category?->name ?? 'Dokumendid'])

@section('content')
<div class="container">
    <div class="reading mx-auto">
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
            <section class="mb-4">
                {{-- Kõigi kategooriate vaates kategooria pealkiri lingiga --}}
                @unless ($category)
                    <h2 class="h5 mb-2">
                        <a href="{{ route('documents.category', $item->slug) }}" class="text-decoration-none">{{ $item->name }}</a>
                    </h2>
                @endunless

                {{-- Dokumendid algustähe järgi rühmitatult --}}
                <div class="letter-list">
                    @foreach ($item->documents->groupBy(fn ($document) => mb_strtoupper(mb_substr($document->title, 0, 1))) as $letter => $documents)
                        <section class="letter-group">
                            <h3 class="letter-group-letter">{{ $letter }}</h3>
                            <ul class="letter-group-items">
                                @foreach ($documents as $document)
                                    <li class="py-1">
                                        <a href="{{ route('documents.show', $document->slug) }}">{{ $document->title }}</a>
                                        @if ($document->summary)
                                            <div class="small text-body-secondary text-truncate">{{ $document->summary }}</div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>
            </section>
        @empty
            @if (! $foundChapters?->total())
                <p class="text-body-secondary">
                    {{ $search !== '' ? 'Otsingule vastavaid dokumente ei leitud.' : 'Dokumente pole veel avaldatud.' }}
                </p>
            @endif
        @endforelse

        @if ($foundChapters?->total())
            @include('documents._found-chapters')
        @endif
    </div>
</div>
@endsection

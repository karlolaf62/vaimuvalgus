@extends('layouts.app', [
    'title' => $author->name,
    'description' => $author->summary,
    'image' => $author->photoUrl(),
])

@section('content')
<div class="container">
    <article class="reading mx-auto author">
        <nav class="small mb-2" aria-label="Asukoht">
            <a href="{{ route('authors.index') }}">Autorid</a>
        </nav>

        <div class="d-flex flex-column flex-sm-row gap-4 mb-4">
            @if ($author->photo)
                <figure class="flex-shrink-0 mb-0" style="max-width: 12rem">
                    <img src="{{ $author->photoUrl() }}" alt="{{ $author->name }}" width="600" height="800"
                         class="img-fluid rounded border">
                    @if ($author->photo_credit)
                        <figcaption class="small text-body-secondary mt-1">Pilt: {{ $author->photo_credit }}</figcaption>
                    @endif
                </figure>
            @endif

            <div>
                <h1 class="mb-2">
                    {{ $author->name }}
                    @unless ($author->is_published)
                        <span class="badge text-bg-warning align-middle fs-6">mustand – avalikult nähtamatu</span>
                    @endunless
                </h1>

                @if ($lifespan = $author->lifespan())
                    <p class="text-body-secondary mb-1">{{ $lifespan }}</p>
                @endif
                @if ($author->occupation)
                    <p class="text-body-secondary mb-2">{{ $author->occupation }}</p>
                @endif

                @auth
                    <p class="small"><a href="{{ route('admin.authors.edit', $author) }}">Muuda halduses</a></p>
                @endauth

                @if ($author->summary)
                    <p class="lead mb-0">{{ $author->summary }}</p>
                @endif
            </div>
        </div>

        {{-- Elulugu on salvestamisel puhastatud (App\Support\HtmlCleaner::document) --}}
        @if ($author->biography)
            <div class="document-body">
                {!! $author->biography !!}
            </div>
        @endif

        {{-- Laulud ja dokumendid koos autori rolliga --}}
        @foreach ([
            'Laulud' => [$songs, 'songs.show'],
            'Dokumendid' => [$documents, 'documents.show'],
        ] as $heading => [$groups, $showRoute])
            @if ($groups->isNotEmpty())
                <section class="mt-5 pt-3 border-top">
                    <h2 class="h5">{{ $heading }} <span class="text-body-secondary fw-normal small">({{ $groups->count() }})</span></h2>
                    <ul class="list-unstyled mb-0">
                        @foreach ($groups as $items)
                            @php($item = $items->first())
                            <li class="py-1 d-flex justify-content-between gap-2">
                                <a href="{{ route($showRoute, $item->slug) }}">{{ $item->title }}</a>
                                <span class="small text-body-secondary text-nowrap">
                                    {{ $items->map(fn ($row) => App\Enums\AuthorRole::from($row->pivot->role)->label())->join(', ') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach

        @if ($author->links->isNotEmpty())
            <section class="mt-5 pt-3 border-top">
                <h2 class="h5">Viited</h2>
                <ul class="list-unstyled mb-0">
                    @foreach ($author->links as $link)
                        <li class="mb-2">
                            <a href="{{ $link->href() }}" target="_blank" rel="noopener">{{ $link->label }}</a>
                            @if ($link->isFile())
                                @include('partials.pdf-badge', ['link' => $link])
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</div>
@endsection

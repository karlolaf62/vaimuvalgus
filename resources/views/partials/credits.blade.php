{{-- Autorite read (parameeter: $credits = App\Support\Credits::build(...)); avaldatud autor on lingiga, tekstiväli lihttekstina --}}
@foreach ($credits as $label => $items)
    @php
        // Kõik väärtused on e() abil turvaliseks tehtud, seega võib väljastada {!! !!} abil
        $parts = array_map(function ($item) {
            if ($item instanceof App\Models\Author) {
                return $item->is_published
                    ? '<a href="'.e(route('authors.show', $item->slug)).'">'.e($item->name).'</a>'
                    : e($item->name);
            }

            return e($item);
        }, $items);
    @endphp
    <span class="me-3">{{ $label }}: {!! implode(', ', $parts) !!}</span>
@endforeach

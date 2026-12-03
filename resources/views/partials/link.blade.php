{{-- Viide avalikul lehel: ikoon, nimetus ja PDF-i puhul suurus (parameeter: $link) --}}
<a href="{{ $link->href() }}" target="_blank" rel="noopener">
    <i class="bi {{ $link->iconClass() }} me-1" aria-hidden="true"></i>{{ $link->label }}
</a>
@if ($link->isFile())
    @include('partials.pdf-badge', ['link' => $link])
@endif

{{-- Viide avalikul lehel: ikoon, nimetus ja PDF-i puhul suurus (parameeter: $link) --}}
<a href="{{ $link->href() }}" target="_blank" rel="noopener" class="site-link">
    <i class="bi {{ $link->iconClass() }}" aria-hidden="true"></i><span>{{ $link->label }}</span>
</a>
@if ($link->isFile())
    @include('partials.pdf-badge', ['link' => $link])
@endif

{{-- PDF-viite silt koos faili suurusega, nt "PDF · 230 MB" (parameeter: $link) --}}
@php($size = $link->fileSizeLabel())
<span class="badge text-bg-light border">{{ $size ? 'PDF · '.$size : 'PDF' }}</span>

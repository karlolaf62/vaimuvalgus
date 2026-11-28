{{-- Järjekorra muutmise nupud ↑/↓ (parameetrid: $upUrl, $downUrl, $isFirst, $isLast) --}}
<div class="btn-group btn-group-sm" role="group" aria-label="Järjekord">
    <form method="POST" action="{{ $upUrl }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary rounded-end-0" title="Üles" @disabled($isFirst)>↑</button>
    </form>
    <form method="POST" action="{{ $downUrl }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary rounded-start-0" title="Alla" @disabled($isLast)>↓</button>
    </form>
</div>

{{-- Salmiriba peamenüü all; $verseBar annavad ainult avaleht ja loendilehed (dokumendid, laulud, autorid), mujal riba ei näidata --}}
@if (! empty($verseBar))
    <aside class="verse-bar bg-body-tertiary border-bottom" aria-label="Salm">
        <div class="container py-2 text-center">
            <p class="fst-italic mb-0">{{ $verseBar->text }}</p>
        </div>
    </aside>
@endif

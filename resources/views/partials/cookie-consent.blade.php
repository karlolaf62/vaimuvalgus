{{-- Küpsiste nõusoleku dialoog (resources/js/cookie-consent.js). Mõlemad nupud peavad olema võrdselt nähtavad. --}}
<section id="cookie-consent" class="fixed-bottom p-3 d-print-none" role="dialog" tabindex="-1"
         aria-labelledby="cookie-consent-title" aria-describedby="cookie-consent-text"
         data-google-tag="GTM-KCH5S25L" hidden>
    <div class="card shadow mx-auto" style="max-width: 44rem">
        <div class="card-body">
            <h2 class="h6" id="cookie-consent-title">Küpsised</h2>
            <p class="small mb-2" id="cookie-consent-text">
                Kasutame saidi toimimiseks vajalikke küpsiseid. Sinu nõusolekul kasutame ka Google Analyticsi
                statistikaküpsiseid, et näha, milliseid lehti loetakse. Valikut saad igal ajal muuta lehe jaluses
                lingist „Küpsiste seaded”.
                <a href="{{ route('privacy') }}">Loe lähemalt</a>
            </p>
            <p class="small text-body-secondary mb-2" data-consent-status hidden></p>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-primary btn-sm flex-fill" data-consent="denied">Ainult vajalikud</button>
                <button type="button" class="btn btn-primary btn-sm flex-fill" data-consent="granted">Luban ka statistika</button>
            </div>
        </div>
    </div>
</section>

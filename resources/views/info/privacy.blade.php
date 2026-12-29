@extends('layouts.app', ['title' => 'Privaatsus ja küpsised'])

@section('content')
<div class="container">
    <article class="reading mx-auto">
        <h1 class="h4 mb-3">Privaatsus ja küpsised</h1>

        <h2 class="h5 mt-4">Kes andmete eest vastutab</h2>
        <p>
            Isikuandmete vastutav töötleja on
            @if (config('site.owner'))
                {{ config('site.owner') }}, saidi {{ parse_url(config('app.url'), PHP_URL_HOST) }} pidaja.
            @else
                saidi {{ parse_url(config('app.url'), PHP_URL_HOST) }} pidaja.
            @endif
            @if (config('site.email'))
                Kontakt: <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.
            @endif
        </p>

        <h2 class="h5 mt-4">Vajalikud küpsised ja seaded</h2>
        <p>Need on vajalikud saidi toimimiseks või sinu enda valitud seadete jaoks ja nõusolekut ei vaja.</p>
        <div class="table-responsive">
            <table class="table table-sm small">
                <thead>
                    <tr><th>Nimi</th><th>Otstarve</th><th>Kestus</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>{{ config('session.cookie') }}</code></td>
                        <td>Külastuse seanss (küpsis)</td>
                        <td>{{ config('session.lifetime') }} minutit</td>
                    </tr>
                    <tr>
                        <td><code>XSRF-TOKEN</code></td>
                        <td>Vormide turvalisus (küpsis)</td>
                        <td>{{ config('session.lifetime') }} minutit</td>
                    </tr>
                    <tr>
                        <td><code>remember_web_…</code></td>
                        <td>Haldaja sisselogimise meelespidamine, ainult saidi haldajatel (küpsis)</td>
                        <td>kuni 400 päeva</td>
                    </tr>
                    <tr>
                        <td><code>vv.cookieConsent</code></td>
                        <td>Sinu küpsiste valik (brauseri kohalik salvestusruum)</td>
                        <td>valikut küsitakse uuesti 6 kuu pärast</td>
                    </tr>
                    <tr>
                        <td><code>vv.…</code></td>
                        <td>Laululehe seaded, mida ise muudad: akordid, helistik, kirja suurus, taust, kerimise kiirus
                            (brauseri kohalik salvestusruum; andmeid serverisse ei saadeta)</td>
                        <td>kuni kustutad brauseri andmed</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="h5 mt-4">Statistikaküpsised (ainult sinu nõusolekul)</h2>
        <p>
            Kui annad nõusoleku, laaditakse Google Tag Manageri kaudu Google Analytics. See kogub andmeid lehtede
            külastamise, seadme, brauseri ja ligikaudse asukoha kohta, et saaksime aru, kuidas saiti kasutatakse.
            Ilma nõusolekuta neid skripte ei laadita ega küpsiseid ei salvestata. Reklaamiks me andmeid ei kasuta.
        </p>
        <div class="table-responsive">
            <table class="table table-sm small">
                <thead>
                    <tr><th>Nimi</th><th>Otstarve</th><th>Kestus</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>_ga</code></td><td>Külastajate eristamine (Google Analytics)</td><td>2 aastat</td></tr>
                    <tr><td><code>_ga_…</code></td><td>Seansi oleku säilitamine (Google Analytics)</td><td>2 aastat</td></tr>
                </tbody>
            </table>
        </div>
        <p>
            Andmete töötlemise õiguslik alus on sinu nõusolek. Andmeid töötleb Google, kes võib neid edastada ka
            väljapoole Euroopa Liitu, sealhulgas Ameerika Ühendriikidesse. Külastusandmeid säilitatakse Google
            Analyticsis kuni 14 kuud. Vaata ka
            <a href="https://policies.google.com/privacy?hl=et" rel="noopener">Google’i privaatsuseeskirju</a>.
        </p>
        <p>
            Nõusoleku saad igal ajal tagasi võtta. See ei mõjuta varasema töötlemise seaduslikkust.
            <button type="button" class="btn btn-outline-primary btn-sm" data-cookie-settings>Küpsiste seaded</button>
        </p>

        <h2 class="h5 mt-4">Muud andmed</h2>
        <p>
            Saidi toimimiseks ja turvalisuse tagamiseks töötleb server külastaja IP-aadressi ja brauseri andmeid
            (seanss ja serveri logid). Ikoonide font laaditakse jsDelivri serverist, mis näeb seejuures samuti
            külastaja IP-aadressi. Töötlemise alus on meie õigustatud huvi hoida sait töökorras ja turvalisena.
        </p>

        <h2 class="h5 mt-4">Sinu õigused</h2>
        <p>
            Sul on õigus küsida enda kohta käivaid andmeid, nõuda nende parandamist, kustutamist, ülekandmist või
            töötlemise piiramist ning esitada töötlemisele vastuväiteid. Kui leiad, et sinu õigusi on rikutud,
            võid esitada kaebuse <a href="https://www.aki.ee" rel="noopener">Andmekaitse Inspektsioonile</a>.
        </p>
    </article>
</div>
@endsection

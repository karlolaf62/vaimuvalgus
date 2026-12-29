@extends('layouts.app', ['title' => 'Autoriõigus'])

@section('content')
<div class="container">
    <article class="reading mx-auto">
        <h1 class="h4 mb-3">Autoriõigus</h1>

        <p>
            Sellel saidil avaldatud ja viidatud tekstide, laulude, nootide, tõlgete, piltide ja muude materjalide
            autoriõigused ning autoriõigusega kaasnevad õigused kuuluvad nende autoritele või teistele õiguste
            omajatele (näiteks pärijatele või kirjastajatele), kui materjali juures ei ole märgitud teisiti.
            Materjali avaldamine sellel saidil ei anna saidi kasutajale õigust seda edasi kasutada, välja arvatud
            allpool kirjeldatud juhtudel.
        </p>

        <h2 class="h5 mt-4">Materjalide kasutamine</h2>
        <p>
            Materjale võib lugeda ja kasutada isiklikuks otstarbeks ning tsiteerida autoriõiguse seaduses lubatud
            ulatuses. Tsiteerimisel tuleb märkida autori nimi, teose nimetus ja allikas. Muuks kasutamiseks, näiteks
            uuesti avaldamiseks, levitamiseks või töötlemiseks, on vaja õiguste omaja luba, kui seadus ei näe ette
            teisiti.
        </p>

        <h2 class="h5 mt-4">Vabalt kasutatavad teosed</h2>
        <p>
            Teost, mille autoriõiguse tähtaeg on lõppenud (üldjuhul 70 aastat pärast autori surma), võib vabalt
            kasutada, kuid autori nimi tuleb märkida ka siis. Sama teose uuemal tõlkel, seadel või töötlusel võib
            olla eraldi autoriõigus.
        </p>

        <h2 class="h5 mt-4">Teade õiguste omajale</h2>
        <p>
            Kui oled õiguste omaja ja leiad, et materjal on siin avaldatud ilma õigusliku aluseta, või kui autori
            andmed on puudu või valed, palun anna meile sellest teada.
            @if (config('site.email'))
                Kirjuta aadressil <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.
            @endif
            Kontrollime teadet ning parandame andmed või eemaldame materjali.
        </p>
    </article>
</div>
@endsection

# Akordidega laulusõnade redaktor ja kuvamine – spetsifikatsioon (v1.3)

Seotud: `plan1.md` punkt 6, etapp 13.
Staatus: **kinnitatud.** Lahtisi küsimusi pole.

Kinnitatud otsused (27.11.2026):
- Redaktor: **TinyMCE** + oma plugin.
- Noodinimed: **inglise süsteem** (`B` = si, `Bb` = si-bemoll; `H` ei kasutata).
- Avalikul poolel: **akordide peitmine/kuvamine**, **transponeerimine**, **prindivaade**, **täisekraanivaade** mobiilile.
- Laulu osad (salm, refrään jne) märgitakse eraldi.

Kinnitatud v1.1 (27.11.2026):
- **Import** (ChordPro ja "akordid rea kohal") tehakse.
- **Laulu metaandmed** on vajalikud (punkt 1.1).
- Korduvat refrääni ei kirjutata uuesti, vaid lisatakse **refrääni viide** (punkt 3.6).
- **Automaatne kerimine** koos käivita/peata ja kiiruse juhtimisega (punkt 5.7).
- **Laulude nimekirjad** (nt jumalateenistuse jaoks) koos täisekraanil sirvimisega (punkt 10).

Kinnitatud v1.2 (27.11.2026):
- CCLI numbrit ja autoriõiguse välja praegu ei ole vaja.
- Autorite lehti ei tehta; autorid on tekstiväljad.
- Olemasolevat laulukogu massimpordiks ei ole; piisab redaktori impordidialoogist.
- Nimekirju koostavad ainult administraatorid; kolm nähtavuse taset sobivad; nimekirjas on ainult laulud.

---

## 1. Andmemudel

Sõnad salvestatakse veergu `songs.lyrics` TinyMCE HTML-ina. Kasutusel on ainult piiratud märgendite hulk:

```html
<section class="song-part" data-part="verse">
  <p><span class="chord" data-chord="G">G</span>Issand on mu <span class="chord" data-chord="D/F#">D/F#</span>karjane,</p>
  <p>mul ei ole <span class="chord" data-chord="Em">Em</span>puudust</p>
</section>
<section class="song-part" data-part="chorus">
  <p>...</p>
</section>
```

| Element | Tähendus |
|---|---|
| `section.song-part[data-part]` | Laulu osa. `data-part`: `verse` (salm), `chorus` (refrään), `bridge` (vahemäng), `intro` (sissejuhatus), `outro` (lõpp) |
| `p` | Üks laulurida |
| `span.chord[data-chord]` | Akord. See kehtib **järgneva** teksti kohta. Tõeallikas on `data-chord`, sisutekst on ainult redaktori jaoks |
| `p.song-ref[data-ref="chorus"]` | Refrääni viide (vt 3.6) |
| `strong`, `em`, `br` | Lubatud vormindus |

Muu HTML eemaldatakse salvestamisel (`HtmlCleaner`, laulude profiil).

**Uus veerg** `songs.music_key` (string(10), nullable): laulu algne helistik, nt `G`, `Em`. Veeru nimi ei ole `key`, sest see on MySQL-is reserveeritud sõna. Seda kasutatakse transponeerimisel helistiku näitamiseks ja bemollide/dieeside valikuks.

### 1.1 Laulu metaandmed (uued veerud tabelis `songs`)

| Veerg | Tüüp | Märkused |
|---|---|---|
| music_key | string(10), nullable | algne helistik |
| capo | unsigned tinyint, nullable | kapodaster (0–12) |
| lyrics_author | string(255), nullable | sõnade autor |
| music_author | string(255), nullable | viisi autor |
| translator | string(255), nullable | tõlkija |
| source | string(255), nullable | allikas / laulik, nt "Vaimulikud laulud" |
| source_number | string(20), nullable | number laulikus (string, sest võib olla nt "123a") |
| scroll_speed | unsigned tinyint, nullable | automaatse kerimise vaikekiirus (1–10) |

Autorid on lihtsad tekstiväljad, mitte eraldi tabel (autorite lehti ei tehta). Otsing autori järgi töötab `LIKE`-iga.

Avalikul lehel kuvatakse metaandmed laulu all väikeses kirjas (nt "Sõnad: … • Viis: … • Tõlge: … • Vaimulikud laulud nr 123"); helistik ja kapodaster laulu kohal tööriistaribal. Metaandmed on ka prindivaates.

---

## 2. Akordi süntaks

Akordi juur ja bass on ranged; lõpp (akordi liik) on vaba, sest transponeerimine seda ei puuduta.

```
^([A-G])([#b]?)([A-Za-z0-9#+()°ø-]{0,12})(?:/([A-G])([#b]?))?$
  juur   märk    lõpp                         bass (valikuline)
```

Lõpus on lubatud ainult tähed, numbrid ja `# + - ( ) ° ø`, et HTML-i erimärgid (`< > " ' &`) ei saaks akordi sisse sattuda (muudetud 29.11.2026). Muster on failides `app/Support/Chord.php` ja `resources/js/chords-core.js`.

Näited: `A`, `Bm7#3`, `F#m`, `Bbmaj7`, `Csus4`, `Dadd9`, `C/E`, `G/F#`, `E7(b9)`.
Vigaseks loetakse nt `H`, `Am B` (tühik), `x7`.

Kontrollitakse kolmes kohas:
1. Redaktori dialoogis (JS), kohe sisestamisel.
2. Serveris salvestamisel (`HtmlCleaner` eemaldab vigase akordi ja `SongRequest` annab veateate).
3. Unit-testides.

Kui `H` sisestatakse kogemata, pakub dialoog: "Kas mõtlesid `B`?".

---

## 3. Redaktor (admin)

### 3.1 Tööriistariba (laulude režiim)
`undo redo | bold italic | akord | transponeeri | laulu osa | refrääni viide | import | removeformat | eelvaade`

### 3.2 Plugin `chords` (`resources/js/tinymce/chords.js`)
- **Nupp "Akord"** + kiirklahv **Ctrl+Shift+K**: avab dialoogi, lisab akordi kursori kohale.
- Dialoogis:
  - tekstiväli koos süntaksikontrolliga,
  - **selles laulus juba kasutatud akordid** nuppudena, et korduvaid akorde saaks ühe klikiga lisada.
- Akord on redaktoris **mittemuudetav inline-märgis** (`contenteditable="false"`): väike värviline silt teksti sees. Kursor liigub sellest üle nagu ühest tähemärgist.
- **Topeltklikk** akordil avab muutmise dialoogi; **Delete/Backspace** kustutab selle.
- Redaktoris näidatakse akorde sildina rea sees, mitte rea kohal. Nii on kursori liikumine ja muutmine töökindel. Õiget paigutust näeb eelvaates.

### 3.3 Laulu osad
- Rippmenüü **"Laulu osa"**: Salm / Refrään / Vahemäng / Sissejuhatus / Lõpp / Eemalda.
- Valitud read mähitakse `<section class="song-part" data-part="...">` sisse (TinyMCE formatter, `block: 'section', wrapper: true`).
- Redaktoris on osad näha vasakpoolse värvilise äärejoone ja sildiga (content CSS).

### 3.4 Read ja kleepimine
- Enter = uus rida (`p`), tühja vahega osade vahel pole vaja tegeleda, sest vahed tulevad CSS-ist.
- Kleepimine **lihttekstina** (`paste_as_text`), et Wordist ja veebist ei tuleks prügi.

### 3.5 Import (kinnitatud)
Nupp **"Impordi"** avab dialoogi suure tekstiväljaga. Kleebitud tekst teisendatakse redaktori vormingusse ja lisatakse kursori kohale (või asendab kogu sisu, kui valitakse "Asenda"). Toetatud vormingud:
- **ChordPro**: `[Am]Issand, [G]Sa oled...`
- **Akordid rea kohal** (internetis levinuim vorming):
  ```
  G          D/F#
  Issand on mu karjane
  ```
  Akordirida tuvastatakse nii: kõik sõnad on kehtivad akordid. Akordid seotakse veeru positsiooni järgi alloleva rea tähega.
- Lisaks tuvastatakse:
  - tühjad read → uus laulu osa,
  - read nagu `Refr.`, `Refrään:`, `Chorus:` → refrään,
  - `1.`, `2.` rea alguses → salm,
  - ChordPro direktiivid `{title:}`, `{composer:}`, `{key:}`, `{capo:}`, `{start_of_chorus}` / `{end_of_chorus}` → vastavad väljad ja osad.
- Pealkiri, viisi autor, helistik ja kapodaster täidetakse vormil ainult siis, kui need on tühjad.
- Teisendusloogika on failis `chords-core.js`. Serveripoolset massimporti ei tehta.
- **MusicXML** (lisatud 27.12.2026): nupp "Vali MusicXML fail…" loeb MuseScore Studiost eksporditud `.musicxml` faili brauseris (`musicxml.js`) ja paneb ChordPro teksti dialoogi tekstivälja, kus seda saab enne importi parandada.
  - Rea vahetus tuleb noodirea vahetusest, salm laulusõnade numbrist; salmi number ("1.") eemaldatakse.
  - Suured ja väikesed tähed jäävad nii, nagu need noodis on.
  - Refrääni ei tuvastata (see jääb 1. salmi osaks); ilma sõnadeta noodiread jäetakse vahele.
  - Viisi autor võetakse noodilehele trükitud nimest; kui seda pole, siis faili metaandmetest.
  - Pakitud `.mxl` faile ei toetata.

### 3.6 Refrääni viide
- Nupp **"Refrääni viide"** lisab kursori kohale mittemuudetava rea `<p class="song-ref" data-ref="chorus"></p>`.
- Redaktoris näeb see välja nagu silt "↳ Refr.".
- Viide osutab **viimasele eelnevale refräänile**. Kui laulus on mitu erinevat refrääni, osutab viide lähimale eespool olevale.
- Kui viite ees refrääni ei ole, näitab eelvaade hoiatust ja server salvestab viite siiski (kuvatakse lihtsalt "Refr.").

### 3.7 Transponeerimine redaktoris (lisatud 25.12.2026)
- Nupp **"Transponeeri"** avab dialoogi: **Helistikku** (15 helistikku) või **Intervalli võrra** (üles/alla), samad reeglid mis avalikul lehel (5.3).
- Muudab kõik laulu akordid ja vormi välja "Helistik"; salvestatakse tavalise "Salvesta" nupuga.
- Ctrl+Z / Ctrl+Y võtab tagasi / taastab nii akordid kui helistiku välja.
- Kui "Helistik" on tühi, saab transponeerida ainult intervalli võrra ja väli jääb tühjaks.

---

## 4. Kuvamine serveris – `ChordRenderer`

`app/Support/ChordRenderer.php`, staatiline meetod `render(string $html): string`. Kasutab PHP sisseehitatud `DOMDocument`-i, lisapaketti pole vaja.

Iga `span.chord` seotakse temale järgneva tekstiga kuni sõna lõpuni:

```html
<span class="w"><span class="cw"><span class="c" data-chord="G">G</span>Issand</span></span> on mu ...
```

- `.cw` on `inline-block`: akord asub alati õige sõna kohal ja kõrvuti olevad akordid ei kattu (sõna laieneb vajadusel).
- Akord **sõna keskel** (`Is[Am]sand`): kogu sõna mähitakse `.w`-sse (`white-space: nowrap`), et rida ei murduks sõna keskelt.
- Akord **tühiku ees või rea lõpus** (vahemäng): kuvatakse koos tühja kohaga (`&nbsp;`).
- Akordideta ridadel lisaruumi ei teki (`.c` kõrgus ainult nendel ridadel, kus akord on).
- Osade sildid: salmid nummerdatakse automaatselt (CSS counter: "1.", "2."), refrääni silt on "Refr.", teised "Vahemäng", "Sissejuhatus", "Lõpp".
- **Refrääni viide** renderdatakse kahel kujul korraga:
  - lühike rida "Refr." (kursiivis),
  - peidetud täielik koopia viidatud refräänist.
  Avalikul lehel saab lülitiga valida, kumba näidata (vt 5.8). Nii ei pea täisekraanil esitades tagasi kerima.
- Renderdatakse kuvamisel. Vajadusel saab hiljem lisada vahemälu (`Cache::remember` võtmega `song:{id}:{updated_at}`).

---

## 5. Avalik laululeht – funktsioonid

Kogu kliendipoolne loogika on ühes väikeses failis `resources/js/song.js` (vanilla JS, ilma pakettideta).

### 5.1 Tööriistariba laulu kohal
`[Akordid ✓]  [Refr. täielikult ☐]  [− ♭]  G (capo 2)  [♯ +]  [Lähtesta]  [A− A+]  [▶ Keri − 3 +]  [⛶ Täisekraan]  [🖨 Prindi]`

Mobiilis on tegevused kokku pandud: nähtavad on akordid, transponeerimine ja täisekraan, ülejäänud on "⋯" menüüs.

### 5.2 Akordide peitmine / kuvamine
- Lüliti lisab konteinerile klassi `.chords-hidden` → `.c { display: none }`.
- Valik jäetakse meelde (`localStorage`, `try/catch`-iga).

### 5.3 Transponeerimine
- Nupud ±1 pooltooni ja Lähtesta; nende vahel nupp praeguse helistiku (kui `music_key` on täidetud) ja nihkega (nt "A (+2)").
- See nupp avab dialoogi MuseScore'i eeskujul (muudetud 25.12.2026):
  - **Helistikku**: 15 helistikku Cb / Abm … C# / A#m,
  - **Intervalli võrra**: üles/alla, väike sekund … suur septim, arvestatakse praegusest helistikust.
  - MuseScore'i valikut "Closest / Up / Down" helistiku juures ei ole, sest akordinimed on igas suunas samad.
- JS muudab ainult juurt ja bassi, akordi liik jääb samaks (`Bm7#3` → `C#m7#3`).
- **Dieesid või bemollid** tulevad sihthelistikust: noote nihutatakse kvindiringil, nii et G → B annab D/F# → F#/A# ja G → Cb annab D/F# → Gb/Bb. Topeltmärke ei kasutata.
  - ±1 nupud valivad vähemate märkidega helistiku (F#/Gb puhul üles F#, alla Gb).
  - Kui `music_key` puudub, arvutatakse märgid nii, nagu oleks laul C-s.
- Sihthelistik jäetakse meelde laulu kaupa (`localStorage`) ja on jagamiseks URL-is `?k=A`; ilma helistikuta laulul on seal nihe pooltoonides `?t=2`. Vanad `?t=2` lingid töötavad edasi.

### 5.4 Kirjasuurus
`A−` / `A+` (4–5 astet), jäetakse meelde. See on oluline mobiilis ja täisekraanil.

### 5.5 Täisekraanivaade (mobiil)
- **Fullscreen API** (`element.requestFullscreen()`), kus see on toetatud.
- **Varulahendus** (iPhone'i Safari ei luba elemendil täisekraani): "esitlusrežiim", mis peidab navbari ja jaluse ning kuvab laulu kogu ekraanil (`position: fixed`), suurema kirjaga ja tumeda/heleda teemaga.
- **Ekraan jääb põlema**: Screen Wake Lock API (`navigator.wakeLock.request('screen')`), kui brauser seda toetab. Kontrollida toetus enne arendust.
- Täisekraanil on nähtavad ainult väike hõljuv tööriistariba (akordid, transponeerimine, kirjasuurus, sulge) ja laul.

### 5.6 Prindivaade
- `@media print` CSS: navbar, tööriistariba, jalus ja viited peidetakse; pealkiri ja helistik jäävad.
- Prinditakse **praeguses olekus**: transponeeritud või mitte, akordidega või ilma.
- `break-inside: avoid` laulu osadel, et salm ei jaguneks kahele lehele.
- Must tekst valgel taustal, akordid poolpaksus kirjas ja hallid (`#757575`, u 45% sõnadest heledamad).
  - ✅ Parandatud 26.12.2026: Chrome tegi hallid akordid prindil tumedaks, kui taustagraafika oli väljas; lahendus on `print-color-adjust: exact`.
- **Kaks veergu** (kinnitatud): tööriistaribal valik "Prindi kahes veerus". Vaikimisi on see sees pikkade laulude puhul (nt üle 40 rea, lävi täpsustatakse testimisel). CSS `columns: 2; column-gap: 2rem`; laulu osad ei jagune veergude vahel (`break-inside: avoid`).
- Prinditud lehe jaluses on paremal saidi domeen (`APP_URL`-i host), muudetud 03.12.2026.

### 5.7 Automaatne kerimine
- Juhtnupud: **▶ Käivita / ⏸ Peata**, **kiirus − / +** (astmed 1–10, number nähtav).
- Algkiirus: laulu `scroll_speed`, kui see on määratud, muidu viimati kasutatud kiirus (`localStorage`), muidu 3.
- Teostus: `requestAnimationFrame`, mis kerib sujuvalt (pikslit sekundis vastavalt astmele) kas lehte või täisekraani konteinerit.
- **Puudutus ekraanil** (või tühikuklahv) peatab ja jätkab. Käsitsi kerimine peatab automaatkerimise ajutiselt ja see jätkub 2 s pärast.
- Lõppu jõudes kerimine peatub. Nimekirja režiimis pakutakse "Järgmine laul →".
- Klaviatuur (sülearvuti, juhtmeta leheküljepööraja / pedaal): tühik = start/stopp, ↑/↓ = kiirus, ←/→ = eelmine/järgmine laul nimekirjas. Paljud Bluetooth-pedaalid saadavad PageUp/PageDown klahve, need on samuti toetatud.
- Admin saab laulu vormil määrata soovitusliku kiiruse (`scroll_speed`).

### 5.8 Refrääni viite kuvamine
- Lüliti **"Refr. täielikult"**: väljas on näha ainult "Refr.", sees kuvatakse refrään uuesti viite kohal.
- Vaikimisi tavalehel väljas, täisekraanil sees. Valik jäetakse meelde.
- Prindivaade järgib lüliti olekut.

---

## 6. Failid

```
resources/js/tinymce/chords.js     redaktori plugin (akord, laulu osa, import)
resources/js/chords-core.js        akordi süntaks ja laulu teksti import
resources/js/musicxml.js           MusicXML faili teisendamine ChordPro tekstiks
resources/js/transpose.js          transponeerimise arvutused (kasutavad nii redaktor kui avalik pool)
resources/js/tinymce/transpose.js  redaktori transponeerimise dialoog
resources/js/song.js               avaliku laululehe tööriistariba
resources/sass/_song.scss          laulu kuvamise, täisekraani ja prindi stiilid
resources/sass/_editor-lyrics.scss TinyMCE content CSS laulude jaoks
app/Support/ChordRenderer.php      HTML → kuvamise HTML
app/Support/HtmlCleaner.php        laulude profiil (lubatud märgendid + akordi kontroll)
```

---

## 7. Testid

- `ChordRenderer` (unit):
  - akord sõna alguses, sõna keskel, rea lõpus, kaks akordi järjest,
  - bold-teksti sees,
  - tühjad osad.
- `HtmlCleaner` laulude profiil:
  - `<script>` ja tundmatud atribuudid eemaldatakse,
  - `span.chord` ja `section.song-part` jäävad,
  - vigane akord eemaldatakse.
- Akordi süntaks: kehtivad ja vigased näited punktist 2.
- Feature: laulu salvestamine akordidega ja avaliku lehe kuvamine.
- Transponeerimise JS-i saab käsitsi kontrollida testlehel. JS-i automaattestid jäävad praegu välja, sest npm-testiraamistikku pole.

---

## 8. Arendusjärjekord (etapp 13 osad)

1. ✅ `chords-core.js`: süntaks + transponeerimine + import (29.11.2026).
2. ✅ TinyMCE plugin: akordi lisamine/muutmine/kustutamine.
3. ✅ Laulu osad.
4. `HtmlCleaner` laulude profiil + `ChordRenderer` + testid.
5. Avalik laululeht: kuvamine, peitmine, transponeerimine, kirjasuurus.
6. Täisekraan + wake lock.
7. Prindivaade.
8. ✅ Import (ChordPro / akordid rea kohal).
9. Refrääni viide (✅ redaktor, kuvamine koos avaliku lehega).
10. Automaatne kerimine.
11. Laulude nimekirjad (punkt 10), eraldi etapina pärast avaliku poole põhiosa.

---

## 9. Lahtised küsimused

Kõik küsimused on vastatud. Prindivaade: kaks veergu pikkade laulude jaoks (27.11.2026); saidi domeen jaluses paremal (03.12.2026).

---

## 10. Laulude nimekirjad (setlistid)

> Hilisem etapp (pärast avaliku poole põhiosa), aga andmemudel on kirjeldatud juba praegu.

### 10.1 Andmemudel

`setlists`
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| title | string(255) | nt "Jumalateenistus 7.12.2026" |
| slug | string(255), unique | |
| event_date | date, nullable | |
| notes | text, nullable | märkused (lihttekst) |
| visibility | string(10) | `private` (ainult admin) \| `link` (salajase lingiga) \| `public` (avalikus loendis) |
| share_token | string(32), nullable, unique | `link` nähtavuse jaoks |
| timestamps | | |

`setlist_items`
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| setlist_id | FK → setlists, `cascadeOnDelete` | |
| song_id | FK → songs, `restrictOnDelete` | laulu ei saa kustutada, kui see on mõnes nimekirjas |
| position | unsigned int | järjekord |
| transpose | tinyint (−11…+11), vaikimisi 0 | selle nimekirja jaoks transponeeritud |
| note | string(255), nullable | nt "ainult salmid 1 ja 3" |

Eraldi tabel (mitte lihtne pivot), sest sama laul võib nimekirjas olla kaks korda ja igal kirjel on oma transponeerimine.

### 10.2 Admin
- Nimekirjade CRUD.
- Laulu lisamine otsinguga (pealkiri, number laulikus).
- Järjekorra muutmine ↑/↓ nuppudega (ilma lisapaketita); lohistamine hiljem, kui vaja.
- Igal kirjel on transponeerimine ja märkus.

### 10.3 Avalik pool
- Nimekirja leht: laulude loend koos helistikega (transponeeritud kujul).
- **Esitlusrežiim** (täisekraan): üks laul korraga.
  - Eelmine/järgmine: nuppudega, pühkimisega, klaviatuuri või pedaaliga.
  - Üleval näidatakse "3/7 • Järgmine: …".
  - Iga laulu transponeerimine tuleb nimekirjast; kasutaja saab seda ajutiselt muuta.
  - Automaatne kerimine töötab laulu kaupa.
- Kogu nimekirja printimine (iga laul uuelt lehelt või järjest).

### 10.4 Failid
```
app/Models/Setlist.php, SetlistItem.php
app/Http/Controllers/Admin/SetlistController.php, SetlistItemController.php
app/Http/Controllers/SetlistController.php        (avalik)
resources/views/admin/setlists/..., resources/views/setlists/...
resources/js/setlist.js                            (esitlusrežiim)
```

### 10.5 Otsused
- Nimekirju koostavad ainult administraatorid (lihtne algus).
- Nähtavuse tasemed `private` / `link` / `public` on kinnitatud.
- Nimekirja kirjeks on ainult laul.

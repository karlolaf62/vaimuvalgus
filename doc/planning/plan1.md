# vaimuvalgus.ee – arendusplaan (v1.5)

Allikas: `doc/planning/draft1.md`
Staatus: **kinnitatud, arendus võib alata.** Lahtisi küsimusi pole (punkt 10). **[eeldus]** tähistab otsust, mis kehtib seni, kuni pole teisiti kokku lepitud.

Muudatused v1.4 → v1.5: MariaDB kinnitatud (SQLite testide jaoks); dokumentide käsitsi järjestus (`sort_order`); päise pilt 1600×900 (16:9, kärbitakse); prindivaade kahe veeruga, ilma saidi aadressita.

Muudatused v1.3 → v1.4: CCLI ja autoriõiguse väljad eemaldatud; autorite lehti ja massimporti ei tehta; nimekirjad ainult adminile, ainult laulud; 1–2 administraatorit, rolle pole.

Muudatused v1.2 → v1.3: laulu metaandmed (autorid, tõlkija, allikas, kapodaster jne); refrääni viide; automaatne kerimine; laulude nimekirjad (setlistid) uue etapina. Detailid: `lyrics-editor.md` v1.1.

Muudatused v1.1 → v1.2: akordiredaktori otsused kinnitatud (TinyMCE plugin, inglise noodinimed, peitmine, transponeerimine, prindi- ja täisekraanivaade, laulu osad); detailne kirjeldus failis `lyrics-editor.md`; `songs.music_key` veerg.

Muudatused v1 → v1.1: muusikapaladel on kategooria; dokumentidel ja paladel on avaldamise lüliti; pakettide nimekiri kinnitatud; päise pilti vähendatakse üleslaadimisel; lisatud akordide redaktori eelanalüüs (punkt 6); dokument eesti keeles.

---

## 1. Kokkuvõte

vaimuvalgus.ee on ainult eestikeelne infoportaal. Esimene etapp koosneb kahest osast:

1. **Administreerimisliides** (tehakse esimesena): sisselogimine; kategooriate, dokumentide, muusikapalade ja viidete haldus.
2. **Avalik pool** (kui administreerimisliides töötab): sisu sirvimine, lugemine ja otsing.

| Mustandi termin | Mudel | Kirjeldus |
|---|---|---|
| Kategooria | `Category` | Rühmitab dokumente või muusikapalasid. Liik: `document` või `song`. |
| Dokument | `Document` | Pealkiri, päise pilt (valikuline), lühimärkus, rich-text tekst, viited, peidetud märksõnad. |
| Muusikapala | `Song` | Pealkiri, kategooria (valikuline), sõnad koos akordidega (eriredaktor), viited. |
| Viide | `Link` | Nähtav nimetus + kas veebi-URL või serverisse laaditud PDF. Seotud dokumendi või muusikapalaga. |

---

## 2. Projekti hetkeseis (kontrollitud 27.11.2026)

- Värske **Laravel 13** (`laravel/framework ^13.43`, PHP ^8.4, PHPUnit 12). Rakenduse koodi veel pole.
- Frontend on vaikimisi **Tailwind 4**. See asendatakse **Bootstrap 5.3**-ga.
- Arenduses ja tootmises **MariaDB** (`DB_DATABASE=vaimuvalgus`). `database/database.sqlite` on **testide jaoks** (kinnitatud).
- NB: SQLite ignoreerib `utf8mb4_estonian_ci` collationit, seega eesti tähestiku järgi sortimist testides ei kontrollita. Migratsioonid peavad töötama mõlemas andmebaasis (ainult Laraveli schema builder, ilma MariaDB-spetsiifilise SQL-ita).
- Olemas on ainult vaikimisi migratsioonid (users, cache, jobs).
- Sisselogimine teistes rakendustes (`erais2` Laravel 13-l, `car-sales-app`) on **`laravel/ui` ^4.6** Bootstrapi auth-skeletiga. Kasutame sama lahendust.

---

## 3. Peamised tehnilised otsused

### 3.1 Viited (PDF / URL): Spatie Media Library või oma lahendus?

**Otsus: oma lahendus.**

| | Spatie Media Library | Oma lahendus |
|---|---|---|
| URL-viited | Ei toeta (ainult failid), vaja eraldi tabelit | Sama tabel mis failidel |
| Pildikonversioonid | Tugev külg | Pole vaja (üks päise pilt, vähendatakse intervention/image abil) |
| Lisasõltuvused | Pakett, `media` tabel, konfiguratsioon | Puuduvad |
| Keerukus | Keskmine | Väike: üks migratsioon, üks mudel, üks polümorfne seos |

Media Library käsitleb ainult faile. URL-viidete jaoks oleks vaja eraldi struktuuri ja ühe mõiste jaoks tekiks kaks süsteemi. Üks `links` tabel (`type = url | file`) vastab mustandile täpselt.

Päise pilt on lihtne veerg `documents.header_image` (failitee).

> Tabeli nimi on `links`, mitte `references`, sest `REFERENCES` on MySQL/MariaDB reserveeritud sõna.

### 3.2 Rich text redaktor

**TinyMCE** (npm kaudu, ise hostitud, `license_key: 'gpl'`).
- Dokumendid: täielik tööriistariba (pealkirjad, paks/kursiiv, loendid, lingid, tsitaadid, tabelid).
- Muusikapalad: eraldi redaktori režiim akordidega (vt punkt 6).
- Enne arendust kontrollida Context7-st TinyMCE kehtiv versioon ja GPL-seadistus.

### 3.3 HTML-i puhastamine

Rich-text sisu kuvatakse `{!! !!}`-ga, seega tuleb see salvestamisel puhastada: **`symfony/html-sanitizer`** (lubatud märgendite nimekiri). Muusikapalade jaoks lubatakse lisaks akordimärgendid (vt punkt 6).

### 3.4 Autentimine

- `laravel/ui` + `php artisan ui bootstrap --auth`.
- **Registreerimine välja lülitatud** (`Auth::routes(['register' => false])`); administraator luuakse seederi abil, andmed `.env`-ist.
- Alguses 1–2 administraatorit; iga sisselogitud kasutaja on administraator, rolle pole (kinnitatud).

### 3.5 Frontend

- Tailwind eemaldatakse. **Varade laadimine (otsus 28.11.2026):** `@vite` ja `laravel-vite-plugin` ei kasutata.
  - Kolmandate osapoolte failid (Bootstrap, hiljem TinyMCE) kopeerib `scripts/copy-vendor.mjs` muutmata kujul kausta `public/vendor/<pakett>/`.
  - Vite kompileerib ainult saidi oma koodi kindlate nimedega: `public/build/js/app.js`, `public/build/style/app.css` (lisasisendid `js/<nimi>.js`).
  - Lehel tavalised `<link>`/`<script>` märgendid; vahemälu uuendamiseks `?v=<muutmisaeg>` (`App\Support\Asset::url()`).
  - `yarn build` = vendor + Vite build; `yarn dev` = `vite build --watch` (HMR-i pole, leht värskendatakse käsitsi).
  - Bootstrapi välimust kohandatakse CSS-muutujatega (`--bs-*`), mitte Sass-muutujatega.
  - `public/build` ja `public/vendor` ei ole gitis; need tekivad käsuga `yarn build`.
- JavaScripti paketihaldur: **Yarn 4** (`nodeLinker: node-modules`).
- Bootstrap Icons (valikuline).
- Kaks Blade paigutust: `layouts/admin.blade.php` ja `layouts/app.blade.php` (avalik).

### 3.6 Keel ja tekstid

- `APP_LOCALE=et`, `APP_FAKER_LOCALE=et_EE`.
- **[eeldus]** Kasutajaliidese tekstid on eesti keeles otse Blade'is (sait on ühekeelne); valideerimisteated failis `lang/et/validation.php` koos väljade nimedega.
- Koodikommentaarid eesti keeles, identifikaatorid inglise keeles.

### 3.7 Andmebaasi võrdlusreegel (collation)

`config/database.php` (mariadb): **`utf8mb4_estonian_ci`**, et tähestikulised loendid (laulud!) sorteeruksid eesti järjekorras (š, z, ž pärast s-i; õ ä ö ü lõpus).

### 3.8 Failide salvestamine

- `public` ketas + `php artisan storage:link`.
- PDF-id: `storage/app/public/links/`; päise pildid: `storage/app/public/headers/`.
- Failid genereeritud nimega; algne failinimi salvestatakse kuvamiseks.
- Päise pilt töödeldakse üleslaadimisel (**`intervention/image-laravel`**, nagu erais2-s): **kärbitakse 16:9 kuvasuhtele ja vähendatakse 1600×900 px-ni** (`cover()`, keskelt), salvestatakse WebP-na (kvaliteet ~80). Väiksemat pilti ei suurendata, ainult kärbitakse 16:9-ks. Kinnitatud.
- Valideerimine: PDF `mimes:pdf`, max nt 20 MB; pilt `image|mimes:jpg,jpeg,png,webp`, max nt 8 MB. Kontrollida Herdi `upload_max_filesize` / `post_max_size`.
- Viite või dokumendi kustutamisel kustutatakse ka fail.

---

## 4. Andmebaasi skeem

### 4.1 `categories`
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| type | string(20) | `document` \| `song` (PHP enum `CategoryType`) |
| name | string(150) | |
| slug | string(170) | avalikud URL-id; unikaalne paaris (type, slug) |
| sort_order | unsigned int, vaikimisi 0 | järjekord menüüs |
| timestamps | | |

### 4.2 `documents`
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| category_id | FK → categories, `restrictOnDelete` | kohustuslik; kategooria liik peab olema `document` |
| title | string(255) | |
| slug | string(255), unique | genereeritakse pealkirjast, muudetav |
| header_image | string, nullable | |
| summary | text, nullable | lühimärkus, lihttekst |
| body | longText | puhastatud HTML |
| keywords | text, nullable | avalikul poolel peidus, ainult otsinguks |
| sort_order | unsigned int, vaikimisi 0 | **käsitsi järjestus kategooria sees** (kinnitatud); indeks (`category_id`, `sort_order`) |
| is_published | boolean, vaikimisi false | avaldamise lüliti |
| timestamps | | |

### 4.3 `songs`
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| category_id | FK → categories, **nullable**, `restrictOnDelete` | valikuline; kategooria liik peab olema `song` |
| title | string(255) | |
| slug | string(255), unique | |
| lyrics | longText | sõnad koos akordimärgenditega (vorming: `lyrics-editor.md`) |
| music_key | string(10), nullable | algne helistik, nt `G`, `Em` (transponeerimiseks) |
| capo, lyrics_author, music_author, translator, source, source_number, scroll_speed | vt `lyrics-editor.md` 1.1 | laulu metaandmed, kõik nullable |
| keywords | text, nullable | **[eeldus]** ühtluse mõttes ka paladel |
| is_published | boolean, vaikimisi false | |
| timestamps | | |

### 4.4 `links` (polümorfne)
| Veerg | Tüüp | Märkused |
|---|---|---|
| id | bigint PK | |
| linkable_type, linkable_id | `morphs('linkable')` | Document või Song |
| label | string(255) | kasutajale nähtav nimetus |
| type | string(10) | `url` \| `file` (enum `LinkType`) |
| url | string(2048), nullable | kohustuslik, kui type = url |
| file_path | string, nullable | kohustuslik, kui type = file |
| original_filename | string, nullable | |
| sort_order | unsigned int, vaikimisi 0 | |
| timestamps | | |

Morph map `AppServiceProvider`-is: `Relation::enforceMorphMap(['document' => Document::class, 'song' => Song::class])`.

### 4.5 Seosed
- `Category hasMany Document` / `hasMany Song`
- `Document belongsTo Category`, `morphMany Link` (järjestatud sort_order järgi)
- `Song belongsTo Category` (nullable), `morphMany Link`
- `Link morphTo linkable`
- `Setlist hasMany SetlistItem` (järjestatud position järgi), `SetlistItem belongsTo Song` (vt `lyrics-editor.md` punkt 10)

---

## 5. Administreerimisliides (1. etapp)

Marsruudid: prefiks `/admin`, middleware `auth`, nimeprefiks `admin.`.

| Osa | Funktsioon |
|---|---|
| Töölaud | Arvud + viimati muudetud dokumendid/palad |
| Kategooriad | Loend (filter liigi järgi), lisamine, muutmine, kustutamine (keelatud, kui kategoorias on sisu) |
| Dokumendid | Loend (otsing, kategooria filter, avaldatud/mustand, lehekülgedeks jaotus), lisamine, muutmine, kustutamine; päise pilt; TinyMCE; **järjekorra muutmine ↑/↓ nuppudega kategooria sees** |
| Muusikapalad | Sama mis dokumentidel, akordiredaktoriga |
| Viited | Hallatakse dokumendi/pala **muutmislehel**: loend, lisamine (URL või PDF), nimetuse/järjekorra muutmine, kustutamine |

**[eeldus]** Esmalt salvestatakse dokument, seejärel lisatakse viited muutmislehel eraldi väikeste vormidega (ilma JS "repeaterita").

### Planeeritud failistruktuur
```
app/Enums/CategoryType.php, LinkType.php
app/Models/Category.php, Document.php, Song.php, Link.php
app/Http/Controllers/Admin/{Dashboard,Category,Document,Song,Link}Controller.php
app/Http/Requests/Admin/{Category,Document,Song,Link}Request.php
app/Support/HtmlCleaner.php        (staatiline puhastaja)
app/Support/ChordRenderer.php      (akordide kuvamine, vt punkt 6)
resources/views/layouts/admin.blade.php
resources/views/admin/{dashboard,categories,documents,songs}/...
resources/views/admin/links/_list.blade.php, _form.blade.php
resources/js/editor.js             (TinyMCE: 'full' ja 'lyrics' seadistus)
resources/js/tinymce/chords.js     (akordide plugin)
database/migrations/..., database/factories/..., database/seeders/...
```

---

## 6. Akordidega sõnade redaktor

> **Detailne spetsifikatsioon: `doc/planning/lyrics-editor.md`.** Kinnitatud: variant A (TinyMCE plugin), inglise noodinimed (`B` = si), avalikul poolel akordide peitmine, transponeerimine, prindivaade ja täisekraanivaade, laulu osade märkimine. Allpool on esialgne analüüs ajaloo jaoks.

**Eesmärk:** sõnade sisse saab märkida akordi (nt `A`, `Bm7#3`) konkreetse sõna/tähe kohale. Avalikul poolel kuvatakse akord tekstirea kohal, valitud sõna peal.

### 6.1 Variant A – TinyMCE oma plugin (soovitus)
- Tööriistaribal nupp **"Akord"** (ja kiirklahv, nt Ctrl+K). See avab väikese dialoogi, kuhu kirjutatakse akord, ja lisab kursori kohale märgendi:
  `<span class="chord" data-chord="Am" contenteditable="false">Am</span>`
- Märgend on redaktoris nähtav "märgisena" (väike värviline silt), seda saab kustutada ja topeltklikiga muuta.
- Plugin on umbes 100–150 rida JS-i (`tinymce.PluginManager.add`, `editor.ui.registry.addButton`, `windowManager.open`). Eraldi paketti pole vaja.
- HTML-puhastaja lubab paladel `span.chord[data-chord]`; akordi väärtus valideeritakse regulaaravaldisega.

### 6.2 Variant B – ChordPro tekstivorming
- Sõnad salvestatakse lihttekstina, akordid nurksulgudes: `[Am]Issand, [G]Sa oled mu [C]karjane`.
- Redaktor on tavaline tekstiväli (vajadusel eelvaatega). See on lihtsam ja muusikute seas standardne vorming, aga paksu kirja jms vormindust ei ole.

### 6.3 Kuvamine (mõlema variandi puhul)
- `ChordRenderer` teisendab serveris akordi + järgneva sõna paariks:
  `<span class="cw"><span class="c">Am</span>Issand</span>`
- CSS: `.cw { display:inline-block; }`, `.c { display:block; font-weight:600; }`. Akord on alati õige sõna kohal ja kõrvuti olevad akordid ei kattu (sõna laieneb vajadusel). See töötab ka mobiilis.
- Ilma akordideta ridadel lisavahet ei teki.

### 6.4 Akordi süntaks (esialgne)
Juur `A–H` (+ `#`/`b`), seejärel valikuline lõpp (`m`, `maj`, `dim`, `aug`, `sus`, `add`, numbrid, `#`/`b` + number), valikuline bass `/X`. Näide: `Bm7#3`, `F#m`, `C/E`, `Hsus4`.

---

## 7. Avalik pool (2. etapp)

| Leht | URL (ettepanek) |
|---|---|
| Avaleht: viimased dokumendid, kategooriad | `/` |
| Kategooria dokumendid | `/dokumendid/{category:slug}` |
| Dokument | `/dokument/{document:slug}` |
| Laulud (tähestikuliselt, kategooriate kaupa) | `/laulud`, `/laulud/{category:slug}` |
| Laul | `/laul/{song:slug}` |
| Otsing | `/otsing?q=` |

- Otsing: `LIKE` üle pealkirja, lühimärkuse, märksõnade ja teksti; hiljem vajadusel MariaDB FULLTEXT.
- Kuvatakse ainult `is_published = true` sisu.
- Kujundus: lihtne, tagasihoidlik, moodne, eelkõige mobiilile. Bootstrapi navbar koos collapse-menüüga, loetav tekstiveerg (~70ch), laulusõnade jaoks sobiv kirjasuurus.
- PDF avaneb uues aknas; välislinkidel `rel="noopener"`.
- SEO alus: `<title>`, meta description lühimärkusest, Open Graph pilt päise pildist.

---

## 8. Arendusetapid

**Etapp 0 – seadistus**
1. Tailwindi eemaldamine (npm + `vite.config.js`).
2. `composer require laravel/ui --dev`, `php artisan ui bootstrap --auth`, `npm install`.
3. Registreerimine välja; eesti locale; `lang/et/validation.php`.
4. Collation `utf8mb4_estonian_ci`; `php artisan storage:link`.
5. `AdminUserSeeder` (andmed `.env`-ist).

**Etapp 1 – andmekiht**
6. Enumid, migratsioonid, mudelid (`$fillable`, casts, seosed), morph map.
7. Factory'd + seederid eestikeelsete testandmetega.

**Etapp 2 – administreerimisliides**
8. Admini paigutus + töölaud.
9. Kategooriate CRUD.
10. Dokumentide CRUD + päise pilt (vähendamine) + TinyMCE + puhastaja.
11. Muusikapalade CRUD (esialgu ilma akordipluginata).
12. Viited (URL/PDF) muutmislehtedel.
13. **Akordide plugin + `ChordRenderer`**, pärast `lyrics-editor.md` kinnitamist.

**Etapp 3 – testid** (PHPUnit, `RefreshDatabase`, factory'd, ilma mockideta)
14. Autentimine: külaline ei pääse `/admin`-i; registreerimine on välja lülitatud.
15. CRUD feature-testid igale osale, failide üleslaadimine `Storage::fake('public')` abil.
16. Puhastaja: `<script>` eemaldatakse, `span.chord` jääb alles.
17. Kategooria liigi kontroll: dokumenti ei saa salvestada laulukategooriasse ja vastupidi.
18. `ChordRenderer` unit-testid (akordi süntaks, sõna sidumine).

**Etapp 4 – avalik pool** (punkt 7) + testid.

**Etapp 5 – laulude nimekirjad (setlistid):** tabelid, admin, avalik esitlusrežiim (`lyrics-editor.md` punkt 10).

**Etapp 6 (hiljem):** paigaldus tootmisse, varukoopiad, sitemap.

---

## 9. Paketid (kinnitatud 27.11.2026)

| Pakett | Liik | Põhjus |
|---|---|---|
| `laravel/ui` | composer, dev | Bootstrapi auth-skelett |
| `bootstrap`, `@popperjs/core`, `sass` | npm | laravel/ui preset |
| `tinymce` | npm | Rich text redaktor |
| `symfony/html-sanitizer` | composer | HTML-i puhastamine |
| `intervention/image-laravel` | composer | Päise pildi vähendamine |
| *(eemaldada)* `tailwindcss`, `@tailwindcss/vite` | npm | Asendub Bootstrapiga |

---

## 10. Lahtised küsimused

Kõik küsimused on vastatud (27.11.2026):
1. Administraatorid: 1–2, rolle pole.
2. Andmebaas: MariaDB; SQLite testide jaoks.
3. Dokumentide järjekord: käsitsi (`sort_order`).
4. Päise pilt: 1600×900, kärbitakse 16:9.
5. Prindivaade: kaks veergu, saidi aadressi pole vaja.

# Ülesanne: Google'i indekseerimise ja otsingunähtavuse tugi (vaimuvalgus.ee)

Täpsustatud ülesandepüstitus. Enne tööd loe `D:\Development\a-design-library\claude_global_instructions.md` ja kontrolli Laravel 13 API-d Context7-ga.

## Kontekst

- Laravel 13, PHP 8.4, Blade, Bootstrap 5.3; avaliku poole keel eesti (`<html lang="et">`).
- Avalikud lehed: `/`, `/laulud`, `/laulud/{kategooria}`, `/laul/{slug}`, `/dokumendid`, `/dokumendid/{kategooria}`, `/dokument/{slug}`, `/autorid`, `/autor/{slug}`. Loendites otsing `?q=`.
- Mitteavalik: `/admin/*`, `/login`. Mustandid ja peidetud kategooriad on külalisele 404, administraatorile eelvaade.
- Dokumentidel on suured PDF-skaneeringud (osa 400+ lk, 230+ MB), peatükid viitavad `pdf#page=N`.
- Olemas: `layouts/partials/head.blade.php` (title, description, og:title/description/image), staatiline `public/robots.txt` (kõik lubatud, sitemapi rida puudub).
- Eeskuju: **infomeister** — `SitemapXmlController` + `SiteMapXmlService` (ainult `loc` + `lastmod`, `changefreq`/`priority` välja jäetud) ja Search Console domeeniomand (`sc-domain:`). **aircom** — Search Console'i aruandlus (`doc/SEO/gsc_report.py`); see tuleb kasutusele pärast käivitamist, mitte selles ülesandes.

## 1. Sitemap (`/sitemap.xml`)

- Dünaamiline marsruut + lihtne staatiline abiklass (infomeisteri mustri järgi, ilma uue paketita).
- Sisaldab: avaleht, jaotiste loendid, nähtavad kategooriad, `publiclyVisible()` laulud ja dokumendid, avaldatud autorid.
- Ainult `loc` ja `lastmod` (Google eirab `changefreq` ja `priority`). `lastmod` = sisu tegelik muutumise aeg (ATOM, UTC). Dokumendil arvesta ka peatükkide, viidete ja autorite muutusi (nt `$touches` või `max()`), muidu `updated_at`.
- Ei sisalda: mustandeid, peidetud kategooriate sisu, `?q=` URL-e, admini- ega sisselogimislehti.
- `Content-Type: application/xml`; vahemälu (nt 1 h või tühjendamine mudeli salvestamisel).
- Struktuur luba hiljem jagada sitemap-indeksiks (piir 50 000 URL-i / 50 MB) — praegu ei ole vaja.
- Valikuline: päisepiltide ja autorifotode jaoks `image:image` laiendus.

## 2. robots.txt ja indekseerimise keelud

- Asenda staatiline `public/robots.txt` marsruudiga (faili kustutamine vajab kinnitust).
  - **production:** kõik lubatud, rida `Sitemap: {APP_URL}/sitemap.xml`. CSS/JS/`build`/`vendor` kaustu **mitte** blokeerida.
  - **muu keskkond (APP_ENV ≠ production):** `Disallow: /` ja kõigile vastustele päis `X-Robots-Tag: noindex, nofollow` (testserver ei tohi indeksisse sattuda).
- `/admin/*` ja `/login`: `X-Robots-Tag: noindex` (middleware), mitte `Disallow` — muidu Google ei näe noindex-märget.
- Otsingutulemused (`?q=` olemas): `<meta name="robots" content="noindex, follow">`.
- Administraatori eelvaade mustandist või peidetud kategooriast: `noindex`.
- Puuduvad lehed jäävad õige 404 staatusega (soft 404 vältimine).

## 3. Meta-andmed ja kanooniline URL

- Igal lehel unikaalne `<title>` (`Pealkiri – Vaimuvalgus`) ja `meta description`: dokumendil `summary`, autoril `summary`, laulul kokkuvõte või sõnade algus (ilma akordideta), loendil jaotise kirjeldus.
- `<link rel="canonical">` absoluutse URL-iga (`APP_URL` alusel, https, ühtne host), ilma päringustringita. `noindex` lehtedel kanoonilist mitte lisada.
- Open Graph / jagamine: `og:url`, `og:type` (website / article / profile), `og:locale` = `et_EE`, `og:image` vaikepilt 1200×630 kui lehel oma pilti pole (**otsus:** teha logost ja saidi nimest; failitööriistadega saab luua SVG, PNG eksport vajab kasutaja abi — kirjelda sammud), `twitter:card` = `summary_large_image`.
- `meta keywords` sildi **mitte** väljastada (Google eirab; `keywords` väli jääb saidisiseseks otsinguks).
- Kõik see ühe lihtsa abiklassi / Blade-komponendi kaudu, et kontrollerid annaksid ainult andmed.

## 4. Struktureeritud andmed (JSON-LD)

- Avaleht: `WebSite` (name, alternateName, url) — Google'i saidinime jaoks; `Organization` (name, url, logo).
- Kõik sisulehed: `BreadcrumbList` (Avaleht › Laulud › Kategooria › Laul).
- Autori leht: `ProfilePage` + `mainEntity: Person` (name, image, description, `sameAs` välistest viidetest nagu Wikipedia). Sünni-/surmaaeg on vabatekst — lisa ainult kui see on puhas kuupäev/aasta.
- Dokumendi leht: `Article` (headline, author → Person koos URL-iga, image, datePublished, dateModified, inLanguage `et`).
- Laulu leht: `MusicComposition` (name, composer / lyricist → Person, inLanguage). Google ei näita sellele rikastatud tulemust, kuid see aitab sisu mõista — hoida lihtne.
- **Mitte kasutada:** `FAQPage` (rikastatud tulemused lõpetati mais 2026), `SearchAction` / sitelinks searchbox (eemaldatud 2024). Struktureeritud andmed peavad vastama lehel nähtavale sisule.
- Väljund `json_encode(..., JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)` kaudu, mitte käsitsi stringina.

## 5. PDF-failid

- Googlebot loeb PDF-ist ainult esimesed 64 MB; skaneeringust ilma tekstikihita saab vähe teksti. Seetõttu peab otsitav sisu olema HTML-lehel: dokumendi kokkuvõte, peatükkide pealkirjad, piiblikohad ja kirjeldused tekstina (kontrolli, et need on lehel nähtavad).
- **Otsus:** PDF-e ei indekseerita (skaneeritud halbadest koopiatest, tekstikiht on moonutatud). Kõikidele PDF-vastustele päis `X-Robots-Tag: noindex`. PDF-e **mitte** blokeerida robots.txt-s — muidu Google ei näe noindex-päist ja võib URL-i ikkagi ilma sisuta indekseerida.
- PDF-lingid dokumendi lehel võivad jääda tavalisteks linkideks (noindex-päisest piisab).
- Kontrolli, kuidas PDF-e serveeritakse (otse veebiserver `storage` lingi kaudu või Laravel) — sellest sõltub, kas päis lisatakse `.htaccess`-is või koodis. Jagatud serveri seadistus kirjelda `doc/server/` juhendis.

## 6. Tehniline kvaliteet ja jõudlus

- Üks kanooniline host **`https://vaimuvalgus.ee`** (ilma www-ta): 301 http→https ja www→ilma-www serveri tasemel (juhend `doc/server/`); production `APP_URL` vastavalt.
- Bootstrap Icons CDN-ilt lokaalseks (`public/vendor/bootstrap-icons`).
- Piltidel `width`/`height`, `alt`, `loading="lazy"` (v.a. esimese vaate pilt).
- Core Web Vitals (LCP, INP, CLS): pärast avaldamist kontroll PageSpeed Insightsiga.

## 7. Search Console ja Bing (juhend, mitte kood)

- Kirjuta eesti keeles `doc/seo/search-console.md`: domeeniomandi kinnitamine DNS TXT kirjega (nagu infomeister), sitemapi esitamine, URL-i kontroll ja indekseerimise taotlus põhilehtedele, „Lehed" aruande jälgimine, Bing Webmaster Tools import Search Console'ist.
- Märgi edasiseks: aircomi `gsc_report.py` aruandluse kohandamine vaimuvalgusele.
- IndexNow (Bing/Yandex; Google ei toeta) — mitte teha ilma küsimata.

## 8. Testid (PHPUnit, RefreshDatabase, factory'd, ilma mockideta)

- sitemap: kehtiv XML; sisaldab avaldatud sisu; ei sisalda mustandeid ega peidetud kategooriate sisu.
- robots.txt: production vs muu keskkond.
- `X-Robots-Tag` adminis ja sisselogimislehel; `noindex` otsingu korral; kanooniline URL ilma päringustringita.
- JSON-LD on kehtiv JSON ja sisaldab õiget `@type`.

## Töökord

1. sitemap + robots.txt + noindex-reeglid — **valmis (11.12.2026)**: `App\Support\Sitemap`, `App\Support\Robots`, `AddRobotsHeader` (web-grupi alguses), `SeoController`, `tests/Feature/SeoTest.php`; vahemälu sitemapile ei lisatud (praeguse mahu juures pole vaja)
2. meta, kanooniline URL, Open Graph
3. JSON-LD
4. PDF-päised + serverijuhend
5. Search Console'i juhend

Iga etapi lõpus: muudetud failid, käivitatavad käsud (`php artisan test --filter=...`), commit-sõnum eesti keeles (`git commit -m "..."`). Uusi pakette (nt `spatie/laravel-sitemap`) ei lisata ilma loata.

## Tehtud otsused

- Kanooniline host: `https://vaimuvalgus.ee` (www suunatakse 301-ga).
- PDF-id: `X-Robots-Tag: noindex`, robots.txt neid ei blokeeri.
- Vaikimisi jagamispilt: tehakse logost.

#!/usr/bin/env python3
"""
Compare three Claude models on 20 pages of the Osvald Tark typescripts.

Install once:   py -m pip install anthropic pymupdf
Check for free: py tark_ocr_test.py --check
Run:            py tark_ocr_test.py

To avoid typing the API key, put it alone in "api_key.txt" next to this script.
Never share or upload that file.

The scans are only read, never changed. Results go to the folder "ocr_test"
next to this script. Finished pages are kept, so you can stop with Ctrl+C and
run it again without paying twice for the same page.
"""
import argparse, base64, difflib, getpass, html, itertools, json, os, re, sys, threading
from concurrent.futures import ThreadPoolExecutor, as_completed
from pathlib import Path

SCANS = r"D:\Kasutaja\Pictures\Scans"
FILE = "osvald_tark_jutlused_{year}.pdf"

# model id: (short name, USD per million input tokens, USD per million output tokens)
MODELS = {
    "claude-opus-5-6": ("Opus 5.6", 4.00, 20.00),
    "claude-sonnet-5-6": ("Sonnet 5.6", 2.00, 10.00),
    "claude-haiku-5-5": ("Haiku 5.5", 0.10, 0.50),
}

# (year, PDF page): eleven pages from 1966, one from each later volume
PAGES = [(1966, p) for p in (2, 6, 40, 85, 130, 175, 220, 265, 300, 310, 355)] + \
        [(y, 150) for y in range(1967, 1976)]

TOTAL_PAGES = 3190
MAX_TOKENS = 8000
WORKERS = 4

PROMPT = """You transcribe scanned pages of Estonian sermons typed on a typewriter in 1966-1975. \
The scans are blurred carbon copies.

Rules:
- Transcribe exactly what is typed, line by line, keeping the original line breaks and end-of-line hyphens.
- Keep the original spelling, punctuation and typing errors. Never correct, modernise or improve the text.
- Do not correct names, numbers or Bible references, even if they look wrong.
- Read o with tilde, a, o and u with dots carefully: the marks are often blurred together.
- If a word is not certain, give your best reading followed by [?]. If it cannot be read at all, write [...].
- Put underlined text between underscores: _text_
- Emphasis typed with a space between every letter: write the words normally between tildes: ~text~
- Include the page number and the running title at the top.
- Leave out handwritten marks, dirt, and faint mirrored or shadow text showing through from another page.
- Leave one empty line between paragraphs.

Reply with the transcription only, without comments."""

# Claude's pilot transcripts of nine pages. NOT proofread by a person.
REFERENCE = json.loads(r'''{
"6": "_TEELEMINEK PALVEGA_\n\n\"Aga kui meie aeg otsa\nsai, läksime teele.Ja nad\nkõik naiste ja lastega saat-\nsid meid linnast välja, ja\nme heitsime põlvili ranna\näärde ning palvetasime.Ja\nkui me olime jätnud üksteist\nJumalaga,astusime laeva.\"\nAp.t. 21,5.6.\n\nKui täna hommikul väljusime kodu-\nuksest, tervitas meid uue aasta esi-\nmene hommik oma noorusvärskusega.\nNagu tahtmatult meenus loomise esi-\nmene päev, mil kõik oli uus ja puhas.\näsja Jumala töökojast tulnud. Kas\niga uus-aasta hommik ei ole midagi\nniisugust? Eks ole see Jumala uus\nkingitus inimkonnale.Tänase hommiku\nkaunis koidukuma,värske lumikate ja\ntalve karge õhk jutlustasid meile\nJumalast antud uue aasta puhtusest.\nOleks väga vajalik,et võiksime uue\naasta iga hommikut vastu võtta nagu\nJumala armu uut kingitust.Kui täna-\nne hommik on andnud meile uue vaimu-\nliku elamuse, siis kahtlemata selle-\npärast, et oleme tänase päeva pärast\nrohkem palunud. Kui suudaksime iga\npäeva pärast nii palvetada, siis ko-\ngeksime igal hommikul seda kingitust.\n",
"40": "-35-\n_Raskuste ees_\npraktiliselt otsis varjupaika enda\nõigustamiseks. Veel korra püüab Jee-\nsus teda päästa.\n\n~Jeesus viib kogu~\n~teoreetilise aru-~\n~telu üle praktili-~\n~se elu tasemele ja~\nütleb: \"Mine, müü... tule, käi...\"\nNeed on sõnad, mis suudavad noor-\nmeest aidata. \"_Mine, müü oma va-_\n_randus ära.\"_ Jeesus oleks võinud ju\nka ilma selleta noormehe oma jüng-\nriks võtta. Aga kui Jeesus oleks\nkutsunud teda, nõudmata müüa varan-\ndus, siis oleks noormehele jäänud\nveel varuks mõni uus kõrvalpõige.\nTa oleks võinud võtta Jeesuse kut-\nset jõuka noormehe uue seiklusena.\nMis siis, ta võib ju minna Jeesuse-\nga kaasa. Oleks päris huvitav vahel-\ndus. Jüngrid näivad olevat lihtsad\nmehed ja tal oleks oma kuulsuse ja\nvaraga kerge tõusta esikohale. Ja\nkui mõne aja pärast jüngri amet tal-\nle enam ei meeldi, siis võiks ta ju\ntagasi koju tulla. - Jeesus nägi,\net noormehest võib ainult siis saa-\nda tõeline jünger, kui ta oma mine-\nvikust täiesti lahti ütleb ja Jee-\nsuse jüngrite hulka tuleb täiesti\nvaese mehena. Niisugune oli jüngri\ntee noormehele ja niisugune on see\nmeile. Kui sa tahad hakata Jeesust\njärgima,siis ära jäta ühtegi taga-\nnemisteed. Mine tagasi vaatamata! -\n",
"85": "-80-\n_Tähelepanematuse patt_\n~oht vaimulikul~\n~alal püsib tõepoo-~\n~lest tänapäevani.~\n_Iisraeli väljumine Egiptusest_ oli\nju esimeses järjekorras vaimuliku\ntähtsusega sündmus. Iisraeli elus\nja maailmamisjonis algas uus ajastu.\nRahvas ei mõistnud seda ning tahtis\nka uuel ajastul jätkata vana elu.\nSellepärast nõudsid Iisraeli mehed\nka kõrbes Egiptuse lihapotte.Umbes\n200 aasta eest alustasid kveekerid\nvõitlust _orjapidamise vastu_. See\noli uus valgus. Seni oli orjapida-\nmine olnud endastmõistetav. Nüüd\naga selgus paljudele,et orjapidami-\nne on ristiusu ja inimsuse nõudega\nvastuolus. Rohkesti oli neid, kes\nloobusid vabatahtlikult orjade pi-\ndamisest. Uus valgus oli saabunud.\nKuid rohkesti leidus ka neid, kes\nelasid edasi, nagu ei olekski uut\nvalgust paistnud. Nad jätsid Juma-\nlast antud uue selguse tähele pane-\nmata või isegi protestisid selle\nvastu. Orjus kaotati siiski ja neil,\nkes õigeaegselt ei märganud oma\neksimust,tuli hiljem ikkagi arves-\ntada uusi tingimusi. Sellega sarna-\nneb ka _ristiusu tulek_. Kristuse\ntulekuga algas maailmas uus ajastu.\nPaljud, kes Jeesuse tegusid nägid\nja ta kõnesid kuulsid, uskusid,\nkuid vähe ei olnud neid, kes uue\nvalguse tähele panemata jätsid.\nApostlid liikusid hiljem linnast\n",
"130": "-125-\n_Igavese elu otsija_\n\nI. _Nagu tähendamissõnast näeme,_\n_on olemas usuliste huvidega inime-_\n_si, kes ei ole leidnud õiget lahen-_\n_dust oma küsimusile igavesest elust._\n\n~Niisugune oli ka~\n~kirjatundja.~ Kirjatund-\njad olid ju spetsialistid Vana Tes-\ntamendi alal. Nagu teame, ei olnud\nPiibel juutidele ainult püha kiri,\nvaid ka kriminaal- ja tsiviilkoo-\ndeks. Üsna sageli vajasid inimesed\nnõu,et nad teaksid,kuidas lahenda-\nda mõnda konkreetset probleemi kä-\nsu järgi.Kirjatundjad olid need me-\nhed, kelle poole inimesed siis\npöördusid.Kirjatundja oli juriidi-\nline ja vaimulik nõuandja ühes isi-\nkus. Antud juhul oli tegemist nii-\nsuguse kirjatundjaga, kes ise vajas\nnõu. Ta esitas Jeesusele küsimuse:\n\"Mis ma pean tegema, et ma päriksin\nigavese elu?\" Ilmselt puudus tal\nigavese elu lootus. Peame järeldama,\net Piibli tundmisest üksi on vähe\nigavese elu lootuse omandamiseks.\nJuba lapsepõlvest alates võib inime-\nne tunda piiblilugu ja katekismust,\nkuid see ei anna veel igavest elu.\nInimene võib Piibli mitu korda läbi\nlugeda ja isegi usuteadust õppida,\nkuid ikka jääda ilma igavese elu\nlootuseta. Psalmist laulis: \"Su sõ-\nna on mu jalale lambiks ja valgu-\nseks mu jalgteel\" (Ps.119,105).\nkuid lambist on vähe kasu,kui ini-\n",
"175": "-170-\n_\"KES USUB MEIE KUULUTUST?\"_\n\n\"Kes usub meie kuulutust...\nJa tema on õelad pannud ta\nhaua juurde ja ühe rikka te-\nma surma juurde: sest et te-\nma ei teinud väekauba tööd,\net pettust ei olnud tema\nsuus.\"\nJes.53,1.9.\n\nKolmas päev pärast Jeesuse sur-\nma oli Jeruusalemmale üsna ebatava-\nline. Toimusid ootamatud sündmused\nja inimesed esitasid üksteisele\nuudseid küsimusi.Keegi polnud sur-\nnute pärast varem seisnud niisugus-\nte probleemide ees. Taevased jõud\nolid seganud end ühe mehe surma-\nsündmustesse. Ingli ilmumine ehma-\ntas valvureid haua juures ja kogu\nlinn sattus segadusse nagu kord,\nkui targad otsisid vastsündinud juu-\ntide kuningat. Tühi haud ja uued\ninglite ilmumised muutusid linna\nviivatel maanteedel kõneaineks.Mis\noli siis juhtunud? Prohvet, kes\nJeesuse surma ja ülestõusmist kau-\ngelt nägi, pidas seda nii ebatavali-\nseks, et pidi küsima: \"Kes usub meie\nkuulutust?\" Esitame endi poolt\nprohveti küsimuse selgitamiseks veel\nkolm küsimust: Mida me kuulutame?\n",
"220": "-215-\n_Kristus valitseb_\non poolik usuelu, mis ei vii meid\nvõidule. - See isegi kahjustab.\nKurjad vaimud usuvad ja värisevad\n(Jaak.2,19). Kas sinu usk hirmutab\nvõi aitab sind? Alles siis, kui\nKristusel on tõeliselt kuninglik\nõigus me elu üle, saame võitva usu,\nniisuguse usu, mis võidab patu ja\nsurma.\n\nKristus valitseb. See andku mei-\nle täna uus julgus ja rõõm. Kuid\nsee paneb meile ka kohustuse. Asu-\ngem kõik Jumala riigi aerude juurde.\nElagem ja töötagem nii, et Kristus\nvõiks valitseda meis ja meie kaudu\nka maailmas.\n",
"265": "-259-\n_Jumala lapse õigus_\nalguses oma loomistöö Poja kaudu,\nnii teeb ta seda ka praegu. \"Kõik\non tekkinud tema läbi,ja ilma tema-\nta ei ole tekkinud midagi,mis on\ntekkinud\" (Joh.1,3).Inimene loodi\nalguses Kristuse kaudu,ja uue ini-\nmese loomine toimub jälle Kristuse\nkaudu. Olgu siinkohal öeldud, et\nKristuse tööd ei saa lahutada Püha\nVaimu tööst. Nii nagu Kristusest\nmöödudes ei või keegi saada Jumala\nlapseks, nii ei või keegi selleks\nsaada ilma Püha Vaimuta. Nii nagu\nloomistöös oli Jumala Vaim kaaste-\ngev,nii ka uussünnis.\"Aga et te\nnüüd olete lapsed,on Jumal läkita-\nnud teie südamesse oma Poja Vaimu,\nkes hüüab: \"Aba, Isa!\" (Gal.4,6).\nIga taassündinud inimene on Vaimust\nsündinud inimene (Joh.3,5).\n\nNii nagu ilma Kristuseta ei või\nkeegi saada Jumala lapseks, nii\n~ei või keegi sel-~\n~leks saada ilma~\n~usuta.~ Usk on meiepoolne osa.\nJumal on andnud meile Kristuse ja\nteeb Püha Vaimu läbi evangeeliumi\nmeile elavaks, ja meie ülesandeks\njääb Kristuse tööd usus vastu võtta.\nUsk, mis toob meile Jumala lapse\nõiguse,ei ole usk endasse,oma tun-\nnetesse ega oma võimetesse, vaid\nJumalasse. Johannes ei kutsunud\nimetlema ennast ega oma saavutusi,\nvaid Jumala armastust.Ja seda ar-\nmastust ta usaldas lõplikult.Juma-\n",
"310": "-304-\n_Uus otsus_\n\n~Sellepärast ju-~\n~hib ta tähelepanu~\n~endiste usklike~\n~eeskujule.~ Nende elu,\nkes enne meid on vaimulikul alal\nsaavutanud häid tulemusi, peaks\nolema meile virgutuseks. Joosua\nalustas oma kõnet _Aabrahami lahku-_\n_misega_ vanematekodunt, kus teeniti\n\"teisi jumalaid\" (s.2). Selle mee-\nnutamine oli erakordselt tark tegu,\nsest Joosua ajal oli Iisraeli usu-\nelu peamiseks ohuks ebajumalate\nteenimine. Kui Aabraham hülgas\nebajumalad, kas siis ta järglased\nei peaks tegema sama? Joosua nägi,\nkui vajalik on selge piirjoone\ntõmbamine Iisraeli usu ja paganate\nusu, Iisraeli kõlbluse ja paganate\nkõlbluse vahel. Kõik, kes olid\npiiritunde vastu eksinud, pidid\nmeelt parandama,ebajumalad hülga-\nma ja tegema uue otsuse. Joosua\nütles julgelt: \"Ja nüüd saatke ära\nvõõrad jumalad, mis teie seas on\"\n(s.23). Küllap ta siis teadis, et\nrahval neid oli. Kui mõni arvas,\net tal on kodus vaid väike teeravi-\nkujuke, mis ei tohiks olla ohtlik,\nsiis pidi ta nüüd oma seisukoha\nümber hindama. Ka väike ebajumal\non vaja ära anda. Teine ehk arvas,\net tal on kallis \"valatud kuju\",\nmille väärtus on 200 hõbeseeklit,\nnagu see esines Miika kojas (Koht.\n18,4), ja niisugust majanduslikku\n",
"355": "-349-\n_Tunnistajate pilv_\nseda, et ta elas kui võõras ja maja-\nline ning ootas. Mitte igapäev ei\nolnud Aabraham inglite seltskonnas.\nMoosese elus oli 40 aastat vaikust.\nNeed mehed suutsid olla suurtel\nsilmapilkudel suured selletõttu, et\nnad tavalistel aegadel suutsid olla\nustavad. Ainult see, kes piskus on\nustav, pannakse palju üle.\n\n~Võit usu alal~\n~kuulub neile, kes~\n~on valmis vaeva~\n~nägema.~ _Töö loob väärtusi_ aja-\nlikus ja vaimulikus elus. Tunnista-\njate hulgas on need, kes midagi te-\ngid. Aabel ohverdas, Noa ehitas,\nAabraham usaldas, Mooses nägi Juma-\nla rahvaga vaeva, ja nii võiksime\nrääkida veel paljude tunnistajate\ntegudest. Võit saavutatakse vaevaga.\nMäletan oma elus rasket momenti,kui\notsustasin minna õppima võõrsile.\nKohale jõudes pühitses õppeasutus\nparajasti sajanda aasta juubelit.\nRäägiti neist, kes saja aasta eest\nolid tööd alustanud, ja meenutati\nnende saavutisi, kes saja aasta kes-\ntel olid lõpetanud. Välja oli pandud\ntuntud jutlustajate, misjonäride,\nautorite ja õppejõudude pilte.Esime-\nne mulje sellest oli hirmutav. Kui-\ndas suudan mina olla nende väikene-\ngi järglane? Aga siis tundus mulle,\nnagu oleksin endiste lõpetajate sõb-\nralikud pildid mulle öelnud: \"Ka\nmeile oli kord õppimine raske, kuid\n"
}''')

lock = threading.Lock()


def api_key():
    """Key from api_key.txt next to this script, else the environment, else ask."""
    here = Path(__file__).resolve().parent
    for name in ("api_key.txt", "api_key.txt.txt"):   # Windows may hide a second .txt
        f = here / name
        if f.is_file():
            key = f.read_text(encoding="utf-8-sig").strip().strip("\"'")
            if key:
                print(f"Using the key from {name}")
                return key
            print(f"{name} is empty.")
    return (os.environ.get("ANTHROPIC_API_KEY") or
            getpass.getpass("Claude API key (not shown while you paste): ")).strip()


def page_image(scans, year, page):
    """Return the original embedded scan as (media type, bytes)."""
    import pymupdf
    with pymupdf.open(Path(scans) / FILE.format(year=year)) as doc:
        p = doc[page - 1]
        images = p.get_images(full=True)
        if len(images) == 1 and not p.rotation:
            im = doc.extract_image(images[0][0])
            if im["ext"] in ("jpeg", "jpg", "png"):
                return ("image/png" if im["ext"] == "png" else "image/jpeg"), im["image"]
        return "image/png", p.get_pixmap(dpi=300, colorspace=pymupdf.csGRAY).tobytes("png")


def cost(model, usage):
    _, pin, pout = MODELS[model]
    return (usage["in"] * pin + usage["out"] * pout) / 1e6


def transcribe(client, model, image):
    kind, data = image
    r = client.messages.create(
        model=model,
        max_tokens=MAX_TOKENS,
        system=PROMPT,
        output_config={"effort": "low"},
        messages=[{"role": "user", "content": [
            {"type": "image", "source": {"type": "base64", "media_type": kind,
                                         "data": base64.b64encode(data).decode()}},
            {"type": "text", "text": "Transcribe this page."}]}],
    )
    text = "".join(b.text for b in r.content if b.type == "text").strip()
    return {"text": text, "stop": r.stop_reason,
            "in": r.usage.input_tokens, "out": r.usage.output_tokens}


# ---------- comparison ----------

def plain(s):
    s = s.replace("[?]", "").replace("[...]", "")
    s = re.sub(r"[_~]", "", s)
    return re.sub("[\u201c\u201d\u201e]", '"', s)


def words(s):
    return re.sub(r"(?<=[^\W\d_])-\s*\n\s*", "", plain(s)).split()


def char_errors(ref, got):
    a, b = (re.sub(r"[\s-]", "", plain(x)) for x in (ref, got))
    prev = list(range(len(b) + 1))
    for i, x in enumerate(a, 1):
        cur = [i]
        for j, y in enumerate(b, 1):
            cur.append(min(prev[j] + 1, cur[-1] + 1, prev[j - 1] + (x != y)))
        prev = cur
    return prev[-1], len(a)


def differences(a, b):
    """Places where two transcripts have different words."""
    x, y = words(a), words(b)
    out = []
    for tag, i1, i2, j1, j2 in difflib.SequenceMatcher(None, x, y, autojunk=False).get_opcodes():
        # ignore differences that are only spacing or hyphens
        if tag != "equal" and re.sub("-", "", "".join(x[i1:i2])) != re.sub("-", "", "".join(y[j1:j2])):
            out.append((" ".join(x[i1:i2]) or "(nothing)", " ".join(y[j1:j2]) or "(nothing)",
                        " ".join(x[max(0, i1 - 3):i1])))
    return out


def report(out, scans, results):
    ids = list(MODELS)
    e = html.escape
    rows = []
    for m in ids:
        done = [r for (mm, _, _), r in results.items() if mm == m]
        if not done:
            continue
        spent = sum(cost(m, r) for r in done)
        per = spent / len(done)
        err = tot = 0
        for (mm, y, p), r in results.items():
            ref = REFERENCE.get(str(p)) if y == 1966 else None
            if mm == m and ref:
                d, n = char_errors(ref, r["text"])
                err, tot = err + d, tot + n
        unsure = sum(r["text"].count("[?]") + r["text"].count("[...]") for r in done)
        rows.append((MODELS[m][0], len(done), f"${spent:.3f}", f"{sum(r['out'] for r in done) / len(done):.0f}",
                     f"{100 * err / tot:.2f}%" if tot else "-", unsure,
                     f"${per * TOTAL_PAGES:.0f}", f"${per * TOTAL_PAGES / 2:.0f}"))
    head = ("Model", "Pages", "Test cost", "Output tokens/page", "Characters differing from pilot",
            "Marked unsure", f"All {TOTAL_PAGES} pages", "Same, batch mode")
    print("\n" + " | ".join(head))
    for r in rows:
        print(" | ".join(map(str, r)))

    h = ["""<!doctype html><html lang="en"><meta charset="utf-8"><title>OCR test: Osvald Tark</title><style>
body{font:15px/1.45 system-ui,sans-serif;margin:24px;color:#222;background:#fff}
table{border-collapse:collapse;margin:12px 0}td,th{border:1px solid #ccc;padding:5px 9px;text-align:left;vertical-align:top}
th{background:#f2f2f2}.pg{display:flex;gap:14px;align-items:flex-start;overflow-x:auto}.pg img{width:520px;flex:none;border:1px solid #ccc}
pre{font:13px/1.4 Consolas,monospace;margin:0;padding:8px;border:1px solid #ddd;flex:none;min-width:330px}
h2{margin-top:44px;border-top:2px solid #444;padding-top:14px}.warn{color:#a00}</style>
<h1>OCR test: three Claude models</h1>""",
         "<table><tr>" + "".join(f"<th>{e(x)}</th>" for x in head) + "</tr>",
         *("<tr>" + "".join(f"<td>{e(str(x))}</td>" for x in r) + "</tr>" for r in rows), "</table>",
         "<p>The pilot transcript was made by Claude Opus 5.6 and has not been proofread, so the "
         "&quot;differing&quot; column favours Opus. The fair test is the list of differences under each page: "
         "check each against the scan and note which model is right.</p>"]
    for y, p in PAGES:
        have = [m for m in ids if (m, y, p) in results]
        if not have:
            continue
        kind, data = page_image(scans, y, p)
        h.append(f"<h2>{y}, PDF page {p}</h2>")
        for m in have:
            stop = results[m, y, p]["stop"]
            if stop != "end_turn" or not results[m, y, p]["text"]:
                h.append(f"<p class=warn>{MODELS[m][0]}: incomplete answer ({e(str(stop))})</p>")
        for a, b in itertools.combinations(have, 2):
            if a != ids[0] and ids[0] in have:
                continue  # compare everything with the first model
            d = differences(results[a, y, p]["text"], results[b, y, p]["text"])
            h.append(f"<p><b>{MODELS[a][0]} / {MODELS[b][0]}:</b> {len(d)} differences</p>")
            if d:
                h.append(f"<table><tr><th>After the words</th><th>{MODELS[a][0]}</th><th>{MODELS[b][0]}</th></tr>" +
                         "".join(f"<tr><td>{e(c)}</td><td>{e(u)}</td><td>{e(v)}</td></tr>" for u, v, c in d) + "</table>")
        h.append(f'<div class=pg><img alt="Scan" src="data:{kind};base64,{base64.b64encode(data).decode()}">' +
                 "".join(f"<pre><b>{MODELS[m][0]}</b>\n\n{e(results[m, y, p]['text'])}</pre>" for m in have) + "</div>")
    f = out / "report.html"
    f.write_text("\n".join(h), encoding="utf-8")
    print(f"\nReport: {f}")


def main():
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    ap = argparse.ArgumentParser(description="Compare Claude models on 20 scanned pages.")
    ap.add_argument("--scans", default=SCANS, help="folder with the PDFs")
    ap.add_argument("--out", default=str(Path(__file__).resolve().parent / "ocr_test"), help="results folder")
    ap.add_argument("--check", action="store_true", help="only check files and libraries; costs nothing")
    ap.add_argument("--max-usd", type=float, default=3.0, help="stop starting new pages at this total (default 3)")
    a = ap.parse_args()

    try:
        import anthropic, pymupdf  # noqa: F401
    except ImportError as ex:
        sys.exit(f"Missing library: {ex.name}\nRun:  py -m pip install anthropic pymupdf")

    missing = [n for n in sorted({FILE.format(year=y) for y, _ in PAGES}) if not (Path(a.scans) / n).is_file()]
    if missing:
        sys.exit(f"Not found in {a.scans}:\n  " + "\n  ".join(missing))
    images = {}
    for y, p in PAGES:
        images[y, p] = page_image(a.scans, y, p)
    print(f"{len(images)} pages read, {sum(len(d) for _, d in images.values()) / 1e6:.1f} MB.")
    if a.check:
        print("Everything is ready. Run again without --check to start the test.")
        return

    out = Path(a.out)
    results, jobs = {}, []
    for m in MODELS:
        (out / m).mkdir(parents=True, exist_ok=True)
        for y, p in PAGES:
            f = out / m / f"{y}_{p:03d}.json"
            if f.is_file():
                results[m, y, p] = json.loads(f.read_text(encoding="utf-8"))
            else:
                jobs.append((m, y, p))
    spent = [sum(cost(k[0], r) for k, r in results.items())]
    failed = []

    if jobs:
        key = api_key()
        client = anthropic.Anthropic(api_key=key, max_retries=5, timeout=300)
        stop = threading.Event()

        def work(job):
            if stop.is_set():
                return job, None
            if spent[0] >= a.max_usd:
                stop.set()
                return job, None
            m, y, p = job
            r = transcribe(client, m, images[y, p])
            with lock:
                spent[0] += cost(m, r)
            if r["text"] and r["stop"] == "end_turn":   # keep only complete pages
                f = out / m / f"{y}_{p:03d}.json"
                tmp = f.with_suffix(".tmp")
                tmp.write_text(json.dumps(r, ensure_ascii=False, indent=1), encoding="utf-8")
                tmp.replace(f)
                f.with_suffix(".txt").write_text(r["text"], encoding="utf-8")
            return job, r

        with ThreadPoolExecutor(WORKERS) as ex:
            futures = {ex.submit(work, j): j for j in jobs}
            try:
                for n, fu in enumerate(as_completed(futures), 1):
                    m, y, p = futures[fu]
                    label = f"[{n}/{len(jobs)}] {MODELS[m][0]:<10} {y} p.{p}"
                    try:
                        _, r = fu.result()
                    except (anthropic.AuthenticationError, anthropic.PermissionDeniedError) as err:
                        if not stop.is_set():
                            print(f"The API key was refused: {err}")
                        stop.set()
                        failed.append((m, y, p))
                        continue
                    except anthropic.APIError as err:
                        print(f"{label}  FAILED: {err}")
                        failed.append((m, y, p))
                        continue
                    if r is None:
                        failed.append((m, y, p))
                        continue
                    results[m, y, p] = r
                    note = "" if r["stop"] == "end_turn" else f"  INCOMPLETE ({r['stop']})"
                    print(f"{label}  total ${spent[0]:.3f}{note}")
            except KeyboardInterrupt:
                stop.set()
                ex.shutdown(cancel_futures=True)
                sys.exit("\nStopped. Finished pages are saved; run again to continue.")

    if results:
        report(out, a.scans, results)
    if spent[0] >= a.max_usd:
        print(f"Spending limit of ${a.max_usd:.2f} reached. Use --max-usd to raise it.")
    if failed:
        sys.exit(f"{len(failed)} pages not done. Run again to retry only those.")


if __name__ == "__main__":
    main()

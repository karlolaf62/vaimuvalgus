"""Osvald Tärgi jutlused: Wordi failid -> UTF-8 SQL-fail tabeli chapters täitmiseks.

Kasutamine (kaustas python):
    py tark_sql.py chapters.csv
    py tark_sql.py chapters.csv --years 1966-1970
    py tark_sql.py chapters.csv --accept 1971/3
    py tark_sql.py chapters.csv --split 500      (kuni 500 KB failid phpMyAdmini jaoks)

chapters.csv = andmebaasi eksport (veerud doc_id, doc, id, sort_order, pdf_page, title), päring:
    SELECT d.id doc_id, d.title doc, d.is_published, c.id, c.sort_order, c.pdf_page, c.title
    FROM documents d LEFT JOIN chapters c ON c.document_id = d.id
    WHERE d.title LIKE '%jutlused%' ORDER BY d.title, c.sort_order, c.id;

Wordi faile ainult loetakse. Skripti võib pärast parandusi uuesti käivitada:
SQL muudab ainult neid ridu, mille tekst on muutunud. Halduses muudetud tekste (text_edited_at on täidetud)
import ei puuduta ja näitab lõpus nende loendi. Failis tark_parandused.txt olevad parandused tehakse
igal impordil. Kui mõni vaste on kahtlane või puudub, siis SQL-faili ei looda, vaid näidatakse loend.
"""

import argparse
import csv
import difflib
import html
import re
import sys
from pathlib import Path

from docx import Document
from docx.oxml.ns import qn

HERE = Path(__file__).resolve().parent
WORD_DIR = HERE / "ocr_full"
OUT_FILE = HERE / "sql" / "tark_jutlused.sql"
CORRECTIONS_FILE = HERE / "tark_parandused.txt"

# Jutluste arv aastas; kui Wordi failis on teine arv, on mõni pealkiri kadunud või lisandunud
EXPECTED = {1966: 45, 1967: 36, 1968: 44, 1969: 46, 1970: 42, 1971: 31, 1972: 28, 1973: 24, 1974: 25, 1975: 22}
SKIP_HEADINGS = ("SISUKORD", "KIRJAKOHTADE")
MIN_SIMILARITY = 0.85   # pealkirjade sarnasus, millest alates vaste on kindel
MIN_BYTES = 3000        # lühem tekst on tõenäoliselt katkenud (lühim jutlus on praegu üle 5000)

# Käsitsi kinnitatud vasted: (pealkiri andmebaasis, õige pealkiri). Import parandab ka pealkirja.
# Kehtib ainult siis, kui andmebaasis on täpselt see pealkiri; hiljem halduses muudetud pealkirja ei puututa.
CONFIRMED = {
    "1968/16": ("Jeesus ja Kaivas (Kaifas)", "Kristus ja Kaivas"),
    # "Kaks lühijutlust ühendatud" on joonealune märkus ja jääb jutluse teksti
    "1968/22": ("Usklik pärast nelipüha (kaks lühijutlust)", "Usklik pärast nelipüha"),
    # Sisukorras "Püüdlik usuelu", jutluse enda pealkiri on õige
    "1970/30": ("Püüdlik usuelu", "Püüdlik usklik"),
}

PAGE = re.compile(r"\[(\d{1,3}|PDF \d+)\][\u00a0 ]?")
MISSING_PAGE = re.compile(r"\[Originaali lehekülg \d+ puudub\.\]")
WORD = re.compile(r"[^\W_]+")


# ---------- Wordi failide lugemine ----------

def is_emphasis(run):
    """Allajoonimine, sõrendus ja kaldkiri on kõik rõhutus."""
    spacing = run._r.find(".//" + qn("w:spacing"))
    return bool(run.italic or run.underline or spacing is not None)


def pieces(paragraph):
    """Lõigu tekst tükkidena [(tekst, rõhutatud)]; ühesuguse vormindusega naabrid liidetud."""
    result = []
    for run in paragraph.runs:
        if not run.text:
            continue
        # Wordis hiljem parandatud leheküljenumber võib olla halli värvita, seetõttu värvi ei kontrollita
        emphasis = is_emphasis(run)
        if result and result[-1][1] == emphasis:
            result[-1] = (result[-1][0] + run.text, emphasis)
        else:
            result.append((run.text, emphasis))
    return result


def escape(text):
    # Kaldkriips olemina, et SQL töötaks ka NO_BACKSLASH_ESCAPES režiimis
    return html.escape(text, quote=False).replace("\\", "&#92;")


def piece_html(text, emphasis):
    """Ühe tüki HTML: leheküljenumbrid ja ebakindlad kohad span'iks, rõhutus em'iks."""
    out = []
    for part in re.split(r"(\[(?:\d{1,3}|PDF \d+)\][\u00a0 ]?)", text):
        page = PAGE.fullmatch(part)
        if page:
            # [PDF 4] = numbrita lehekülg, seda ei näidata
            if page[1].isdigit():
                out.append(f'<span class="page-mark" title="Lehekülg {page[1]}">{page[1]}</span> ')
            continue
        if not part:
            continue
        inner = escape(part).replace("\t", " ").replace("\n", "<br>")
        inner = re.sub(r"\[\?\]", '<span class="unsure" title="Ebakindel sõna">[?]</span>', inner)
        inner = re.sub(r"\[\.\.\.\]", '<span class="unsure" title="Loetamatu koht">[...]</span>', inner)
        if emphasis and inner.strip():
            head, body, tail = re.fullmatch(r"(\s*)(.*?)(\s*)", inner, re.S).groups()
            inner = f"{head}<em>{body}</em>{tail}"
        out.append(inner)
    return "".join(out)


def paragraph_html(paragraph):
    text = paragraph.text.strip()
    if not text:
        return ""
    # Teade puuduva lehekülje kohta on alati kaldkirjas, ka siis, kui Wordis on see tavaline tekst
    if MISSING_PAGE.fullmatch(text):
        return f"<p><em>{escape(text)}</em></p>"
    if re.fullmatch(r"[*\s]+", text):
        return "<p>* * *</p>"
    markup = "".join(piece_html(t, e) for t, e in pieces(paragraph)).strip()
    # Mitu tühikut järjest pole veebilehel näha ja redaktor teeb need niikuinii üheks
    return "<p>" + re.sub(r"[ \u00a0]+", " ", markup) + "</p>"


def read_sermons(year):
    """Aasta jutlused järjekorras: pealkiri, algusleht, HTML, lihttekst."""
    path = WORD_DIR / f"Osvald_Tark_jutlused_{year}.docx"
    sermons, current = [], None
    for paragraph in Document(str(path)).paragraphs:
        if paragraph.style.name == "Heading 1" and paragraph.text.strip():
            title = " ".join(paragraph.text.split())
            current = None
            if not title.upper().startswith(SKIP_HEADINGS):
                current = {"year": year, "number": len(sermons) + 1, "title": title, "html": [], "paragraphs": []}
                sermons.append(current)
        elif current is not None:
            if markup := paragraph_html(paragraph):
                current["html"].append(markup)
                current["paragraphs"].append(paragraph.text)
    for sermon in sermons:
        sermon["body"] = "\n".join(sermon.pop("html"))
        sermon["page"] = start_page(sermon["paragraphs"])
    return sermons


def start_page(paragraphs):
    """Jutluse esimene lehekülg; numbrita alguse korral arvutatakse järgmise numbri järgi."""
    marks = PAGE.findall("\n".join(paragraphs))
    for index, mark in enumerate(marks):
        if mark.isdigit():
            return int(mark) - index
    return None


# ---------- Kontroll ----------

def plain(text):
    """Võrdlemiseks: ainult nähtavad märgid, ilma tühikute ja leheküljenumbriteta."""
    return re.sub(r"\s+", "", PAGE.sub("", text))


def body_text(body):
    body = re.sub(r'<span class="page-mark"[^>]*>\d+</span>', "", body)
    return html.unescape(re.sub(r"<[^>]+>", "", body))


def check(year, sermons):
    """Tagastab vigade loendi; tühi loend = kõik korras."""
    errors = []
    if len(sermons) != EXPECTED[year]:
        errors.append(f"{year}: Wordis on {len(sermons)} jutlust, peab olema {EXPECTED[year]}")
    for s in sermons:
        name = f"{year}/{s['number']} {s['title']}"
        if len(s["body"].encode()) < MIN_BYTES:
            errors.append(f"{name}: tekst on tühi või kahtlaselt lühike")
        if plain(body_text(s["body"])) != plain("".join(s["paragraphs"])):
            errors.append(f"{name}: HTML-i tekst erineb Wordi tekstist")
        if "\ufffd" in s["body"]:
            errors.append(f"{name}: vigane märk tekstis")
    return errors


# ---------- Parandused ----------

def read_corrections(path):
    """Paranduste loend: {"1966/24": [(vana, uus), ...]}."""
    corrections = {}
    for number, line in enumerate(path.read_text(encoding="utf-8-sig").splitlines(), 1):
        if not line.strip() or line.startswith("#"):
            continue
        parts = [part.strip() for part in line.split("|")]
        if len(parts) != 3 or not re.fullmatch(r"\d{4}/\d+", parts[0]) or not all(parts):
            sys.exit(f"{path.name}, rida {number}: peab olema kujul aasta/number | vana | uus")
        corrections.setdefault(parts[0], []).append((parts[1], parts[2]))
    return corrections


def correction_pattern(text, in_html):
    """Regulaaravaldis paranduse vanale tekstile: terved sõnad; tühiku kohal võib HTML-is rõhutus katkeda."""
    space = r"(?:</em>\s<em>|\s)" if in_html else r"[^\S\n]+"
    out = []
    for part in re.split(r"(\s*\[\d{1,3}\]\s*|\s*¶\s*|\s+)", text):
        number = part.strip(" []")
        if part and part.strip() and part.strip().startswith("[") and number.isdigit():
            # Leheküljenumber sõna keskel; rõhutuse lõpp ja algus selle ümber jäävad alles
            out.append(rf'(</em>)?\s*<span class="page-mark"[^>]*>{number}</span>\s*(<em>)?' if in_html
                       else rf"\s*\[{number}\]\s*")
        elif part.strip() == "¶":
            out.append(r"(?:</em>)?\s*</p>\n<p>(?:<em>)?" if in_html else r"\s*\n\s*")
        elif part.isspace():
            out.append(space)
        else:
            out.append(re.escape(piece_html(part, False) if in_html else part))
    start = r"(?<!\w)" if text[0].isalnum() else ""
    end = r"(?!\w)" if text[-1].isalnum() else ""
    return re.compile(start + "".join(out) + end)


def correction_result(match, text, in_html):
    """Paranduse uus tekst leitud koha jaoks."""
    if not in_html:
        return text
    page = re.search(r'<span class="page-mark"[^>]*>\d+</span>', match[0])
    result = escape(text)
    if page:
        result = re.sub(r"\s*\[\d{1,3}\]\s*",
                        lambda _: f"{match[1] or ''} {page[0]} {match[2] or ''}", result)
    return result.strip()


def correct(sermon, corrections):
    """Teeb jutluse parandused; tagastab need, mille teksti ei leitud (Wordis juba parandatud ei loe)."""
    missing = []
    for old, new in corrections.get(f"{sermon['year']}/{sermon['number']}", []):
        pattern = correction_pattern(old, True)
        if pattern.search(sermon["body"]):
            sermon["body"] = pattern.sub(lambda m: correction_result(m, new, True), sermon["body"])
            plain_pattern = correction_pattern(old, False)
            sermon["paragraphs"] = plain_pattern.sub(lambda m: new, "\n".join(sermon["paragraphs"])).split("\n")
        elif not correction_pattern(new, True).search(sermon["body"]):
            missing.append(f"{sermon['year']}/{sermon['number']}: {old}")
    return missing


# ---------- Peatükkide sobitamine ----------

def read_chapters(path):
    """Andmebaasi eksport: {aasta: [peatükid järjekorras]}."""
    text = path.read_text(encoding="utf-8-sig")
    dialect = csv.Sniffer().sniff(text.splitlines()[0], delimiters=",;\t")
    rows = list(csv.DictReader(text.splitlines(), delimiter=dialect.delimiter))
    missing = {"doc_id", "doc", "id", "sort_order", "pdf_page", "title"} - set(rows[0] if rows else [])
    if missing:
        sys.exit(f"{path.name}: puuduvad veerud {', '.join(sorted(missing))}")

    number = lambda value: int(value) if value and value.strip().isdigit() else None
    years, documents = {}, {}
    for row in rows:
        year = re.search(r"\b(19[67]\d)\b", row["doc"])
        if not year or int(year[1]) not in EXPECTED:
            continue
        year = int(year[1])
        if documents.setdefault(year, row["doc_id"]) != row["doc_id"]:
            sys.exit(f"{year}: andmebaasis on mitu selle aasta dokumenti, jäta eksporti ainult õige")
        years.setdefault(year, [])
        if number(row["id"]):
            years[year].append({"id": int(row["id"]), "doc_id": int(row["doc_id"]), "title": row["title"],
                                "order": number(row["sort_order"]) or 0, "page": number(row["pdf_page"])})
    for chapters in years.values():
        chapters.sort(key=lambda c: (c["order"], c["id"]))
    return years


def fold(title):
    """Pealkiri võrdlemiseks: väiketähed, ainult tähed ja numbrid; õ = ö (vana kirjutusmasin)."""
    return "".join(WORD.findall(title.lower())).replace("õ", "ö")


def match(sermons, chapters, accepted):
    """Vaste = sama järjekorranumber, lehekülg kuni 1 võrra erinev ja sarnane pealkiri."""
    matched, problems = [], []
    for s in sermons:
        name = f"{s['year']}/{s['number']}"
        label = f"{name:8} lk {s['page']} {s['title']}"
        chapter = chapters[s["number"] - 1] if s["number"] <= len(chapters) else None
        if chapter is None:
            problems.append(f"PUUDUB   {label}")
            continue
        page_ok = None not in (chapter["page"], s["page"]) and abs(chapter["page"] - s["page"]) <= 1
        similarity = difflib.SequenceMatcher(None, fold(chapter["title"]), fold(s["title"])).ratio()
        old_title, new_title = CONFIRMED.get(name, (None, None))
        is_confirmed = chapter["title"].strip() == old_title
        chapter["new_title"] = new_title if is_confirmed else None
        # Kinnitatud on ainult pealkirja erinevus; lehekülg peab ikkagi sobima
        if page_ok and (similarity >= MIN_SIMILARITY or is_confirmed or name in accepted):
            matched.append((s, chapter))
        else:
            problems.append(f"KAHTLANE {label}\n         andmebaasis: id {chapter['id']}, lk {chapter['page']} "
                            f"{chapter['title']} (sarnasus {similarity:.2f})")
    for extra in chapters[len(sermons):]:
        problems.append(f"ÜLEARUNE andmebaasis: id {extra['id']}, lk {extra['page']} {extra['title']}")
    return matched, problems


# ---------- Otsingutekst ----------

def load_analyzer():
    """EstNLTK morfoloogiline analüsaator või None, kui paketti pole paigaldatud."""
    try:
        from estnltk.vabamorf.morf import Vabamorf
    except ImportError:
        return None
    return Vabamorf.instance()


def search_text(paragraphs, analyzer):
    """Teksti sõnad ja algvormid; vorming on kirjas failis app/Support/ChapterSearch.php."""
    text = "\n".join(PAGE.sub("", p) for p in paragraphs)
    text = re.sub(r"\[(?:\?|\.\.\.)\]", "", text)
    words = WORD.findall(text.lower())
    lemmas = {}
    if analyzer:
        for sentence in re.split(r"(?<=[.!?])\s+|\n", text):
            tokens = re.findall(r"[^\W_]+|[.,!?;:]", sentence)
            if not tokens:
                continue
            for item in analyzer.analyze(tokens, disambiguate=True, guess=True, propername=True):
                form = item["text"].lower()
                for analysis in item["analysis"]:
                    lemma = "".join(WORD.findall(analysis["lemma"].lower()))
                    # Sõna algusega leitavaid vorme pole vaja korrata
                    if len(lemma) > 1 and WORD.fullmatch(form) and not form.startswith(lemma):
                        lemmas.setdefault(lemma, set()).add(form)
    groups = [":".join([lemma, *sorted(forms)]) for lemma, forms in sorted(lemmas.items())]
    return f" {' '.join(words)} | {' '.join(groups)} "


# ---------- SQL ----------

def quote(text):
    return "'" + text.replace("'", "''") + "'"


def sermon_sql(sermon, chapter, analyzer):
    """Ühe jutluse SQL-käsud."""
    where = f"WHERE id = {chapter['id']} AND document_id = {chapter['doc_id']}\n"
    # Võrdlus baithaaval (BINARY), sest andmebaasi võrdlus ei erista suuri ja väikseid tähti.
    # Tühja muutujaga (nt poolikult käivitatud fail) olemasolevat teksti ei muudeta.
    sql = (f"\n-- {sermon['year']}/{sermon['number']} {sermon['title']}\n"
           f"SET @body = {quote(sermon['body'])};\n"
           f"SET @search = {quote(search_text(sermon['paragraphs'], analyzer))};\n"
           "UPDATE chapters SET body = @body, search_text = @search, updated_at = UTC_TIMESTAMP()\n"
           f"{where}"
           "  AND text_edited_at IS NULL AND @body IS NOT NULL AND @search IS NOT NULL\n"
           "  AND NOT (BINARY body <=> BINARY @body AND BINARY search_text <=> BINARY @search);\n")
    if chapter["new_title"]:
        sql += (f"UPDATE chapters SET title = {quote(chapter['new_title'])}, updated_at = UTC_TIMESTAMP()\n"
                f"{where}  AND BINARY title = BINARY {quote(chapter['title'])};\n")
    return sql


def write_file(path, parts):
    """Iseseisev SQL-fail: oma transaktsioon ja kontroll. parts = [(peatüki id, SQL)]."""
    ids = ", ".join(str(chapter_id) for chapter_id, _ in parts)
    path.write_text(
        "-- Osvald Tärgi jutluste täistekstid. Loodud skriptiga python/tark_sql.py, käsitsi mitte muuta.\n"
        "-- Enne importi tee andmebaasist varukoopia ja käivita migratsioonid (php artisan migrate).\n"
        "SET NAMES utf8mb4;\nSTART TRANSACTION;\n"
        + "".join(sql for _, sql in parts)
        + "\nCOMMIT;\n\n-- Halduses muudetud tekstid, mis jäeti vahele\n"
        "SELECT id, title AS vahele_jaetud, text_edited_at FROM chapters "
        f"WHERE text_edited_at IS NOT NULL AND id IN ({ids});\n"
        "-- Kontroll: mõlemad arvud peavad olema võrdsed\n"
        f"SELECT {len(parts)} AS oodatud, COUNT(*) AS tekstiga FROM chapters "
        f"WHERE body IS NOT NULL AND id IN ({ids});\n",
        encoding="utf-8", newline="\n")


def write_sql(path, matched, analyzer, split_kb=None):
    """Kirjutab SQL-i ühte faili või split_kb korral mitmesse nummerdatud faili; tagastab failid."""
    files, size = [[]], 0
    for sermon, chapter in matched:
        sql = sermon_sql(sermon, chapter, analyzer)
        length = len(sql.encode("utf-8"))
        if split_kb and files[-1] and size + length > split_kb * 1000:
            files.append([])
            size = 0
        files[-1].append((chapter["id"], sql))
        size += length

    path.parent.mkdir(exist_ok=True)
    paths = [path]
    if split_kb:
        # Nimes on ka failide koguarv, et eri kordade osad segi ei läheks: tark_jutlused_01-18.sql
        paths = [path.with_name(f"{path.stem}_{n:02}-{len(files):02}{path.suffix}") for n in range(1, len(files) + 1)]
    for file, parts in zip(paths, files):
        write_file(file, parts)
    return paths


# ---------- Käivitamine ----------

def parse_years(value):
    years = set()
    for part in value.split(","):
        first, _, last = part.partition("-")
        years.update(range(int(first), int(last or first) + 1))
    if unknown := years - set(EXPECTED):
        raise argparse.ArgumentTypeError(f"tundmatu aasta: {sorted(unknown)}")
    return sorted(years)


def main():
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8")
    parser = argparse.ArgumentParser(description="Wordi failidest SQL-fail tabeli chapters täitmiseks")
    parser.add_argument("chapters", type=Path, help="andmebaasi eksport CSV-failina")
    parser.add_argument("--years", type=parse_years, default=sorted(EXPECTED), help="nt 1966-1970")
    parser.add_argument("--accept", default="", help="käsitsi kinnitatud pealkirjad, nt 1971/3,1972/5")
    parser.add_argument("--output", type=Path, default=OUT_FILE)
    parser.add_argument("--split", type=int, metavar="KB", help="jaga kuni nii suurteks failideks, nt 500")
    args = parser.parse_args()

    accepted = {part.strip() for part in args.accept.split(",") if part.strip()}
    chapters = read_chapters(args.chapters)
    corrections = read_corrections(CORRECTIONS_FILE) if CORRECTIONS_FILE.is_file() else {}
    matched, problems, errors, missing = [], [], [], []
    for year in args.years:
        sermons = read_sermons(year)
        errors += check(year, sermons)
        # Parandused alles pärast Wordi tekstiga võrdlemist
        for sermon in sermons:
            missing += correct(sermon, corrections)
        found, doubts = match(sermons, chapters.get(year, []), accepted)
        matched += found
        problems += doubts
        print(f"{year}: Wordis {len(sermons)}, andmebaasis {len(chapters.get(year, []))}, vasteid {len(found)}")

    for sermon, chapter in matched:
        if chapter["new_title"]:
            print(f"Pealkiri {sermon['year']}/{sermon['number']}: {chapter['title']} -> {chapter['new_title']}")

    if missing:
        print("\nNB! Parandatavat teksti ei leitud:\n  " + "\n  ".join(missing))

    if errors or problems:
        print("\n".join(["", *errors, *problems]))
        sys.exit("\nSQL-faili ei loodud: lahenda ülaltoodud kohad (vt --years ja --accept).")

    analyzer = load_analyzer()
    if analyzer is None:
        print("\nNB! EstNLTK puudub: otsing leiab ainult sõna alguse järgi (py -m pip install estnltk).")
    print(f"\n{len(matched)} jutlust:")
    for path in write_sql(args.output, matched, analyzer, args.split):
        print(f"  {path} ({path.stat().st_size / 1000:.0f} KB)")


if __name__ == "__main__":
    main()

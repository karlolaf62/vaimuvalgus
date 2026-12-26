#!/usr/bin/env python3
"""
Transcribe the Osvald Tark typescripts with Claude Opus 5.6 (batch mode).

Install once:   py -m pip install anthropic pymupdf python-docx spylls
Free check:     py tark_ocr.py --check
One volume:     py tark_ocr.py 1966
Everything:     py tark_ocr.py all
Rebuild files:  py tark_ocr.py 1966 --build      (free, no API calls)

Keep api_key.txt, the folder "ocr_test" and the folder "dict" next to this script.
Results go to "ocr_full". You can stop with Ctrl+C or close the window at any time:
submitted batches keep running at Anthropic, and the same command picks them up again.
The PDFs are only read, never changed.
"""
import argparse, base64, difflib, getpass, hashlib, html, json, os, re, sys, time
from collections import defaultdict
from datetime import datetime, timedelta, timezone
from pathlib import Path

SCANS = r"D:\Kasutaja\Pictures\Scans"
FILE = "osvald_tark_jutlused_{year}.pdf"
YEARS = list(range(1966, 1976))
MODEL = "claude-opus-5-6"
PRICE_IN, PRICE_OUT = 2.00, 10.00        # USD per million tokens, batch mode
EST_PER_PAGE = 0.0155                    # measured in the 20-page test
MAX_TOKENS = 8000
CHUNK_BYTES = 60_000_000                 # upload size of one batch (the API allows 256 MB)
HERE = Path(__file__).resolve().parent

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
- If the page has no typed text of its own, reply only with [blank]

Reply with the transcription only, without comments."""


# ---------- files ----------

def write_json(path, data):
    tmp = path.with_suffix(".tmp")
    tmp.write_text(json.dumps(data, ensure_ascii=False, indent=1), encoding="utf-8")
    tmp.replace(path)


def page_image(doc, page):
    """The original embedded scan as (media type, bytes)."""
    import pymupdf
    p = doc[page - 1]
    images = p.get_images(full=True)
    if len(images) == 1 and not p.rotation:
        im = doc.extract_image(images[0][0])
        if im["ext"] in ("jpeg", "jpg", "png"):
            return ("image/png" if im["ext"] == "png" else "image/jpeg"), im["image"]
    return "image/png", p.get_pixmap(dpi=300, colorspace=pymupdf.csGRAY).tobytes("png")


def api_key():
    for name in ("api_key.txt", "api_key.txt.txt"):
        f = HERE / name
        if f.is_file():
            key = f.read_text(encoding="utf-8-sig").strip().strip("\"'")
            if key:
                print(f"Using the key from {name}")
                return key
            print(f"{name} is empty.")
    return (os.environ.get("ANTHROPIC_API_KEY") or
            getpass.getpass("Claude API key (not shown while you paste): ")).strip()


class Store:
    """Finished pages and submitted batches, all on disk."""

    def __init__(self, out):
        self.out = Path(out)
        self.state_file = self.out / "state.json"
        self.state = {"batches": []}
        if self.state_file.is_file():
            self.state = json.loads(self.state_file.read_text(encoding="utf-8"))

    def save(self):
        self.out.mkdir(parents=True, exist_ok=True)
        write_json(self.state_file, self.state)

    def file(self, year, page):
        return self.out / str(year) / "pages" / f"{year}_{page:03d}.json"

    def put(self, year, page, rec):
        f = self.file(year, page)
        f.parent.mkdir(parents=True, exist_ok=True)
        write_json(f, rec)
        f.with_suffix(".txt").write_text(rec["text"], encoding="utf-8")

    def get(self, year, page):
        f = self.file(year, page)
        return json.loads(f.read_text(encoding="utf-8")) if f.is_file() else None

    def open_batches(self):
        return [b for b in self.state["batches"] if not b["done"]]

    def waiting(self):
        return {k for b in self.open_batches() for k in b["keys"]}

    def import_test(self, pages):
        """Reuse the Opus pages already paid for in the 20-page test."""
        n = 0
        for f in (HERE / "ocr_test" / MODEL).glob("*_*.json"):
            y, p = map(int, f.stem.split("_"))
            if y in pages and p <= pages[y] and not self.file(y, p).is_file():
                r = json.loads(f.read_text(encoding="utf-8"))
                if r.get("stop") == "end_turn" and r.get("text"):
                    self.put(y, p, {**r, "source": "test"})
                    n += 1
        return n


# ---------- API ----------

def spent(store):
    total = 0.0
    for f in store.out.glob("*/pages/*.json"):
        r = json.loads(f.read_text(encoding="utf-8"))
        if r.get("source") != "test":
            total += (r["in"] * PRICE_IN + r["out"] * PRICE_OUT) / 1e6
    return total + store.state.get("failed_usd", 0.0)


def request(key, image):
    kind, data = image
    return {"custom_id": key, "params": {
        "model": MODEL, "max_tokens": MAX_TOKENS, "system": PROMPT,
        "output_config": {"effort": "low"},
        "messages": [{"role": "user", "content": [
            {"type": "image", "source": {"type": "base64", "media_type": kind,
                                         "data": base64.b64encode(data).decode()}},
            {"type": "text", "text": "Transcribe this page."}]}]}}


def submit(client, store, keys, reqs):
    """Send one batch. The key list is saved first, so a lost reply can never cause a double charge."""
    import anthropic
    intent = {"id": None, "keys": keys, "done": False, "time": datetime.now(timezone.utc).isoformat()}
    store.state["batches"].append(intent)
    store.save()
    try:
        intent["id"] = client.with_options(max_retries=0, timeout=1800).messages.batches.create(requests=reqs).id
    except anthropic.APIStatusError as err:
        if err.status_code < 500:            # clearly refused: nothing was accepted
            store.state["batches"].remove(intent)
            store.save()
        raise
    store.save()
    print(f"  sent {len(keys)} pages: {intent['id']}")


def recover(client, store):
    """Resolve batches whose reply was lost (connection dropped during upload)."""
    for b in [b for b in store.open_batches() if b["id"] is None]:
        known = {x["id"] for x in store.state["batches"]}
        since = datetime.fromisoformat(b["time"]) - timedelta(minutes=5)
        until = datetime.fromisoformat(b["time"]) + timedelta(minutes=45)
        if datetime.now(timezone.utc) < datetime.fromisoformat(b["time"]) + timedelta(minutes=2):
            time.sleep(30)
        found = None
        for i, r in enumerate(client.messages.batches.list(limit=100)):
            c = r.request_counts
            n = c.processing + c.succeeded + c.errored + c.canceled + c.expired
            if r.id not in known and n == len(b["keys"]) and since <= r.created_at <= until:
                found = r.id
                break
            if r.created_at < since or i > 500:
                break
        if found:
            b["id"] = found
            print(f"  found the interrupted batch again: {found}")
        else:
            store.state["batches"].remove(b)
            print(f"  an interrupted upload of {len(b['keys'])} pages did not arrive; it will be sent again")
        store.save()


def collect(client, store, b):
    ok = 0
    for item in client.messages.batches.results(b["id"]):
        if item.custom_id not in b["keys"]:
            sys.exit(f"Batch {b['id']} contains unexpected pages. Nothing was changed; please report this.")
        y, p = map(int, item.custom_id.split("_"))
        if item.result.type != "succeeded":
            print(f"  {y} p.{p}: {item.result.type}")
            continue
        m = item.result.message
        text = "".join(c.text for c in m.content if c.type == "text").strip()
        rec = {"text": text, "stop": m.stop_reason, "in": m.usage.input_tokens, "out": m.usage.output_tokens}
        if m.stop_reason == "end_turn" and text:
            store.put(y, p, rec)
            ok += 1
        else:
            store.state["failed_usd"] = store.state.get("failed_usd", 0.0) + \
                (rec["in"] * PRICE_IN + rec["out"] * PRICE_OUT) / 1e6
            print(f"  {y} p.{p}: incomplete answer ({m.stop_reason})")
    b["done"] = True
    store.save()
    print(f"  {b['id']}: {ok} of {len(b['keys'])} pages saved")


def missing_pages(store, pages, years):
    wait = store.waiting()
    return [(y, p) for y in years for p in range(1, pages[y] + 1)
            if not store.file(y, p).is_file() and f"{y}_{p:03d}" not in wait]


def send_all(client, store, scans, todo):
    import pymupdf
    by_year = defaultdict(list)
    for y, p in todo:
        by_year[y].append(p)
    for y, plist in by_year.items():
        keys, reqs, size = [], [], 0
        with pymupdf.open(Path(scans) / FILE.format(year=y)) as doc:
            for p in plist:
                r = request(f"{y}_{p:03d}", page_image(doc, p))
                n = len(r["params"]["messages"][0]["content"][0]["source"]["data"]) + 3000
                if keys and size + n > CHUNK_BYTES:
                    submit(client, store, keys, reqs)
                    keys, reqs, size = [], [], 0
                keys.append(r["custom_id"]); reqs.append(r); size += n
            if keys:
                submit(client, store, keys, reqs)


def wait_all(client, store, poll):
    import anthropic
    while store.open_batches():
        for b in store.open_batches():
            try:
                if client.messages.batches.retrieve(b["id"]).processing_status == "ended":
                    collect(client, store, b)
            except (anthropic.APIConnectionError, anthropic.InternalServerError, anthropic.RateLimitError):
                print("  connection problem, trying again shortly")
        left = store.open_batches()
        if left:
            print(f"  {datetime.now():%H:%M}  waiting for {len(left)} batches "
                  f"({sum(len(b['keys']) for b in left)} pages). Ctrl+C is safe.")
            time.sleep(poll)


def process(store, scans, pages, years, a):
    import anthropic
    todo = missing_pages(store, pages, years)
    if not todo and not store.open_batches():
        return
    used = spent(store)
    if todo:
        est = len(todo) * EST_PER_PAGE
        inflight = len(store.waiting()) * EST_PER_PAGE
        print(f"{len(todo)} pages to send, about ${est:.2f}. Spent so far: ${used:.2f}.")
        if used + inflight + est > a.max_usd:
            sys.exit(f"That could pass the limit of ${a.max_usd:.0f}. Use --max-usd to raise it.")
        if not a.yes and input("Start? (y/n) ").strip().lower() not in ("y", "yes", "j", "jah"):
            sys.exit("Nothing was sent.")
    client = anthropic.Anthropic(api_key=api_key(), max_retries=5, timeout=300)
    try:
        for attempt in (1, 2):
            recover(client, store)
            todo = missing_pages(store, pages, years)
            if attempt == 2 and todo and not store.open_batches():
                print(f"{len(todo)} pages failed; trying them once more.")
            if todo:
                send_all(client, store, scans, todo)
            wait_all(client, store, a.poll)
            if not missing_pages(store, pages, years):
                break
    except KeyboardInterrupt:
        sys.exit("\nStopped. Run the same command later to continue.")
    except anthropic.APIConnectionError:
        sys.exit("The connection was lost. Run the same command again to continue.")
    except anthropic.APIStatusError as err:
        sys.exit(f"The API refused the request: {err}\nFinished pages are saved. Run the same command again later.")
    print(f"Spent in the full run so far: ${spent(store):.2f}")


# ---------- text: lines to paragraphs ----------
# Checked by hand against the scans: a page scanned twice whose first copy also picked up text shining
# through from the next page, so the automatic comparison does not recognise it.
LEAVE_OUT = {(1967, 204): 205}

# A paragraph is a list of [character, underlined, letter-spaced, page]; a page mark is ["\0", label, None, page].

NUMBER = re.compile(r"^[\s\-\u2013\u2014_.,]*(\d{1,3})[\s\-\u2013\u2014_.,]*(?:\[\?\])?\s*$")
DATE = re.compile(r"^\W*\d{1,2}\s*\.\s*(\d{1,2}|[IVX]+)\s*\.\s*(19)?\d\d")
END = ".!?:\"\u201c\u201d)\u2026"


def bare(line):
    return re.sub(r"[_~]", "", line.replace("[?]", "")).strip()


def norm(s):
    return re.sub(r"[\W_]+", "", bare(s)).casefold()


def alike(a, b):
    """0 if two titles differ, otherwise how similar they are (up to 1)."""
    a, b = norm(a), norm(b)
    if not a or not b:
        return 0
    score = difflib.SequenceMatcher(None, a, b, autojunk=False).ratio()
    if score >= 0.75:
        return score
    if min(len(a), len(b)) >= 7 and max(len(a), len(b)) < 90 and (a.startswith(b) or b.startswith(a)):
        return 0.5                            # a long title shortened on the following pages
    return 0


def split_top(text):
    """(page number, date line, remaining lines)"""
    lines = [l.rstrip() for l in text.replace("\r", "").split("\n")]
    num = date = None
    while lines:
        if not lines[0].strip():
            lines.pop(0)
        elif num is None and NUMBER.match(lines[0]):
            num = int(NUMBER.match(lines[0])[1]); lines.pop(0)
        elif date is None and len(bare(lines[0])) < 22 and DATE.match(bare(lines[0])):
            date = bare(lines.pop(0))
        else:
            break
    return num, date, lines


def capitals(line):
    letters = [c for c in bare(line) if c.isalpha()]
    return len(letters) > 1 and sum(c.isupper() for c in letters) / len(letters) > 0.8


def capital_title(lines):
    """A title in capitals, also when typed one word per line with gaps: (lines used, title)."""
    if not lines or not capitals(lines[0]):
        return None
    end, words_ = 0, []
    for i, l in enumerate(lines[:16]):
        if capitals(l):
            words_.append(bare(l)); end = i + 1
        elif any(c.isalpha() for c in bare(l)):
            break
        elif re.fullmatch(r"[=\-\s]+", bare(l) or "x"):
            end = i + 1                        # a row of ===== under the title
    return end, re.sub(r"(?<=\w)- (?=\w)", "", " ".join(" ".join(words_).split()))


def preface(lines, header):
    """How many lines stand above a title in capitals (place, date or occasion of the sermon)."""
    seen = 0
    for i, l in enumerate(lines):
        if not l.strip():
            continue
        if seen and capitals(l) and sum(c.isalpha() for c in bare(l)) >= 5 and not lines[i - 1].strip() \
                and (l.strip().startswith("_") or (i + 1 < len(lines) and lines[i + 1].startswith("=="))):
            return i
        seen += 1
        if seen > 3 or len(bare(l)) > 45 or capitals(l) or (header and alike(l, header)):
            return 0
    return 0


def titles(lines):
    """Possible titles at the top: (lines used, title)."""
    caps = capital_title(lines)
    if caps:
        return [caps]
    out = []
    for n in (1, 2, 3):
        part = lines[:n]
        if len(part) < n or not part[-1].strip():
            break
        s = " ".join(map(bare, part))
        if len(s) > 110:
            break
        out.append((n, re.sub(r"(?<=\w)- (?=\w)", "", s)))
    return out


def looks_title(lines, n):
    if capital_title(lines):
        return True
    part = lines[:n]
    text = "".join(map(bare, part))
    letters = [c for c in text if c.isalpha()]
    upper = letters and sum(c.isupper() for c in letters) / len(letters) > 0.8
    under = all(l.strip().startswith("_") and l.strip().rstrip(".").endswith("_") for l in part)
    alone = n < len(lines) and not lines[n].strip()
    return bool(upper or (under and alone))


def match(a, b):
    """Best pair of equal titles between two pages: (lines in a, lines in b)."""
    best = max(((alike(s, t), n, m) for n, s in a for m, t in b), default=(0, 0, 0))
    return best[1:] if best[0] else None


def chars(block, page):
    """Turn marked-up lines into lists of characters with flags."""
    out, u, s = [], False, False
    for line in block:
        line = re.sub(r"_{3,}", lambda m: "\2" * len(m[0]), line.strip())
        row = []
        for c in line:
            if c == "_":
                u = not u
            elif c == "~":
                s = not s
            else:
                row.append(["_" if c == "\2" else c, u, s, page])
        if row:
            out.append(row)
    return out


def text_of(row):
    return "".join(c[0] for c in row)


def width(row):
    return sum(2 if c[2] else 1 for c in row)


def glue(left, right):
    """Join two line ends: remove a dividing hyphen, or put a space between."""
    unsure = text_of(left).endswith("-[?]")
    t = text_of(left[:-3] if unsure else left)
    nxt = text_of(right)
    if re.search(r"[^\W\d_]-$", t) and nxt[:1].isalpha():
        word = re.search(r"([^\W\d_]+)-$", t)[1]
        first = re.match(r"[^\W\d_]+", nxt)[0]
        if first.lower() in ("ja", "v\u00f5i", "ega", "ning", "kui") and len(nxt) > len(first):
            return left + [[" ", False, False, right[0][3]]] + right      # "kriminaal- ja tsiviil..."
        if first[0].isupper() and not word.isupper():
            return left + right                                           # "P\u00f5hja-Eesti"
        base = (left[:-3] if unsure else left)[:-1]
        if unsure:                                                        # keep [?] after the whole word
            flag = [[c, False, False, right[0][3]] for c in "[?]"]
            return base + right[:len(first)] + flag + right[len(first):]
        return base + right
    if re.search(r"\d-$", t) and nxt[:1].isdigit():
        return left + right
    same = left[-1][1] and right[0][1], left[-1][2] and right[0][2]
    return left + [[" ", same[0], same[1], right[0][3]]] + right


def paragraphs(lines, page):
    blocks, cur = [], []
    for l in lines + [""]:
        if l.strip():
            cur.append(l)
        elif cur:
            blocks.append(cur); cur = []
    out = []
    for b in blocks:
        table = sum(bool(re.search(r"\.\s?\.\s?\.|\s\d{1,3}\s*$", bare(l))) for l in b) >= max(3, len(b) / 2)
        rows = chars(b, page)
        if not rows:
            continue
        full = max(map(width, rows))
        para = rows[0]
        for prev, row in zip(rows, rows[1:]):
            first = re.match(r"\S+", text_of(row))[0]
            fits = width(prev) + 1 + len(first) < 0.84 * full and not text_of(prev).endswith("-")
            if fits or (table and not text_of(prev).endswith("-")):
                out.append(para); para = row          # the typist started a new line on purpose
            else:
                para = glue(para, row)
        out.append(para)
    return out


def page_numbers(read):
    """Correct single misread numbers and fill in unnumbered pages from their neighbours."""
    ps = sorted(read)
    fixed, notes = dict(read), {}
    for i, p in enumerate(ps[1:-1], 1):
        a, n, b = read[ps[i - 1]], read[p], read[ps[i + 1]]
        if a and n and b and b - a == 2 and n != a + 1:
            fixed[p], notes[p] = a + 1, n
    known_ = [p for p in ps if fixed[p]]
    for l, r in zip(known_, known_[1:]):
        gap = [p for p in ps if l < p < r]
        if gap and fixed[r] - fixed[l] == len(gap) + 1:
            for k, p in enumerate(gap, 1):
                fixed[p] = fixed[l] + k
    return fixed, notes


def assemble(recs, count, year=None):
    """All pages of a volume as a list of (kind, paragraph)."""
    tops, items, problems = {}, [], []
    text = {p: "" if r["text"].strip() == "[blank]" else r["text"] for p, r in recs.items()}
    skip = set()
    for (y, p), keep in LEAVE_OUT.items():
        if y == year and p in recs and keep in recs:
            skip.add(p)
            problems.append((p, f"PDF {p}", "scanned twice", f"Same page as PDF page {keep}; left out of the Word file.", ""))
    for p in range(1, count):                     # the same page scanned twice in a row
        a, b = norm(text.get(p, "")), norm(text.get(p + 1, ""))
        if p in skip or p + 1 in skip or min(len(a), len(b)) < 60 or abs(len(a) - len(b)) > 0.15 * len(a):
            continue
        if difflib.SequenceMatcher(None, a, b, autojunk=False).ratio() > 0.9:
            unsure = lambda q: text[q].count("[?]") + text[q].count("[...]")
            drop, keep = (p, p + 1) if unsure(p) > unsure(p + 1) else (p + 1, p)
            skip.add(drop)
            problems.append((drop, f"PDF {drop}", "scanned twice", f"Same page as PDF page {keep}; left out of the Word file.", ""))
    for p in range(1, count + 1):
        tops[p] = split_top(text.get(p, ""))
    numbers, misread = page_numbers({p: tops[p][0] for p in recs if p not in skip})
    title, running, before, last_num = None, None, None, None
    for p in range(1, count + 1):
        if p in skip:
            continue
        num, date, lines = numbers.get(p), tops[p][1], tops[p][2]
        label = str(num) if num else f"PDF {p}"
        if p in misread:
            problems.append((p, label, "page number", f"Read as {misread[p]}; {num} fits its neighbours and was used.", ""))
        if p not in recs:
            problems.append((p, label, "page missing", "This page could not be transcribed.", ""))
            items.append(("gap", f"[PDF-i lehek\u00fclg {p} puudub]"))
            continue
        if num:
            if last_num and num != last_num + 1:
                problems.append((p, label, "page number", f"{last_num} is followed by {num}. "
                                 "Page missing in the scan, or the number misread or mistyped.", ""))
            last_num = num
        elif last_num:
            last_num += 1                 # sermon openings often have no number
        if not lines:
            continue
        above = preface(lines, running or title)
        if above:
            date = " ".join(filter(None, [date] + [bare(l) for l in lines[:above]]))
            lines = lines[above:]
        mine = titles(lines)
        caps = capital_title(lines)
        same = title and (match(mine, [(1, title)]) or match(mine, [(1, running or title)]))
        # A title in capitals opens a sermon, even if the sermon before it has the same title.
        # Repeated page headers are in small letters.
        if same and caps and not (before and alike(before, caps[1]) > 0.9):
            same = None
        before = caps[1] if caps else None
        fresh = None
        if same:
            running = dict(mine)[same[0]]
            lines = lines[same[0]:]       # repeated running title
        else:
            nxt = next((q for q in range(p + 1, count + 1) if q not in skip), None)
            following = titles(tops[nxt][2]) if nxt else []
            m = match(mine, following)
            if m:
                fresh = m[0]
            else:
                fresh = next((n for n, _ in reversed(mine) if looks_title(lines, n)), None)
        if fresh:
            title = running = dict(mine)[fresh]
            items.append(("title", title))
            lines = lines[fresh:]
        if date:
            items.append(("date", date))
        mark = ["\0", label, None, p]
        paras = paragraphs(lines, p)
        if not paras:
            continue
        prev = items[-1] if items else None
        body = prev and prev[0] == "text" and text_of(prev[1]).replace("[?]", "").rstrip()
        if body and re.search(r"[^\W\d_]-$", body):
            whole = glue(prev[1], paras[0])       # a word divided between two pages
            at = next((i for i, c in enumerate(whole) if c[3] == p and c[0].isspace()), len(whole))
            items[-1] = ("text", whole[:at] + [mark] + whole[at:])
            paras = paras[1:]
        elif body and body[-1] not in END and len(body) > 40:
            items[-1] = ("text", prev[1] + [[" ", False, False, p], mark] + paras[0])
            paras = paras[1:]
        elif paras:
            paras[0] = [mark] + paras[0]
        items += [("text", x) for x in paras]
    return items, problems


# ---------- Word ----------

def build_docx(path, year, items):
    from docx import Document
    from docx.enum.text import WD_ALIGN_PARAGRAPH
    from docx.oxml import OxmlElement
    from docx.oxml.ns import qn
    from docx.shared import Pt, Cm, RGBColor

    d = Document()
    sec = d.sections[0]
    sec.page_width, sec.page_height = Cm(21), Cm(29.7)
    sec.left_margin = sec.right_margin = Cm(2.8)
    sec.top_margin = sec.bottom_margin = Cm(2.3)

    def face(style, size, bold=None):
        style.font.name, style.font.size = "Cambria", Pt(size)
        style.font.color.rgb = RGBColor(0, 0, 0)
        if bold is not None:
            style.font.bold = bold
        f = style.element.get_or_add_rPr().get_or_add_rFonts()
        for k in list(f.attrib):
            if "Theme" in k:
                del f.attrib[k]
        for k in ("w:ascii", "w:hAnsi", "w:cs", "w:eastAsia"):
            f.set(qn(k), "Cambria")

    n = d.styles["Normal"]
    face(n, 11.5)
    n.paragraph_format.space_after = Pt(7)
    n.paragraph_format.line_spacing = 1.15
    lang = OxmlElement("w:lang")
    lang.set(qn("w:val"), "et-EE")
    n.element.get_or_add_rPr().append(lang)
    face(d.styles["Title"], 24, True)
    face(d.styles["Heading 1"], 16, True)
    h = d.styles["Heading 1"].paragraph_format
    h.space_before, h.space_after, h.keep_with_next, h.page_break_before = Pt(0), Pt(12), True, True

    clean = lambda s: re.sub(r"[\x00-\x08\x0b\x0c\x0e-\x1f]", "", s)
    d.core_properties.title = f"Osvald T\u00e4rk. Jutlused {year}"
    d.core_properties.author = ""
    d.add_paragraph(f"O. T\u00e4rk. Jutlused {year}", style="Title")
    note = d.add_paragraph()
    r = note.add_run("Masinkirjast tekstituvastusega loodud t\u00f6\u00f6versioon, korrektuur tegemata. Originaali kirjaviis ja "
                     "tr\u00fckivead on muutmata. Hallid numbrid nurksulgudes n\u00e4itavad originaali lehek\u00fclje algust. "
                     "[?] t\u00e4histab ebakindlat s\u00f5na, [...] loetamatut kohta.")
    r.italic, r.font.size = True, Pt(10)

    for kind, x in items:
        if kind == "title":
            d.add_paragraph(clean(x), style="Heading 1")
            continue
        if kind in ("date", "gap"):
            r = d.add_paragraph().add_run(clean(x))
            r.italic = True
            if kind == "gap":
                r.font.color.rgb = RGBColor(0xB0, 0, 0)
            continue
        if re.fullmatch(r"[\s\-\u2013\u2014oO0=*]+", text_of([c for c in x if c[0] != "\0"])):
            d.add_paragraph("* * *").alignment = WD_ALIGN_PARAGRAPH.CENTER
            continue
        para, buf, fmt = d.add_paragraph(), "", None

        def flush():
            if buf:
                q = para.add_run(clean(buf))
                q.underline = bool(fmt[0]) or None
                if fmt[1]:
                    sp = OxmlElement("w:spacing")
                    sp.set(qn("w:val"), "50")
                    q._r.get_or_add_rPr().append(sp)
        for c in x:
            if c[0] == "\0":
                flush(); buf = ""
                q = para.add_run(f"[{c[1]}]\u00a0")
                q.font.size, q.font.color.rgb = Pt(8), RGBColor(0x80, 0x80, 0x80)
                continue
            if (c[1], c[2]) != fmt:
                flush(); buf, fmt = "", (c[1], c[2])
            buf += c[0]
        flush()

    foot = sec.footer.paragraphs[0]
    foot.alignment = WD_ALIGN_PARAGRAPH.CENTER
    for t, v in (("begin", None), (None, "PAGE"), ("end", None)):
        q = foot.add_run()
        e = OxmlElement("w:fldChar" if t else "w:instrText")
        if t:
            e.set(qn("w:fldCharType"), t)
        else:
            e.text = v
        q._r.append(e)
    d.save(path)


# ---------- proofreading list ----------

_dictionary = None


def known(word, cache={}):
    global _dictionary
    if word not in cache:
        if _dictionary is None:
            from spylls.hunspell import Dictionary
            _dictionary = Dictionary.from_files(str(HERE / "dict" / "et"))
        cache[word] = _dictionary.lookup(word) or _dictionary.lookup(word.lower()) or \
            _dictionary.lookup(word.lower().capitalize())
    return cache[word]


def build_check(path, year, items, problems, recs):
    rows, names = list(problems), defaultdict(list)
    use_dict = (HERE / "dict" / "et.dic").is_file()
    label = {}
    for kind, x in items:
        if kind != "text":
            continue
        for c in x:
            if c[0] == "\0":
                label[c[3]] = c[1]
        x = [c for c in x if c[0] != "\0"]
        t = text_of(x)
        around = lambda i, j: (t[max(0, i - 45):i], t[i:j], t[j:j + 45])
        for m in re.finditer(r"\S*\[(?:\?|\.\.\.)\]", t):
            p = x[m.start()][3]
            rows.append((p, None, "marked unsure", around(*m.span()), ""))
        if use_dict:
            for m in re.finditer(r"[^\W\d_]{2,}", t):
                if re.match(r"\.\s?\d", t[m.end():m.end() + 3]) and len(m[0]) <= 6:
                    continue                      # Bible abbreviation such as Joh.3
                if not known(m[0]):
                    names[m[0].casefold()].append((x[m.start()][3], around(*m.span())))
    common = {}
    for w, hits in names.items():
        if len({p for p, _ in hits}) >= 4:
            common[hits[0][1][1]] = len(hits)     # mostly names such as Jeesus
        else:
            rows += [(p, None, "not in dictionary", c, "") for p, c in hits]
    rows.sort(key=lambda r: r[0])
    e = html.escape
    h = [f"""<!doctype html><html lang="en"><meta charset="utf-8"><title>Proofreading {year}</title><style>
body{{font:15px/1.45 system-ui,sans-serif;margin:24px;color:#222;background:#fff;max-width:1100px}}
table{{border-collapse:collapse}}td,th{{border:1px solid #ccc;padding:5px 9px;text-align:left}}th{{background:#f2f2f2}}
mark{{background:#ffe08a}}</style><h1>Places to check: {year}</h1>
<p>{len(recs)} pages, {len(rows)} places. Many are correct names, old forms or typing errors in the original.
A wrong word that is itself a real Estonian word will <b>not</b> be listed here.</p>
<table><tr><th>PDF page</th><th>Original page</th><th>Reason</th><th>Text</th></tr>"""]
    if not use_dict:
        h.insert(1, "<p><b>The folder \"dict\" was not found, so spelling was not checked.</b></p>")
    for p, lab, why, c, _ in rows:
        body = e(c) if isinstance(c, str) else f"...{e(c[0])}<mark>{e(c[1])}</mark>{e(c[2])}..."
        h.append(f"<tr><td>{p}</td><td>{e(lab or label.get(p, ''))}</td><td>{why}</td><td>{body}</td></tr>")
    h.append("</table><h2>Unknown to the dictionary, but on four or more pages</h2><p>" +
             ", ".join(f"{e(w)} ({n})" for w, n in sorted(common.items(), key=lambda k: -k[1])) + "</p>")
    path.write_text("\n".join(h), encoding="utf-8")
    return len(rows)


def fingerprint(path):
    return hashlib.sha256(path.read_bytes()).hexdigest()


def build(store, year, count):
    recs = {p: r for p in range(1, count + 1) if (r := store.get(year, p))}
    if not recs:
        print(f"{year}: no pages yet.")
        return
    items, problems = assemble(recs, count, year)
    word = store.out / f"Osvald_Tark_jutlused_{year}.docx"
    built = store.state.setdefault("built", {})
    try:
        if word.is_file() and built.get(str(year)) != fingerprint(word):
            copy = word.with_name(f"{word.stem}_backup_{datetime.now():%Y%m%d_%H%M%S}.docx")
            copy.write_bytes(word.read_bytes())
            print(f"{year}: the earlier Word file may contain your edits, so it was kept as {copy.name}")
        build_docx(word, year, items)
        built[str(year)] = fingerprint(word)
        store.save()
    except PermissionError:
        print(f"{word.name} is open in Word. Close it and run:  py {Path(__file__).name} {year} --build")
        return
    n = build_check(store.out / f"check_{year}.html", year, items, problems, recs)
    sermons, listed, contents, starts, table = 0, 0, False, [], []
    for kind, x in items:
        if kind == "text" and starts and starts[-1][1] is None:
            starts[-1][1] = next((c[1] for c in x if c[0] == "\0"), None)
        if kind == "title":
            contents = x.upper().startswith("SISUKORD")
            if not x.upper().startswith(("SISUKORD", "KIRJAKOHTADE")):
                sermons += 1
                starts.append([x, None])
        elif contents and kind == "text":
            t = text_of([c for c in x if c[0] != "\0"])
            if t.strip().lower().startswith("kirjakohtade"):
                contents = False
            elif m := re.match(r"\s*(\d{1,2})\s*\.", t):
                listed = max(listed, int(m[1]))
            if contents and (m := re.search(r"\D(\d{1,3})\.?\s*$", t)):
                table.append(int(m[1]))
    note = "" if sermons == listed else "   <-- DOES NOT MATCH"
    print(f"{year}: {len(recs)} of {count} pages, {sermons} sermons, {listed} in the contents table{note}, "
          f"{n} places to check -> {word}")
    if sermons == listed == len(table):
        for (name, page), want in zip(starts, table):
            if str(page).isdigit() and int(page) != want:
                print(f"      starts on page {page}, contents table says {want}: {name}")


def main():
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    ap = argparse.ArgumentParser(description="Transcribe the Osvald Tark typescripts.")
    ap.add_argument("years", nargs="*", help="for example 1966, or 1967 1968, or all")
    ap.add_argument("--check", action="store_true", help="only check files and libraries; free")
    ap.add_argument("--build", action="store_true", help="only rebuild the Word files and lists; free")
    ap.add_argument("--yes", action="store_true", help="do not ask before sending")
    ap.add_argument("--max-usd", type=float, default=65, help="refuse to send beyond this total (default 65)")
    ap.add_argument("--scans", default=SCANS, help="folder with the PDFs")
    ap.add_argument("--out", default=str(HERE / "ocr_full"), help="results folder")
    ap.add_argument("--poll", type=int, default=60, help=argparse.SUPPRESS)
    a = ap.parse_args()
    try:
        import anthropic, docx, pymupdf, spylls  # noqa: F401
    except ImportError as ex:
        sys.exit(f"Missing library: {ex.name}\nRun:  py -m pip install anthropic pymupdf python-docx spylls")
    if a.years and a.years[0].lower() == "all" or (a.check and not a.years):
        years = YEARS
    else:
        try:
            years = sorted({int(y) for y in a.years})
        except ValueError:
            sys.exit("Give years such as 1966, or the word all.")
        if not years or set(years) - set(YEARS):
            sys.exit(f"Give one or more years from {YEARS[0]} to {YEARS[-1]}, or the word all.")
    pages = {}
    for y in years:
        f = Path(a.scans) / FILE.format(year=y)
        if not f.is_file():
            sys.exit(f"Not found: {f}")
        with pymupdf.open(f) as doc:
            pages[y] = len(doc)
    store = Store(a.out)
    if a.check:
        print(f"{len(pages)} volumes, {sum(pages.values())} pages.")
        print("Spelling dictionary:", "found" if (HERE / "dict" / "et.dic").is_file() else "NOT FOUND (folder dict)")
        print("Key file:", "found" if any((HERE / n).is_file() for n in ("api_key.txt", "api_key.txt.txt"))
              else "not found; you will be asked for the key")
        print("Pages reusable from the test:", len(list((HERE / "ocr_test" / MODEL).glob("*_*.json"))))
        return
    n = store.import_test(pages)
    if n:
        print(f"Reused {n} pages from the test.")
    if not a.build:
        process(store, a.scans, pages, years, a)
    for y in years:
        build(store, y, pages[y])


if __name__ == "__main__":
    main()

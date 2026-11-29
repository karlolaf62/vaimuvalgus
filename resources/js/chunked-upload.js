// Suurte PDF-failide üleslaadimine tükkidena (serveri pool: App\Http\Controllers\Admin\UploadController).
//
// Vorm, millel on atribuut data-chunked-upload:
//   data-upload-url   – tükkide vastuvõtu aadress
//   data-chunk-size   – tüki suurus baitides (server arvestab oma PHP piirangutega)
//   data-max-size     – suurim lubatud faili suurus baitides
// Vormis: <input type="file" data-chunked>, <input type="hidden" name="upload_id">,
//         [data-upload-progress] (edenemisriba) ja [data-upload-error] (veateade).
//
// Fail laaditakse üles enne vormi saatmist; seejärel saadetakse vorm ilma failita, ainult upload_id-ga.

const MAX_RETRIES = 4;

// UUID v4 (crypto.randomUUID töötab ainult HTTPS-iga, getRandomValues ka HTTP-ga)
function uuid() {
    const bytes = crypto.getRandomValues(new Uint8Array(16));
    bytes[6] = (bytes[6] & 0x0f) | 0x40;
    bytes[8] = (bytes[8] & 0x3f) | 0x80;
    const hex = Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');

    return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
}

const megabytes = (bytes) => (bytes / 1024 / 1024).toLocaleString('et-EE', { maximumFractionDigits: 1 });

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

// Ühe tüki saatmine; ajutised vead (võrk, serveri ülekoormus) proovitakse uuesti
async function sendChunk(url, data) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    for (let attempt = 0; ; attempt++) {
        let response;

        try {
            response = await fetch(url, {
                method: 'POST',
                body: data,
                headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' },
                credentials: 'same-origin',
            });
        } catch {
            response = null; // võrguühendus katkes
        }

        if (response?.ok) {
            return response.json();
        }

        // Valideerimisviga (nt fail ei ole PDF, liiga suur) — uuesti proovimine ei aita
        if (response?.status === 422 || response?.status === 413) {
            const body = await response.json().catch(() => ({}));
            const errors = Object.values(body.errors ?? {}).flat();
            throw new Error(errors[0] ?? body.message ?? 'Üleslaadimine ebaõnnestus.');
        }

        if (response?.status === 419) {
            throw new Error('Seanss on aegunud. Värskenda lehte ja proovi uuesti.');
        }

        if (attempt >= MAX_RETRIES) {
            throw new Error('Üleslaadimine katkes. Kontrolli internetiühendust ja proovi uuesti.');
        }

        await sleep(1000 * 2 ** attempt);
    }
}

async function uploadFile(form, file, onProgress) {
    const url = form.dataset.uploadUrl;
    const chunkSize = Number(form.dataset.chunkSize);
    const uploadId = uuid();

    for (let offset = 0; offset < file.size; offset += chunkSize) {
        const end = Math.min(offset + chunkSize, file.size);
        const data = new FormData();

        data.append('upload_id', uploadId);
        data.append('offset', offset);
        data.append('size', file.size);
        data.append('name', file.name);
        data.append('last', end >= file.size ? '1' : '0');
        data.append('chunk', file.slice(offset, end), 'chunk');

        await sendChunk(url, data);
        onProgress(end, file.size);
    }

    return uploadId;
}

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!form.matches?.('form[data-chunked-upload]') || form.dataset.uploadState === 'done') {
        return;
    }

    const type = form.querySelector('input[name="type"]:checked')?.value;
    const input = form.querySelector('input[type="file"][data-chunked]');
    const file = input?.files?.[0];

    // Ainult PDF-viite puhul, kui fail on valitud
    if (type !== 'file' || !file) {
        return;
    }

    event.preventDefault();

    if (form.dataset.uploadState === 'busy') {
        return;
    }

    const progress = form.querySelector('[data-upload-progress]');
    const bar = progress?.querySelector('.progress-bar');
    const errorBox = form.querySelector('[data-upload-error]');
    const submit = form.querySelector('[type="submit"]');

    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.hidden = false;
    };

    errorBox.hidden = true;

    if (!/\.pdf$/i.test(file.name)) {
        showError('Lubatud on ainult PDF-failid.');

        return;
    }

    if (file.size > Number(form.dataset.maxSize)) {
        showError(`Fail on liiga suur (${megabytes(file.size)} MB, lubatud kuni ${megabytes(Number(form.dataset.maxSize))} MB).`);

        return;
    }

    form.dataset.uploadState = 'busy';
    submit.disabled = true;
    input.disabled = true;
    progress.hidden = false;

    // Lehelt lahkumisel hoiatus, et pooleli üleslaadimine ei katkeks kogemata
    const warnOnLeave = (leaveEvent) => leaveEvent.preventDefault();
    window.addEventListener('beforeunload', warnOnLeave);

    try {
        const uploadId = await uploadFile(form, file, (done, total) => {
            const percent = Math.round((done / total) * 100);
            bar.style.width = `${percent}%`;
            bar.textContent = `${percent}% (${megabytes(done)} / ${megabytes(total)} MB)`;
            progress.setAttribute('aria-valuenow', percent);
        });

        // Fail on serveris; vorm saadetakse ilma failita (sisend on keelatud), ainult upload_id-ga
        form.querySelector('input[name="upload_id"]').value = uploadId;
        form.dataset.uploadState = 'done';
        window.removeEventListener('beforeunload', warnOnLeave);
        form.submit();
    } catch (error) {
        window.removeEventListener('beforeunload', warnOnLeave);
        form.dataset.uploadState = '';
        submit.disabled = false;
        input.disabled = false;
        progress.hidden = true;
        showError(error.message);
    }
});

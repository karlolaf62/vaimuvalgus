// Küpsiste nõusolek: Google Tag Manager (Google Analytics) laaditakse alles siis, kui külastaja on nõustunud.
// Dialoog: resources/views/partials/cookie-consent.blade.php (ainult avalikul poolel)

const STORAGE_KEY = 'vv.cookieConsent';
// Valikut küsitakse uuesti 6 kuu pärast
const VALID_MS = 182 * 24 * 60 * 60 * 1000;

const dialog = document.getElementById('cookie-consent');

// Valik kehtib ka siis, kui localStorage pole lubatud (siis ainult selle lehe avamise ajal)
const readConsent = () => {
    try {
        const saved = JSON.parse(window.localStorage.getItem(STORAGE_KEY));

        return saved && Date.now() - saved.time < VALID_MS ? saved.statistics === true : null;
    } catch {
        return null;
    }
};

const saveConsent = (statistics) => {
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify({ statistics, time: Date.now() }));
    } catch {
        // Privaatne režiim vms
    }
};

let tagLoaded = false;

const loadGoogleTag = () => {
    if (tagLoaded) {
        return;
    }

    tagLoaded = true;
    window.dataLayer = window.dataLayer || [];

    // gtag() peab lisama just "arguments" objekti, mitte massiivi
    function gtag() {
        window.dataLayer.push(arguments);
    }

    // Nõusolek on ainult statistikale; reklaamiga seotud andmed jäävad keelatuks
    gtag('consent', 'default', {
        analytics_storage: 'granted',
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
    });
    gtag('js', new Date());

    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(dialog.dataset.googleTag);
    document.head.append(script);
};

// Google Analyticsi küpsised (_ga, _ga_XXXX) on seatud põhidomeenile, seepärast proovitakse kõiki domeeni tasemeid
const deleteAnalyticsCookies = () => {
    const parts = window.location.hostname.split('.');
    const domains = ['', ...parts.map((_, index) => '; domain=.' + parts.slice(index).join('.'))];

    document.cookie.split('; ')
        .map((cookie) => cookie.split('=')[0])
        .filter((name) => /^_ga(_|$)/.test(name))
        .forEach((name) => domains.forEach((domain) => {
            document.cookie = `${name}=; path=/; max-age=0${domain}`;
        }));
};

if (dialog) {
    const status = dialog.querySelector('[data-consent-status]');

    const showDialog = () => {
        const consent = readConsent();

        status.hidden = consent === null;
        status.textContent = `Sinu praegune valik: ${consent ? 'nõustusid' : 'keeldusid'}.`;
        dialog.hidden = false;
    };

    dialog.addEventListener('click', (event) => {
        const choice = event.target.closest('[data-consent]')?.dataset.consent;

        if (!choice) {
            return;
        }

        const granted = choice === 'granted';

        saveConsent(granted);
        dialog.hidden = true;

        if (granted) {
            loadGoogleTag();

            return;
        }

        deleteAnalyticsCookies();

        // Juba käivitatud skripti saab peatada ainult lehe uuesti laadimisega
        if (tagLoaded) {
            window.location.reload();
        }
    });

    // Laululehe kiirklahvid (tühik = kerimine) ei tohi segada dialoogi nuppe
    dialog.addEventListener('keydown', (event) => event.stopPropagation());

    // "Küpsiste seaded" (jalus, privaatsuse leht): valikut saab igal ajal muuta
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-cookie-settings]')) {
            showDialog();
            dialog.focus();
        }
    });

    const consent = readConsent();

    if (consent === null) {
        showDialog();
    } else if (consent) {
        loadGoogleTag();
    }
}

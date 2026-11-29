// Saidi oma JavaScript (Bootstrap laaditakse eraldi failist public/vendor/bootstrap)
// Stiilid imporditakse siit, et Vite koostaks faili public/build/style/app.css
import '../sass/app.scss';

// Suurte PDF-failide üleslaadimine tükkidena (viidete vorm halduses)
import './chunked-upload.js';

// Kinnituse küsimine vormidel, millel on atribuut data-confirm (nt kustutamine)
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Otsinguväli atribuudiga data-clear-search: kui väli tühjendatakse (✕ või teksti kustutamine),
// laaditakse leht kohe ilma otsinguta (teised filtrid jäävad alles)
const clearSearch = (event) => {
    const input = event.target;

    if (!input.matches?.('input[data-clear-search]') || input.value.trim() !== '') {
        return;
    }

    const url = new URL(window.location.href);

    // Ainult siis, kui leht on praegu otsingu tulemus
    if (!url.searchParams.get(input.name)) {
        return;
    }

    url.searchParams.delete(input.name);
    url.searchParams.delete('page');
    window.location.assign(url);
};

// 'search' = ✕ nupp otsinguväljal, 'input' = teksti kustutamine klaviatuuriga
document.addEventListener('search', clearSearch, true);
document.addEventListener('input', clearSearch);

// Viite lisamise vorm: näita valitud liigile vastavat välja (URL või PDF-fail)
document.addEventListener('change', (event) => {
    if (!event.target.matches('[data-link-type]')) {
        return;
    }

    const form = event.target.closest('form');

    form.querySelectorAll('[data-link-field]').forEach((field) => {
        field.hidden = field.dataset.linkField !== event.target.value;
    });
});

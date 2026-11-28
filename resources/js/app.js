// Saidi oma JavaScript (Bootstrap laaditakse eraldi failist public/vendor/bootstrap)
// Stiilid imporditakse siit, et Vite koostaks faili public/build/style/app.css
import '../sass/app.scss';

// Kinnituse küsimine vormidel, millel on atribuut data-confirm (nt kustutamine)
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

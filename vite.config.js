import { resolve } from 'node:path';
import { defineConfig } from 'vite';

// Vite kompileerib ainult meie oma koodi kindlate failinimedega kausta public/build:
//   public/build/js/app.js
//   public/build/style/app.css
// Kolmandate osapoolte failid (Bootstrap jne) kopeerib scripts/copy-vendor.mjs kausta public/vendor.
// Lehel laaditakse failid tavaliste <link>/<script> märgenditega (App\Support\Asset::url).

export default defineConfig(({ mode }) => ({
    // Laraveli public kaust ei ole Vite'i "public" kaust (muidu kopeeritaks see build kausta)
    publicDir: false,

    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        manifest: false,
        // Arenduses (yarn dev) lähtekoodi kaardid silumiseks
        sourcemap: mode === 'development',

        rolldownOptions: {
            // Sisendid: igast sisendist tekib js/<nimi>.js (+ style/<nimi>.css, kui see impordib stiile)
            input: {
                app: resolve(import.meta.dirname, 'resources/js/app.js'),
                // TinyMCE käivitamine (ainult vormidel, kus on rich-text redaktor)
                editor: resolve(import.meta.dirname, 'resources/js/editor.js'),
                // Avaliku laululehe tööriistad (akordid, transponeerimine, kerimine, täisekraan)
                song: resolve(import.meta.dirname, 'resources/js/song.js'),
            },
            output: {
                entryFileNames: 'js/[name].js',
                chunkFileNames: 'js/[name].js',
                assetFileNames: (assetInfo) => {
                    const name = assetInfo.names?.[0] ?? '';

                    if (name.endsWith('.css')) {
                        return 'style/[name][extname]';
                    }

                    // Fondid, pildid jm, mida stiilid viitavad
                    return 'assets/[name][extname]';
                },
            },
        },
    },
}));

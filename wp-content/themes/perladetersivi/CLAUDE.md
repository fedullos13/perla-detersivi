# CLAUDE.md — Perla Detersivi (tema WordPress + WooCommerce)

Tema WordPress classico su misura per **Perla Detersivi**, con e-shop WooCommerce integrato nello stile del sito.

Questo file descrive **lo stato attuale** del progetto. La storia delle scelte (versioni scartate, bug risolti, sezioni rimosse) va in `docs/storico-decisioni.md`: non viene caricato in automatico, si consulta solo se serve capire il perché di qualcosa. Le decisioni nuove vanno scritte qui **in forma di stato, non di cronaca**.

Segnaposto ancora da compilare: `{stage}`, `{produzione}` (URL non ancora noti).

## ⚠️ Fonti — chi vince

1. **Mockup HTML di Francesco** (`~/Local Sites/perla-detersivi/`, anteprima su GitHub Pages `fedullos13.github.io/perla-detersivi/`): layout, testi, classi e componenti delle pagine. È il design del progetto: si porta fedele, pagina per pagina.
2. **Testi del cliente** (Giada, Ilaria): vincono sui testi del mockup, dove indicato. I segnaposto `[…]` del mockup restano segnaposto finché il cliente non li fornisce.
3. **Movimento**: tempi, curve e comportamento delle animazioni da `assets/js/main.js` e `assets/js/scent.js` del mockup, **riscritti** nell'architettura di questo tema (Barba, `init*(scope)` con cleanup, Lenis). Dai siti di riferimento si prende solo il comportamento, mai font e stili.
4. **Boilerplate** (WP / Barba / ACF / WooCommerce): vale solo dove le fonti sopra non dicono nulla.

---

## Materiale di riferimento

Resta fuori dal tema, **non** va copiato nel repo:

| Path | Contenuto |
|---|---|
| `~/Local Sites/perla-detersivi/*.html` | Mockup: `index.html` (home), `tutti-i-prodotti.html` (shop), `lavatrice.html` e le altre 6 categorie (archivio di categoria), `prodotto.html` (pagina prodotto) |
| `~/Local Sites/perla-detersivi/src/css/main.css` | Token e componenti CSS del mockup (da portare in `tailwind/`) |
| `~/Local Sites/perla-detersivi/README.md` | Note di porting e cronologia del mockup (la parte storica è riassunta in `docs/storico-decisioni.md`) |
| `~/Local Sites/perla-detersivi/assets/img/`, `src-img/` | Pack, mascotte, loghi, favicon in WebP/PNG; si copia in `theme/assets/media/` **solo** ciò che il tema usa |
| Drive Perla, cartella MOCKUP QCORE | Sorgenti delle foto dei pack (link da chiedere ad Alessandro) |
| Stage `{stage}` | Sito online per il cliente; le pagine esistenti si leggono da `/wp-json/wp/v2/pages` |
| Sito attuale `{produzione}` | Contenuti e indirizzi da mantenere (redirect) |

---

## Stack & Infrastruttura

**Sito**: Local, `http://perladetersivi.local` (PHP 8.2), root WP `~/Local Sites/perladetersivi/app/public/`. Tema in `wp-content/themes/perladetersivi/`, generato con _tw (underscoretw.com).

**Git**: repo nella root WP (`app/public/`), branch `wordpress` del repo `fedullos13/perla-detersivi` (pubblico: `wp-config.php` e gli upload restano fuori, vedi `.gitignore`). Il branch `main` dello stesso repo è il mockup HTML con l'anteprima GitHub Pages: non va toccato da qui.

**CMS**: WordPress, tema classico, block editor disattivato (`use_block_editor_for_post` → false); stili Gutenberg/`global-styles` rimossi dal front end in `functions.php`.

**CSS**: Tailwind CSS v4 via PostCSS. Entry `tailwind.css` → `theme/style.css` (non editare). Nessun `tailwind.config.js`.

**JS**: esbuild, `javascript/script.js` → `theme/js/script.min.js` (non editare).

**Build**: `npm run watch` lo lancia **sempre e solo l'utente**. Deploy: `npm run bundle` (production + zip della sola cartella `theme/`: `docs/`, `scripts/` e questo file non vanno online).

### Dipendenze

| Pacchetto | Uso |
|---|---|
| `gsap` | Animazioni, `ScrollTrigger`, `SplitText` |
| `@barba/core`, `@barba/prefetch` | Transizioni di pagina + prefetch |
| `lenis` | Smooth scroll (desktop e mobile), `anchors: true` |
| `swiper` | Slider / caroselli / gallerie |

Dev: `tailwindcss` + `@tailwindcss/postcss`, `@_tw/typography`, `postcss-cli`, `postcss-import-ext-glob`, `postcss-advanced-variables`, `postcss-nesting`, `cssnano`, `esbuild`, `eslint` (+ `eslint-plugin-php-templates`, `eslint-plugin-tailwindcss`), `prettier` (+ `prettier-plugin-tailwindcss`, `@wordpress/prettier-config`), `npm-run-all`, `cross-env`, `adm-zip`. PHP: `composer` + `phpcs.xml.dist` (WordPress Coding Standards).

### Plugin WordPress

| Plugin | Uso |
|---|---|
| ACF (Free) | Tutti i contenuti editabili (vedi Sistema ACF) |
| WooCommerce | E-shop |
| WooPayments / PayPal | Pagamenti (collegati con l'account del cliente) |
| Customer Reviews for WooCommerce | Invito a recensire dopo l'ordine completato |
| Fatture PDF (es. WebToffee) | Fatture degli ordini |
| WPML + String Translation + ACFML + WooCommerce Multilingual | Multilingua: **previsto**, lingua principale italiano (lingue aggiuntive da confermare) |
| Rank Math | SEO (title/description) |
| Complianz | Cookie banner e cookie policy |
| Redirection | Redirect dal sito precedente |
| Abbonamenti (WooCommerce Subscriptions o All Products for Subscriptions) | "Ricevilo a casa" e kit in abbonamento: **plugin da decidere con il cliente** (a pagamento). Finché non c'è, l'opzione abbonamento resta nel markup ma non è acquistabile |

**WPML**: se non installabile in locale, tutto va scritto WPML-ready: text domain `perladetersivi`, costanti `WPML_*` usate solo dentro `defined()` (in PHP 8 altrimenti errore fatale).

### Struttura cartelle

```
perladetersivi/                     ← root (package.json, tailwind.css, CLAUDE.md, AGENTS.md, docs/, scripts/)
  theme/                         ← cartella che WordPress vede come tema
    style.css, js/script.min.js  ← compilati (NON editare)
    theme.json                   ← palette per l'admin
    fonts/                       ← webfont (estensioni verificate via magic bytes)
    assets/media/                ← media usati dal tema (solo quelli usati)
    assets/schede/               ← PDF delle schede ingredienti
    languages/                   ← perladetersivi.pot, en_GB.po/.mo …
    functions.php, header.php, footer.php, 404.php
    page-home.php                ← home: container Barba + sezioni
    page-{slug}.php              ← pagine interne (template scelto per slug)
    single-{cpt}.php             ← singoli dei custom post type
    page-carrello.php, page-pagamento.php, page-mio-account.php ← pagine WooCommerce
    woocommerce/                 ← override dei template WooCommerce
      archive-product.php        ← negozio + categorie
      content-product.php        ← scheda prodotto nelle griglie
      single-product.php         ← pagina prodotto (correlati compresi)
    inc/
      acf-helpers.php            ← perladetersivi_field(), perladetersivi_the_field(), perladetersivi_setting()
      acf-fields.php             ← field group registrati via codice
      contenuti.php              ← pagine descritte da array (testi di partenza + campi ACF)
      post-types.php             ← CPT
      template-functions.php     ← helper (url, media, lingue, booking…)
      template-tags.php
      forms.php                  ← moduli di richiesta (tipi, campi, gestore, email)
      richieste.php              ← registro delle richieste in admin + export CSV
      woocommerce.php            ← integrazione WooCommerce
      spedizioni.php             ← spedizione a peso, supplementi, ordine minimo, kit
      scuola.php                 ← articoli della Scuola del Pulito (CPT, tassonomie, campi, helper)
    template-parts/
      layout/                    ← header-content, fullmenu, footer-content
      components/                ← icon-sprite, preloader, cart-panel, cart-body, prodotto-card, kit-card, articolo-card, fatine, newsletter, pagina-testata, page-hero, page-intro, page-closing, page-testo, galleria, lightbox, richiesta-form, negozio-pagina
      sections/home/             ← una sezione = un file
      sections/{pagina}/         ← sezioni delle pagine interne
      negozio/                   ← parti del negozio (catalogo-testi: SEO + FAQ)
      testi/                     ← testi legali di partenza ({nome}.php, {nome}-en.php)
      email/                     ← template email HTML (cornice, richiesta)
      content/                   ← template generici di _tw
  javascript/
    script.js                    ← entry + init Barba + hook globali
    utils/                       ← persistenti (scroll, history-scroll, menu, footer…) · scoped con cleanup (animations, slider, lightbox…)
    transitions/page.js          ← capturePage() / endPageTransition() + transizione Barba `page`
    views/                       ← una per pagina/namespace, create con createView( namespace, [ init* ] ) (create-view.js)
  tailwind/
    tailwind-theme.css           ← @theme: SOLO colori e font-family
    tailwind-typography.css, tailwind-editor.css
    custom/                      ← file-header.css, fonts.css, base.css, utilities.css
      components/                ← components.css, menu.css, cart.css, preloader.css (+ bolle), home.css, woocommerce.css, wp-content.css
  scripts/                       ← script PHP una tantum da lanciare sullo stage (vedi Script di migrazione)
  docs/                          ← storico-decisioni.md, go-live.md, traduzioni-en.md, redirect/
  node_scripts/zip.js
```

### Font

| Famiglia | Classe | Uso |
|---|---|---|
| Poppins | `font-sans` | Corpo, nav, eyebrow, bottoni |
| Poppins | `font-headline` (alias `font-display`, la classe del mockup) | Titoli (`h1`–`h4`, `.h-catalogo`: semibold 600, non corsivo) |

Poppins (font di comunicazione Perla) ospitato nel tema in `theme/fonts/` (woff2 da Google Fonts, sottoinsiemi latin e latin-ext, `@font-face` in `tailwind/custom/fonts.css`): 400, 500, 600, 700, 800 e 400 corsivo; 400 e 600 latin precaricati in `wp_head`. Niente Google Fonts dal CDN.

Se i file hanno estensioni dubbie controllare i magic bytes (`wOF2`, `wOFF`, `OTTO`), mai il nome.

### Colori

Definiti in `tailwind/tailwind-theme.css` (`@theme`), stessa palette in `theme/theme.json` per l'admin. Nomi dei token identici al mockup, così le classi dell'HTML si portano senza modifiche.

| Token | Valore | Uso |
|---|---|---|
| `navy-950` / `900` / `800` / `700` / `100` | `#0D1640` / `#14215A` / `#1B2C6B` / `#253B86` / `#E3E8F7` | Blu del logo: testi, bottoni scuri, footer |
| `royal-500` / `700` / `900` | `#2F5DB0` / `#244C93` / `#1B3A72` | Blu dei cataloghi (`.bg-catalogo`, card "Tutti i prodotti") |
| `perla-red` / `perla-red-dark` | `#EB5C9C` / `#E52A7E` | Accento magenta (CTA, pillole, hover). Il nome resta "red" per non cambiare le classi |
| `pearl` / `pearl-200` | `#F4F6FC` / `#E8ECF7` | Fondo bianco perla |
| `ink` / `ink-soft` | `#121A3D` / `#4A5378` | Testo / testo secondario |
| `amm`, `lav`, `det`, `casa`, `cand`, `piatti` (+ `-tint`) | vedi `tailwind-theme.css` | Colori di categoria dai pack (etichette `.prod-badge`) |
| `star`, `forest` | `#F6D58A`, `#1F6B3C` | Incanto Stellato |

Fuori da `@theme` (regola: solo colori e font-family): `--ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1)` e `--radius-blob: 2.5rem` come variabili in `:root` (`base.css`), usate con valori arbitrari (`ease-(--ease-out-expo)`, `rounded-(--radius-blob)`).

Colori delle etichette dei prodotti: `--c` / `--t` dalla categoria (campi `cat_colore` / `cat_tinta`, default del mockup per slug).

### Tipografia

Classi standard di Tailwind (`text-2xl md:text-3xl …` e valori arbitrari), niente tipografia fluid con `clamp()` se non richiesto dal layout.

---

## Regole e convenzioni

### PHP / WordPress
- `echo wp_kses_post( __( '...', 'perladetersivi' ) )` per testi con HTML; `esc_html_e()` per plain text; `esc_attr_e()` per attributi; `esc_url()` per gli href.
- Una sezione = un file in `template-parts/sections/{pagina}/`, richiamata con `get_template_part()` dentro il container Barba.
- Page template per slug (`page-home.php`, non `front-page.php`). La pagina "Home" (slug `home`) è la homepage statica.
- Closing tag dinamici: `echo '</' . $tag . '>';`.
- Media: `esc_url( perladetersivi_media_url( 'file.ext' ) )` o `perladetersivi_img()` (vedi ACF).
- Admin bar disattivata sul front end (sposta header fixed e pin).
- Link fuori dal container Barba (header, menu, footer) sempre assoluti via `perladetersivi_url( $href )`: `#ancora` → `home_url( '/#ancora' )`, `/percorso/` → `home_url( '/percorso/' )` (lingua corrente con WPML), URL completi invariati.
- Con WPML: mai `$post->post_name` o `is_page( 'slug' )` per scegliere contenuti; usare `perladetersivi_slug_originale()` / `perladetersivi_is_pagina( $slug )` (slug della lingua principale).

### CSS / Tailwind
- Utility + `@apply` in `components/`; CSS raw solo per ciò che non si esprime con `@apply` (keyframes, `::view-transition-*`, `:has()`, `clip-path`).
- `@theme` in `tailwind-theme.css` contiene **solo colori e font-family**; deve restare importato subito dopo `tailwindcss/theme` (se viene dopo altre regole, Tailwind v4 lo ignora in silenzio e spariscono le utility custom).
- ⚠️ **Precedenza**: tutto è fuori layer e conta l'ordine. `components/` viene **prima** delle utility, il CSS di Swiper (`swiper/css` + moduli, in fondo a `tailwind.css`) **dopo**. Uno stile di `components/` che deve battere una utility va reso più specifico.
- Un file nuovo in `components/` non viene visto dal watcher già avviato: riavviare `npm run watch` (o toccare `tailwind.css`).
- `.pin-spacer { max-width: 100%; }` in `base.css` (con zoom la larghezza intera scritta da GSAP crea una barra orizzontale).
- **Linter/Prettier**: può riordinare o rimuovere classi arbitrarie: verificare dopo ogni edit.

### JavaScript
- Una view per pagina (`views/`), una transizione per tipo (`transitions/`), utils condivise (`utils/`).
- Animazioni in `utils/*.js` come funzioni `init*(scope)` che ritornano una cleanup; dentro `gsap.context()` + `gsap.utils.toArray(selector, scope)`. La view le chiama in `afterEnter({ next })` con `next.container` (mai `document.querySelector()`) e in `beforeLeave` esegue le cleanup in ordine inverso.
- Elementi fuori dal container (header, menu, footer, pannelli globali): init UNA SOLA VOLTA al `DOMContentLoaded`, mai in `barba.hooks.after`.
- **NON usare** ScrollSmoother. **Mai `position: sticky`** per sezioni pinnate su pagine lunghe: `data-pin` / `data-pin-outer` con GSAP pin.

---

## ⚠️ Trappole note

- **`mix-blend-mode`**: nessun antenato fino allo sfondo può avere `transform`, `clip-path`, `filter`, `opacity < 1` o `isolation: isolate`, né uno z-index che crei uno stacking context.
- **`position: sticky`** su pagine molto lunghe smette di rilasciarsi (bug Chromium): usare `ScrollTrigger` con `pin: true`. Per pinnare per tutta l'altezza del genitore usare `el.parentElement`, non `closest()`.
- **Dopo il pin il DOM cambia**: GSAP avvolge la sezione in un `.pin-spacer`; i pin si inizializzano per primi nelle view.
- **Barra degli indirizzi su mobile**: ScrollTrigger non ricalcola quando si nasconde. Elementi pinnati alti `h-lvh`; fine del pin calcolata (altezza sezione − altezza elemento pinnato), mai `bottom bottom` né `window.innerHeight`; `anticipatePin: 1` solo su touch.
- **Ultima sezione del container**: niente margine sotto (`mb-*`): lo spazio prima del footer si fa con `pb-*`.
- **QA animazioni**: scroll reale (rotellina / `computer scroll`), mai `window.scrollTo`/`scrollIntoView` (Lenis non aggiorna ScrollTrigger).
- **Swiper**: le regole base di `.swiper`/`.swiper-slide` battono le utility → prefisso `!`. Il `!` sulla larghezza delle slide va **solo** con `slidesPerView: 'auto'`.
- **Flex `min-width: auto`**: un figlio flex con contenuto largo (testo, Swiper) non si restringe → `min-w-0`.
- **Video**: ogni pannello con `<video>` ha uno sfondo opaco dietro (senza frame decodificato è trasparente). Nel Chrome automatizzato i video possono restare a `readyState: 0`.
- **Transform di GSAP e utility Tailwind**: le utility `translate`/`scale` si sommano al transform di GSAP; gli stati iniziali li mette GSAP.
- **Clip-path a tutto schermo**: stato pieno `inset(-1%)`, non `inset(0%)`.
- **Micro-scatti con Lenis**: `perladetersivi_img()` mette di default `loading="lazy"` + `decoding="async"` + width/height dal file (foto del primo schermo `eager`, hero `fetchpriority="high"`); foto sotto ~700 KB (max 1920px, webp q76-82); niente `backdrop-blur` su barre fisse sopra le foto.
- **Altezza viewport nei test**: leggere `window.innerHeight`, non la dimensione della finestra.

---

## Barba.js

- `header.php` apre `<div id="page" data-barba="wrapper">` con header e menu; `footer.php` chiude il wrapper. Ogni template ha `data-barba="container" data-barba-namespace="…"`. I template generici di _tw (`page.php`, `single.php`, `archive.php`, `index.php`, `search.php`, `404.php`) hanno il container con namespace `default`.
- **Footer fuori dal container** (globale).

### Hook globali (`script.js`)
```js
// DOMContentLoaded — init una tantum
const lenis = initSmoothScroll(); initMenu(lenis); initFooter(); /* … altri globali */
// beforeLeave — aspetta la chiusura del menu, aspetta l'HTML della pagina nuova (barba.cache), poi la "foto" della pagina per la transizione
// afterLeave — dopo le cleanup delle view
ScrollTrigger.getAll().filter(st => !PERSISTENT_TRIGGERS.includes(st.vars.id)).forEach(st => st.kill());
getLenis()?.scrollTo(0, { immediate: true, force: true });
// beforeEnter — sincronizza le classi del <body> (e lo switch lingua)
// after — ScrollTrigger.refresh(), scroll all'ancora (data.trigger.hash: Barba toglie il # dall'URL), fine transizione
// + window 'load' → ScrollTrigger.refresh()
```

`barba.init`: `preventRunning: true`, `timeout: 15000` (il default 2s su mobile fa ricaricare tutto), prefetch attivo, `prevent` per `/wp-admin`, `/wp-login`, link alla stessa pagina con ancora (li scrolla Lenis), **tutte le pagine WooCommerce** (negozio, categorie, prodotti, carrello, pagamento, account, `?add-to-cart`: si caricano per intero, nomi italiani e inglesi) e i link dello switch lingua. Un link alla pagina corrente senza ancora va intercettato e trasformato in scroll in cima.

**Indietro/avanti**: posizione di scroll salvata in `sessionStorage` per voce della cronologia (indice dello `history.state` di Barba + indirizzo); con `popstate` si torna lì dopo `ScrollTrigger.refresh()`.

**Transizione `page`** (`transitions/page.js`): View Transitions API sulle "foto" delle due pagine (niente transform sul DOM: romperebbe i pin). La foto della pagina in uscita si scatta **prima** delle cleanup delle view. Prima di chiudere la transizione aspettare la decodifica dell'hero della pagina nuova (max ~800ms). Chrome annulla la transizione se la callback supera ~4s. Fallback senza View Transitions o con "riduci movimento": dissolvenza del container.

### Namespace
| Pagina | File | Namespace | View |
|---|---|---|---|
| Homepage | `page-home.php` | `home` | `home.js` |
| Pagine informative (da definire) | `page-{slug}.php` | `{slug}` | `{slug}.js` |
| Pagine di testo (privacy, cookie, condizioni, recesso, accessibilità, spedizioni), Schede ingredienti, Contatti, Domande frequenti | `page-testo.php`, `page-schede-ingredienti.php`, `page-contatti.php`, `page-domande-frequenti.php` | `testo` | `testo.js` (`initScent`, `initForms`: niente animazioni allo scroll) |
| La nostra storia | `page-la-nostra-storia.php` | `storia` | `storia.js` |
| Scuola del Pulito e articoli | `page-scuola-del-pulito.php`, `single-perla_articolo.php` | `scuola` | `scuola.js` (filtri, pin, `initForms`) |
| Negozio (WooCommerce) | `woocommerce/*.php`, `page-carrello.php`, `page-pagamento.php`, `page-mio-account.php` | `negozio` | `negozio.js` (fuori da Barba) |
| Generici / 404 | `page.php`, `404.php`… | `default` | nessuna |

### Lenis + ScrollTrigger (`utils/scroll.js`)
- `autoRaf: false`, `anchors: true`, `duration: 1.1`, easing easeOutCubic, `smoothWheel: true`; `gsap.ticker.add((time) => lenis.raf(time * 1000))`, `gsap.ticker.lagSmoothing(0)`, `lenis.on('scroll', ScrollTrigger.update)`. `ScrollTrigger` registrato qui.
- `lenis.stop()` / `lenis.start()` per bloccare lo scroll (menu, lightbox, pannelli); `data-lenis-prevent` sui contenitori con scroll interno.
- iOS dal multitasking: `ScrollTrigger.clearScrollMemory('manual')`, `pageshow` con `persisted` → `location.reload()`, `visibilitychange` → `lenis.resize()` + `ScrollTrigger.refresh()`.

---

## Sistema ACF

ACF **Free** (no Repeater, no Galleria, no Options page). Tutti i testi, link, immagini e video modificabili da admin. **A prova di assenza plugin**: senza ACF o con un campo vuoto ogni campo ritorna il suo fallback.

### Helper (`inc/acf-helpers.php`) — nei template mai `get_field()` diretto
| Helper | Uso |
|---|---|
| `perladetersivi_field($name, $fallback, $post_id)` | Valore RAW o fallback (href, src, `data-*`) |
| `perladetersivi_the_field($name, $fallback, $allow_html, $post_id)` | Stampa: `esc_html` di default, `wp_kses_post` con `$allow_html = true` |
| `perladetersivi_setting($name, $fallback)` | Legge dalla pagina `impostazioni-globali` (al posto della Options page; traduzione WPML corrente). RAW: va escapato |
| `perladetersivi_globale($name)` | Impostazione globale con il default preso da `perladetersivi_globali()` (`acf-fields.php`): un solo array per default ACF e fallback dei template |

La pagina `impostazioni-globali` dal front end fa 301 verso la home.

**Immagini**: `perladetersivi_img( array( 'src', 'field', 'setting', 'url', 'alt', 'class', 'attrs', 'loading' ) )` in `functions.php` (`url`: valore già letto, es. un campo della categoria). Campo valorizzato → `src`, `width`/`height` e alt dalla media library; altrimenti il file di `assets/media/`. Senza `src` e con campo vuoto stampa un `<div>` segnaposto (`bg-checkerboard`) con le stesse classi.

```php
<?php perladetersivi_the_field( 'home_hero_titolo', __( '…', 'perladetersivi' ) ); ?>
<a href="<?php echo esc_url( perladetersivi_field( 'home_hero_cta_link', '#' ) ); ?>">
<?php echo esc_html( perladetersivi_setting( 'globale_footer_titolo', __( '…', 'perladetersivi' ) ) ); ?>
```

### Field group (`inc/acf-fields.php`)
- Registrati via codice su `acf/init`. Builder: `perladetersivi_acf($name,$label,$type,$default,$extra)` (testi/link, WPML *translate*), `perladetersivi_acf_media($name,$label,$type)` (image/mp4, return url, WPML *copy*), `perladetersivi_acf_tab($slug,$label)`.
- **Location**: home con `page_type == front_page` (il template scelto per slug non è visto da ACF come page template); pagine interne e impostazioni globali per pagina (+ traduzioni WPML; gruppo non registrato se la pagina non esiste); CPT con `post_type == {cpt}`.
- **`default_value` = fallback del template**, identici. I campi con `<br />` sono textarea con `new_lines: br`.
- **Home**: un tab per sezione + "Immagini e video", editor classico nascosto. **Globale**: Header, Menu, Footer, Social, Newsletter, Note legali, Logo.
- ⚠️ **Nomi nuovi quando una sezione cambia contenuto**: i valori già salvati in DB vincono sui default, quindi una sezione rifatta usa campi nuovi.
- **Contenuti descritti da un array** (`inc/contenuti.php`): un array per pagina dà i testi di partenza ai template (`perladetersivi_contenuto( $prefix, $config )`) e registra i campi ACF con gli stessi default (un tab per chiave di primo livello). Nome del campo = percorso nell'array (`{prefix}_capitoli_2_titolo`, liste da 1, numero fisso di voci).

**Naming**: `{area}_{sezione}_{elemento}`, snake_case. Aree: `home`, `globale`, prefisso di ogni pagina interna. Elementi: `_titolo`, `_sopratitolo`, `_paragrafo`, `_testo`, `_immagine`, `_video`, `_link`, `_label`, `_cta_link`/`_cta_label`… Liste con suffisso numerico (`home_servizi_1_titolo`).

### WPML — campi ACF nell'editor di traduzione
Servono: (1) **ACFML** attivo (oltre a Multilingual CMS + String Translation); (2) pagine **salvate almeno una volta**; (3) `wpml_cf_preferences` per campo (`WPML_TRANSLATE_CUSTOM_FIELD` testi, `WPML_COPY_CUSTOM_FIELD` media), costanti dentro `defined()`.

### Traduzioni del tema
Tutti i `__()` del tema (compresi i fallback ACF) tradotti in `theme/languages/{locale}.po/.mo` + `perladetersivi.pot`: una pagina tradotta con i campi vuoti esce già nella lingua giusta. Testi HTML lunghi: `template-parts/testi/{nome}-en.php`. Switch lingua da `wpml_active_languages`, link fuori da Barba. Istruzioni in `docs/traduzioni-en.md`.

---

## Layout globale e componenti

| Elemento | File | Note |
|---|---|---|
| Sprite SVG | `components/icon-sprite.php` | Dopo `wp_body_open()`, fuori da `#page`; `perladetersivi_icon( $nome, $classi, $attrs )` (icone a tratto: stroke sull'`<svg>` esterno; social: fill). Con `<use>`: se il symbol ha un offset nel `viewBox`, l'`<svg>` esterno ha il `viewBox` senza offset |
| Header | `layout/header-content.php` | Sempre pieno (bianco, testo navy, ombra: nel mockup tutte le pagine hanno `data-theme="light"`, niente JS di scroll). Barra spedizione solo se c'è una soglia (`perladetersivi_has_spedizione()`; oggi nascosta: il cliente non ha una soglia), con la barra il body ha `has-barra` e `--header-h` passa da 5rem a 7.25rem (le pagine usano `pt-(--header-h)`, `data-pin-top` = distanza sotto l'header), logo → `home_url( '/' )`, tendina, account, carrello col conteggio (`perladetersivi_cart_count_badge()`), bottone Shop |
| Menu | `perladetersivi_menu_principale()` / `perladetersivi_menu_footer()` in `template-functions.php` | Albero da Aspetto > Menu (`menu-1`, `menu-2`) via `perladetersivi_menu_tree()`; se la posizione è vuota, voci del mockup (categorie da `product_cat` se WooCommerce c'è, altrimenti le 7 fisse). Figlia con lo stesso link del genitore = `.nav-sub-all`. Footer: voci di primo livello = titoli delle colonne |
| Menu mobile | `layout/fullmenu.php` + `utils/menu.js` + `components/menu.css` | Transizione CSS del mockup (`data-open`), `inert` da chiuso, Lenis fermo, Esc; `overflow-y-auto` + `data-lenis-prevent`; `closeMenu()` ritorna una promise (anche a chiusura già in corso) per far partire Barba a menu chiuso |
| Footer | `layout/footer-content.php` | Dopo `</main>`, fuori dal container; social, colonne (di ripiego: Prodotti, Perla, Aiuto; da 1024px la griglia si adatta al numero di colonne con `--cols`, 5 colonne **non** verificate a video), recapiti R&B, note legali, "Preferenze cookie" (`.cmplz-show-banner`), credits. Testi da `perladetersivi_globale()` |
| Preloader | `components/preloader.php` + `utils/preloader.js` + `preloader.css` | `whenSiteReady( fn )` per far partire l'intro dopo il preloader |
| Carrello | `components/cart-panel.php` + `cart-body.php` + `utils/cart.js` + `cart.css` | Dopo `#page`. Senza WooCommerce: stato vuoto. Frammenti in `inc/woocommerce.php`: `span[data-cart-count]`, `span[data-cart-n]`, `div[data-cart-body]`. +/− e Rimuovi via AJAX (`utils/shop.js`, vedi WooCommerce) |
| Transizione | `transitions/page.js` | |
| Popup / pannelli globali | `components/*.php` + `utils/*.js` | Dialog con `inert` da chiuso, Esc / fondo per chiudere, Lenis fermo, focus restituito |

- **CTA testuali**: classe `cta-underline` (`components.css`), le CTA nuove vanno create con questa classe.

### Componenti delle pagine interne (`template-parts/components/`, `get_template_part( …, null, $args )` con `prefix`)
- `page-hero.php`: foto `h-svh` + testo, argomenti `posizione`, `bottone`.
- `page-intro.php`: manifesto con titolo, frase, paragrafo.
- `page-closing.php`: foto + velo + bottone.
- `page-testo.php`: pagine di testo (legali): il testo è quello dell'**editor della pagina**; finché è vuoto compare quello del tema (`template-parts/testi/*.php`).
- `galleria.php` + `lightbox.php`: Swiper free mode, foto alte uguali e larghe secondo le proporzioni, lightbox al clic.
- `richiesta-form.php`: modulo di richiesta generico (vedi Moduli).

### Animazioni (tutte `init*(scope)` con cleanup; con "riduci movimento" niente entrate)
- `utils/animations.js`:
  - `initPins`: `[data-pin]` (+ `data-pin-top` in px) fermo per tutta l'altezza del genitore, solo da 1024px;
  - `initReveals`: `[data-split]` (righe dei titoli: dal basso con sfocatura) e `[data-reveal]` (blocchi) allo scroll; nella hero solo la prima slide, ferma fino a `whenSiteReady`, più zoom d'entrata e parallasse desktop di `[data-hero-banner]`;
  - `initCountTo` (`[data-count-to]`), `initImgFade` (`.prod-img`, `.cat-pack`).
- `utils/fatine.js`: `initFatineVideos` (video della community, view `home` e `scuola`).
- `utils/hero.js`: `initHeroSlider` (vedi Elementi propri di Perla).
- `utils/home.js`: `initCatTrack` (chevron della collana), `initHomeMotion` (card categorie, pack e `+` del kit, fumetto, mascotte che sale e poi fluttua, mascotte che saluta, tappe della storia), `initHomeForms` (moduli demo della home).
- Da scrivere con le pagine interne: `initPageReveals` (`[data-rv]`, `[data-rv-img]`, classe `is-in` + `transition` CSS), `initParallax`, `initImageExpand`, `initAccordion`, `utils/slider.js`, `utils/lightbox.js`.

---

## Moduli e richieste (`inc/forms.php`, `inc/richieste.php`)

- Tipi di modulo e campi in `perladetersivi_moduli()`: `b2b` (home, destinatario `ordini@rbprogress.it`), `contatti` (pagina `/contatti/`, all'email dei recapiti globali; `?ordine=N` precompila il numero d'ordine), `newsletter` (home e negozio: **solo registro**, niente email; Brevo da collegare con l'ADS specialist), `recesso` (pagina `/recesso/`, conferma al cliente). Un campo `file` rende il modulo `multipart`.
- Markup: B2B e iscrizione hanno il loro HTML del mockup con `perladetersivi_form_attrs( $tipo )` + `perladetersivi_form_hidden( $tipo )`; gli altri moduli usano `components/richiesta-form.php`, costruito dai campi (un campo con `query` si precompila dall'URL, es. `?ordine=N`).
- Gestore unico: POST ad `admin-post.php`, azione `perladetersivi_richiesta`, nonce, campo trappola `sito_web`, validazione di obbligatori, email, opzioni e pattern, `wp_mail` al `richiesta_email` della pagina, poi al `destinatario` del tipo, poi all'email dei recapiti globali (mai l'email dell'admin WP). Con `ajax=1` risponde in JSON, altrimenti torna su `?richiesta=ok|errore&modulo=…#richiesta-{tipo}` (`perladetersivi_form_messaggio()` nell'elemento di stato).
- JS: `utils/forms.js`, `initForms(scope)` nelle view `home`, `negozio`, `testo`: validazione (errori sotto i campi `.field`, messaggio unico per l'iscrizione), invio con fetch, esito in `[data-form-status]` (`data-tone`). ⚠️ Il campo nascosto `name="action"` copre `form.action`: si legge `form.getAttribute('action')`.
- **Email istituzionale**: `template-parts/email/richiesta.php` dentro `email/cornice.php` (tabelle e stili in linea, logo `logo-perla-email.png`, campi, bottone "Rispondi", recapiti da `perladetersivi_azienda()`), AltBody testo, mittente `noreply@{dominio}`, Reply-To chi ha scritto (nella conferma al cliente: l'email aziendale). La conferma del recesso riporta data e ora (`perladetersivi_data_ora()`: serve il fuso `Europe/Rome`). Provata in Mailpit (Local); **non** provata su Gmail/Outlook.
- **Registro in admin** ("Richieste"): ogni invio diventa un post del CPT privato `perla_richiesta` (max 20 caratteri per i nomi dei post type), meta `_richiesta_modulo`, `_richiesta_valori`, `_richiesta_email`, `_richiesta_pagina`; colonne, filtro per modulo, ricerca, scheda in sola lettura, export CSV `;` UTF-8 con BOM (bottone sopra l'elenco). Gli allegati non si salvano.
- Consenso privacy con link a `/informativa-privacy/`. In produzione **escludere dalla cache** le pagine con un modulo (nonce).

---

## WooCommerce

**Integrazione** (`inc/woocommerce.php`, caricato solo con WooCommerce attivo):
- `add_theme_support( 'woocommerce' )`. CSS di WooCommerce **disattivato** (`woocommerce_enqueue_styles` → `__return_empty_array`, più `wc-blocks-style`); tutti gli stili in `tailwind/custom/components/woocommerce.css` (avvisi, bottoni, moduli, tendine selectWoo, tabelle, carrello, pagamento, account, paginazione; carrello/pagamento/account dentro `.perladetersivi-woo`).
- `perladetersivi_is_negozio()`: vero su shop, categorie, prodotto, carrello, pagamento, account → classe `is-negozio` sul body (dissolvenza d'entrata `pt-in` del mockup).
- **URL** `/negozio/{categoria}/{prodotto}/`: base delle categorie `negozio` e base prodotti `negozio/%product_cat%`. WooCommerce in questo caso toglie le regole delle categorie (`wc_fix_rewrite_rules`): `perladetersivi_negozio_rules` (`rewrite_rules_array`, priorità 20) rimette in cima paginazione del negozio, categorie e categorie paginate; le regole si rigenerano da sole quando cambia la versione in `perladetersivi_negozio_flush()`. La regola delle categorie cattura anche i prodotti: il filtro `request` (`perladetersivi_negozio_request`) trasforma in richiesta del prodotto un ultimo pezzo che non è una categoria ma un prodotto.
- ⚠️ La classe `cart` è sia del pannello laterale sia della tabella del carrello di WooCommerce: le regole del pannello sono su `.cart[data-cart]`, e il modulo della pagina prodotto non ha la classe `cart`.
- Tendine paese/provincia: `select2.css` di WooCommerce resta caricato (posizione della tendina aperta); in `woocommerce.css` solo le sovrascritture di bordi e colori, con selettori più specifici.
- 60 prodotti per pagina (`loop_shop_per_page`): nel mockup sono tutti in una pagina.
- **Carrello AJAX in tutte le pagine** (`javascript/utils/shop.js`, init una volta al `DOMContentLoaded`, click delegati): `button[data-add-to-cart][data-product-id]` (card), `form[data-product-form]` (pagina prodotto, con la quantità), `form[data-kit-form]` (kit in home, se ha il prodotto), `[data-sticky-submit]` (barra su mobile) → `?wc-ajax=add_to_cart`; nel pannello `[data-cart-step]` (+/−) e `[data-cart-rm]` → `?wc-ajax=perladetersivi_cart_qty` (nonce `perladetersivi-cart`). La risposta porta i frammenti, applicati con l'evento `added_to_cart` di WooCommerce (così finiscono anche nella sessionStorage). Bottone con `[data-label]` → "Aggiunto al carrello" per 1,8 s (testo tradotto in `window.perladetersiviTesti`), annuncio `aria-live`. Senza JS funzionano i moduli e i link standard di WooCommerce.
- Card `+` con aggiunta AJAX solo per prodotti semplici, acquistabili e disponibili (`perladetersivi_can_quick_add()`); prodotti con formati: `+` che porta alla scheda. `perladetersivi_the_price()`: prezzo; con più formati quello del più piccolo con "da" (es. "da 1,20 €"); senza prezzo "Presto disponibile online".
- **Catalogo = listino** (specifiche QCore §1, `scripts/aggiorna-catalogo.php`): 53 prodotti, codice articolo nello SKU (non mostrato al cliente, presente negli ordini), peso provvisorio = litri del formato, `prod_formato` per i semplici. Formati come prodotto variabile con attributo locale `Formato` (Super Candeggina 2/3 L, Pavimenti Agrumi di Costiera, Tramonto Rosso, Lavanda di Provenza 1/3 L, Piatti Limone 1/3 L). Senza prezzo (Lavatrice Incanto Stellato, Lady Perla Lavatrice): scheda online, "Presto disponibile online" al posto del modulo. Foto dei pack dal Drive (MOCKUP QCORE); mancano Lavatrice Cicli Brevi e Lavatrice Incanto Stellato (segnaposto).
- **Pagamento**: dati cliente e riepilogo in due colonne (`.checkout-grid`) aperte/chiuse dagli hook di `form-checkout.php` (così i bottoni di pagamento rapido restano nella colonna dei dati). Separatore "— OR —" dei pagamenti rapidi: da sistemare quando WooPayments è collegato.
- Casella dei termini = pagina `condizioni-di-vendita` (filtro `woocommerce_terms_and_conditions_page_id`).
- Correlati solo disponibili e visibili (`woocommerce_related_products`).
- **Recesso** (funzione di recesso online, obbligatoria dal 19/6/2026): "Recedi dal contratto qui" (`perladetersivi_recesso_url( $order )` → `/recesso/?ordine=N#richiesta`) tra le azioni degli ordini pagati nell'account e nelle email d'ordine al cliente (con il link alle condizioni di vendita); bottone "Conferma il recesso"; link anche nel footer.
- **Email d'ordine**: logo PNG se WooCommerce > Email non ne ha uno, stili aggiuntivi (`woocommerce_email_styles`), piè di pagina con i recapiti se è quello predefinito; colori e mittente impostati da `scripts/crea-pagine.php`. **Non** viste a video (nessun ordine completo).

- **Carrello e spedizioni** (`inc/spedizioni.php`, specifiche QCore §3-4; valori in Impostazioni globali > tab **Negozio**, unico posto per tariffe e regole): metodo di spedizione `perladetersivi_peso` ("Spedizione Perla (a peso)", da aggiungere alla zona Italia) con fasce «fino a kg = €» (10 = 5,50 / 20 = 7,00 / 30 = 9,40; sotto i 5 kg la prima); supplemento isole (CAP 07, 08, 09, 90-98) o CAP disagiati (elenco vuoto, vince sulle isole) come riga a parte (`woocommerce_cart_calculate_fees`); ordine minimo 6 pezzi e peso massimo 30 kg: sotto/sopra, messaggio e "Vai alla cassa" disattivato nel pannello e nella pagina carrello, cassa bloccata (`woocommerce_check_cart_items`). Righe dell'ordine: formato dei semplici e contenuto dei kit in codici come meta (lo SKU è il codice). Prezzo a lavaggio quando `prod_lavaggi` è compilato. Verificato in locale (tariffe, isole, 30 kg, minimo, cassa bloccata); **non** provato con un ordine completo.
- **Kit**: prodotti semplici della categoria `kit` (esclusa dalla collana in home e dal menu di ripiego) con `prod_kit_contenuto` («quantità × codice» per riga) e `prod_kit_spedizione`; peso = somma dei pezzi. Un solo kit e nient'altro → spedizione fissa del kit (opzione), altrimenti a peso; un kit basta per il minimo (opzione). `perladetersivi_kits()`, card `components/kit-card.php` (home sezione `kits` al posto del vecchio `kit`, pagina `/kit/`). Scheda kit: "Nel kit" con i link ai prodotti e "Spedizione fissa". Foto dei kit da fare (Francesco): segnaposto.
- **Abbonamento nascosto** finché `globale_abbonamento_attivo` = no: sezione `abbonamento` della home e scelta "Come vuoi riceverlo?" della scheda prodotto non stampate (codice intatto).

**Campi ACF del prodotto** ("Scheda Perla", `acf-fields.php`): `prod_etichetta` (etichetta della card e sopratitolo), `prod_bollino` (bollino delle card grandi: I più amati, Scopri anche), `prod_tipo` (prima riga piccola del titolo, tolta dall'inizio del nome), `prod_sottotitolo`, `prod_formato`, `prod_lavaggi` (con il prezzo dà il costo a lavaggio), `prod_fragranza`, `prod_punto_1..3` (icone fisse: scia, morbidezza, perle; il 4° riquadro sono i lavaggi), `prod_desc_titolo` + `prod_desc_immagine` (sezione descrizione: il testo è la descrizione del prodotto), `prod_uso`, `prod_dosaggio`, `prod_scheda` (PDF). Campo vuoto → elemento non stampato o segnaposto `[…]`. Testo breve di WooCommerce = descrizione nella card; peso di WooCommerce in "Informazioni aggiuntive". Le variabili `--p`/`--p-tint` del mockup non sono usate dal suo CSS: non portate.

**Template override** (`theme/woocommerce/`):
| File | Contenuto |
|---|---|
| `archive-product.php` | Negozio e categorie (stesso template, da `tutti-i-prodotti.html` / `lavatrice.html`): intestazione `bg-catalogo` con percorso, titolo e intro (negozio: campi della pagina shop; categoria: nome e descrizione della categoria, default dal mockup per slug), `.chip-row` delle categorie con conteggio (`aria-current` sull'attiva), conteggio e `ul.prod-grid`, poi `template-parts/negozio/catalogo-testi.php` (testo SEO + FAQ `details.faq`) e `components/newsletter.php` (testi della community in home). Nessuna animazione allo scroll, come nel mockup |
| `content-product.php` | `.prod-card`: foto, etichetta `.prod-badge` con i colori della categoria (`perladetersivi_cat_style()`: `cat_colore`/`cat_tinta` o default del mockup), nome, testo breve, prezzo, `+` |
| `single-product.php` | Da `prodotto.html`: galleria con miniature (`data-pin` da 1024px, non sticky), etichetta, titolo su due righe con `prod_tipo`, sottotitolo, prezzo + formato/lavaggi/costo a lavaggio, punti di forza, modulo (singolo / abbonamento disattivato con `[FREQUENZA]` e `[PREZZO]`, quantità ±, hook di WooCommerce per i pagamenti rapidi, disponibilità, spedizione), descrizione su `bg-catalogo` con immagine (`data-fairy`), accordion (Come si usa, Ingredienti e sicurezza con PDF, Informazioni aggiuntive), sezione «Respira il pulito» della home (`sections/home/respira.php` con i campi `home_respira_*` della pagina Home: stessi testi ovunque; **non** verificata a video), "Scopri anche" (3 correlati con `components/prodotto-card.php`), barra d'acquisto fissa su mobile, dati strutturati. Formati (prodotti variabili): pillole `input[data-variant]` (JSON con id, prezzo, misura, foto, acquistabile) + `variation_id` nascosto; `utils/product.js` aggiorna prezzo (`[data-variant-price]`), misura, foto e il `data-product-id` del bottone (l'AJAX di WooCommerce accetta l'ID della variante). Senza prezzo: "Presto disponibile online", niente prezzo né barra mobile. Altri tipi: modulo standard di WooCommerce |

`components/prodotto-card.php`: card grande (I più amati in home, Scopri anche), argomenti da `perladetersivi_card_args( $product )`.

Carrello, pagamento e account: `page-carrello.php`, `page-pagamento.php`, `page-mio-account.php` con `components/negozio-pagina.php` (intestazione `bg-catalogo` col titolo della pagina + shortcode classici `[woocommerce_cart]`, `[woocommerce_checkout]`, `[woocommerce_my_account]`). Il mockup non ha queste pagine: lo stile è ricavato dai suoi componenti. Slug italiani: `/negozio/`, `/carrello/`, `/pagamento/`, `/mio-account/`.

**Barba**: le pagine del negozio sono escluse (`prevent` per percorso, incluse categorie, prodotti e `?add-to-cart`) e si caricano per intero (contenitore con namespace `negozio`, `pt-[7.25rem]` sotto l'header). `views/negozio.js`: `initPins`, `initScent`, `initReveals` (la testata `[data-product-hero]` parte dopo il preloader, come la hero), `initImgFade`, `initProduct` (`utils/product.js`: galleria, quantità, barra mobile, immagine della descrizione), `initDemoForms` (iscrizione).

**Impostazioni tipiche**: valuta/paese, spedizioni (zone e classi), tasse (prezzi IVA inclusa o no), acquisto da ospite, coupon. Se si importa da un negozio esistente: script in `scripts/` che legge l'API pubblica (`/wp-json/wc/store/v1/products`) o un dump.

---

## Elementi propri di Perla

Scelte prese per adattare il mockup al boilerplate (concordate con Alessandro):

- **Barba solo fuori dal negozio**: transizioni Barba su home e pagine informative/legali. Shop, categorie, prodotto, carrello, pagamento e account si caricano per intero, con la dissolvenza d'entrata in CSS del mockup (`pt-in`).
- **Carrello in tutte le pagine**: a differenza del boilerplate, l'icona del carrello nell'header è sempre visibile e apre il pannello laterale `#carrello` (classi `.cart-*` del mockup), riempito dal mini-cart WooCommerce con i frammenti (`woocommerce_add_to_cart_fragments`). È un pannello globale: init una volta al `DOMContentLoaded`, `inert` da chiuso, Lenis fermo da aperto.
- **ACF Free, niente Repeater**: dove il mockup prevedeva un ripetitore si usano slot fissi numerati. Hero: 3 slide (`home_hero_1_…`, `_2_`, `_3_`; una slide con l'immagine vuota non viene stampata) con Swiper (effetto fade, autoplay 7 s che parte dopo il preloader, pausa con mouse/focus, frecce `.hero-chevron` e pallini `.hero-dot` come nel mockup, tastiera; solo la prima slide usa `<h1>`). CSS di Swiper (`swiper/css`, `effect-fade`) in fondo a `tailwind.css`. Valori della mascotte: 4 slot (`home_perla_1_titolo` …).
- **Bolle e perle fluttuanti** (`scent.js` del mockup): `utils/scent.js`, `initScent(scope)` con cleanup, parallasse legata a Lenis/ScrollTrigger. Il contenitore della pagina ha `data-scent-layer`; le sezioni non hanno `z-index`, il contenuto sì (`relative z-10`). Con `prefers-reduced-motion` restano ferme.
- **Preloader** (`components/preloader.php`): solo al primo caricamento della sessione (`sessionStorage` `perla-intro`), script inline in `wp_head` con priorità alta; con Barba non ricompare. L'intro della hero parte dopo il preloader.
- **Barra spedizione** in cima all'header: compare solo con la soglia della spedizione gratuita compilata (`globale_spedizione_soglia`), oggi vuota.
- **Tendina "Prodotti"**: menu WP (Aspetto > Menu, posizione `menu-1`) con le categorie `product_cat` come figlie di "Prodotti"; il template stampa l'albero di `perladetersivi_menu_principale()` con le classi del mockup (`.nav-sub`, `.nav-sub-trigger`, `.nav-sub-panel`, `.nav-sub-link`, `.nav-sub-all`), nessun walker.
- **Categorie prodotto**: 7, in quest'ordine: Lavatrice, Ammorbidenti, Lady Perla Bucato, Candeggine, Pavimenti, Spray multiuso, Cura della casa. Campi ACF della categoria (`acf-fields.php`): `cat_etichetta` (pillola della card in home, HTML con `<b>`), `cat_colore` / `cat_tinta` (`--c`/`--t` delle etichette), `cat_pack_1..3` (pack della card in home; vuoti → i file del mockup se lo slug coincide); tab "Seo" e "Faq" (`cat_seo_*`, `cat_faq_titolo`, `cat_faq_1..5_domanda/_risposta`, da `perladetersivi_contenuti_catalogo()` in `contenuti.php`; default per slug in `perladetersivi_categorie_default()`, intro con i testi del cliente). Intro della categoria = descrizione della categoria (quelle già scritte da `crea-negozio.php` si aggiornano con `migra-testi.php`). Stessi campi per il negozio sulla pagina shop (prefisso `negozio_`, più `negozio_hero_titolo` / `_intro`).

---

## Homepage

Ordine delle sezioni nell'array `$perladetersivi_home_sections` di `page-home.php`, una sezione = un file in `sections/home/`. Le sezioni nascoste restano commentate nell'array con template, campi ACF e media.

| Sezione | Template | Stato attuale |
|---|---|---|
| Hero (slider novità) | `hero` | Portata. Solo la slide 1 ha i testi del cliente (bottoni: scheda dell'ammorbidente Incanto Stellato e «Scopri tutti i prodotti» → `/negozio/`) (slide 2 e 3 vuote → non stampate, slider e controlli spenti finché c'è una slide sola). Slider a 2-3 slide **non verificato a video** |
| Categorie ("la collana") | `categorie` | Portata: `perladetersivi_categorie_home()` (categorie `product_cat` di primo livello, esclusa quella predefinita, con i campi della categoria; senza categorie le 7 del mockup da `perladetersivi_categorie_default()`), bolle a schema A/B/C, ottava card "Tutti i prodotti" |
| Perla, la mascotte | `perla` | Portata: testi del cliente (4 valori «Più …»), usati anche nella Storia |
| Kit lancio «Addio odori» | `kit` | **Commentata** nell'array: sostituita da `kits` (il kit non esiste nell'offerta del cliente) |
| I kit | `kits` | Carosello dei kit (`perladetersivi_kits()`, `components/kit-card.php`): scorrimento con snap fino a 1024px, griglia a 3 da 1024px; campi `home_kits_*`. Titolo del cliente; il suo testo e le 4 icone parlano di abbonamento (non attivo, i kit si comprano come prodotto): non inseriti, testo «Prezzo unico e spedizione fissa.» in attesa di un testo del cliente. Verificata a video su desktop, **non** a 390px |
| Meno tempo | `tempo` | Portata ma **commentata** nell'array (il README del mockup la dà per rimossa): si riattiva togliendo il commento. Campi ACF già registrati |
| Respira il pulito | `respira` | Portata, ripetuta in ogni scheda prodotto. Titoli dei due box (`.respira-h`) su più righe bilanciate: con il testo del cliente su una riga uscivano dal box su mobile (correzione **non** verificata a video) |
| I più amati | `piu-amati` | Portata: fino a 4 prodotti WooCommerce **in evidenza** (bottone `+` con aggiunta AJAX per i prodotti semplici); senza prodotti in evidenza, le 4 card del mockup |
| Scuola del pulito + community | `scuola` | Portata: card del mockup (testi fissi, tutte e 3 portano a `/scuola-del-pulito/`); la community è `components/fatine.php`: 4 video verticali del cliente (`assets/media/fatine-*.mp4` 720×1280 + anteprime `.webp`; sostituibili da Impostazioni globali > Community, `globale_ugc_{n}_video`/`_poster`/`_titolo`), `utils/fatine.js` (`initFatineVideos`: muti e in loop solo quando sono a schermo, play/pausa e audio per video, uno solo con l'audio, fermi con «riduci movimento»); su mobile scorrono di lato. Iscrizione salvata nel registro delle richieste (modulo `newsletter`). Video **non** verificati a video |
| Storia | `storia` | Portata: colonna sinistra con `data-pin` (desktop), contatore 75, testi del cliente, timeline di 5 tappe (anno o titolo vuoti non stampati), «Scopri la nostra storia» → `/la-nostra-storia/`. 5ª tappa **non** verificata a video |
| Ricevilo a casa (abbonamento) | `abbonamento` | Portata con i testi del cliente ma **nascosta** finché l'abbonamento non è attivo (Impostazioni globali > Negozio) |
| B2B | `b2b` | Portata: testi del cliente (titolo, sottotitolo `home_b2b_sottotitolo`, testo), modulo `b2b` di `inc/forms.php` (registro + email a `ordini@rbprogress.it`; invio **non** provato dopo il cambio di destinatario) |

Testi e campi ACF della home: `perladetersivi_contenuti_home()` in `inc/contenuti.php` (un tab per sezione + "Immagini e video"). Stili dei componenti della home in `tailwind/custom/components/home.css`. Verificata a video su desktop (1512px) con scroll reale, senza ACF compilato né prodotti: **non** provata a 390px, con Barba in arrivo da un'altra pagina, con categorie e prodotti WooCommerce veri.

## Pagine interne

Regola: layout dal mockup HTML, testi dal cliente. Foto mancanti → segnaposto di `perladetersivi_img()` o, dove serve un'immagine vera, `segnaposto.webp` (4:3) / `segnaposto-orizzontale.webp` (16:9) di `assets/media/` (fondo perla, bolle, logo); testi da fornire → segnaposto `[…]`, oppure testi di partenza verosimili dove il cliente li ha chiesti (Storia, Contatti); link senza destinazione → `#`.

| Pagina | Slug / prefisso campi | Contenuto e note |
|---|---|---|
| Negozio (Tutti i prodotti) | `negozio` | Da `tutti-i-prodotti.html`: intestazione `bg-catalogo`, `.chip-row` di categorie (link alle pagine di categoria, `aria-current` sull'attiva), `ul.prod-grid`, testo SEO, FAQ `details.faq`, newsletter |
| Categoria prodotto | `negozio/{categoria}/` | Stesso template dello shop (`lavatrice.html` & co.): titolo e descrizione della categoria |
| Prodotto | `negozio/{categoria}/{prodotto}/` | Da `prodotto.html`: galleria, riepilogo, opzione singolo/abbonamento, schede come accordion `<details>`, correlati |
| Kit & Novità | `kit` (`page-kit.php`, view `kit.js`) | Intestazione blu, novità Incanto Stellato (banner con la fatina, bottoni alle due schede), i kit con `kit-card`. Campi `kit_*` (`perladetersivi_contenuti_kit()`). Verificata a video su desktop |
| Schede ingredienti | `schede-ingredienti` (`page-schede-ingredienti.php`, namespace `testo`) | Intestazione blu, intro `schede_testata_intro` (testo del cliente), un blocco per categoria da `perladetersivi_schede()` (35 PDF in `theme/assets/schede/`: i 15 delle specifiche §5, i 14 linkati dalle schede prodotto del sito attuale e 6 inviati dal cliente (Lavatrice Bianco Latte e Soffice Dolcezza, i 4 Pavimenti: Tramonto Rosso e Form hanno nel PDF un codice diverso dal listino, abbinati per nome), tutti controllati sul nome del prodotto nel PDF), ogni voce apre il PDF in una nuova scheda. Nella scheda prodotto il link al PDF viene da `perladetersivi_scheda_prodotto()` (campo `prod_scheda`, altrimenti il PDF con lo stesso codice articolo, anche di un formato del prodotto variabile); senza PDF il link non compare. Senza PDF corretto: Candeggina Gel Spray, ammorbidenti 1,85 L Incanto Stellato e Lavatrice Incanto Stellato (sul sito attuale linkano la scheda della Lavatrice Multicolor). Menu, footer e bottone della home portano qui. Verificata a video su desktop |
| La nostra storia | `la-nostra-storia` / `storia` (`perladetersivi_contenuti_storia()`) | Specifiche §6: apertura con foto, racconto in due colonne con 2 foto d'archivio, timeline (tappe della home, orizzontale da 1024px e verticale sotto, una perla per tappa, `.storia-timeline` in `home.css`), stabilimento con foto e 3 numeri, metodo Cura/Efficacia/Sicurezza, sezione `perla` della home, bottoni Scopri i prodotti e Scuola del Pulito. Testi del cliente (apertura con titolo, sottotitolo e paragrafo `storia_apertura_testo`, racconto, «Il nostro percorso» = 5 tappe della home, stabilimento, «I nostri valori» Cura/Sicurezza/Pulizia); foto `segnaposto*.webp` in attesa delle foto vere; numeri dello stabilimento (75 / 50+ / 7) e titolo finale «Porta Perla a casa tua» sono segnaposto nostri. Verificata a video su desktop prima dei testi del cliente; con i testi nuovi **non** verificata a video |
| Scuola del Pulito | `scuola-del-pulito` / `scuola` (`perladetersivi_contenuti_scuola()`) | Apertura con mascotte e fumetto (testi della sezione `scuola` della home, intro da Ilaria), pillole Format e Argomento combinabili senza ricaricare (`utils/scuola.js`, `initScuolaFilters`: `hidden` sulle card `[data-articolo]`, `aria-pressed`, messaggio se nessun risultato), griglia 3/2/1 di `components/articolo-card.php`, community `fatine.php` con i testi della home. Verificata a video su desktop (filtri compresi, con la build in prova) |
| Articolo | `scuola/{slug}/` (`single-perla_articolo.php`) | CPT `perla_articolo` (`inc/scuola.php`), tassonomie non pubbliche `perla_format` (Perla ti spiega in 30 secondi, Miti da sfatare, Respira il pulito) e `perla_argomento` (Bucato, Casa, Cucina, Bagno). Campi `art_riga` (riga della card, vuota = inizio del testo), `art_video` (mp4 o link oEmbed, vuoto = immagine in evidenza), `art_prodotto_1..3`. Pagina: percorso, media con `data-pin`, format, titolo, testo, «Prodotti usati» (`prodotto-card` con `+`), «Leggi anche» (3 dello stesso format, poi gli altri), community. Verificata a video su desktop |
| Contatti | `contatti` (`page-contatti.php`, namespace `testo`, `perladetersivi_contenuti_contatti()`) | Intestazione blu, «Siamo qui per te» con i recapiti (email del servizio clienti, telefono e indirizzo da Impostazioni globali > Footer, email ordini da `globale_ordini_email`, orari come campo della pagina, link a Google Maps), riquadro B2B → `/#b2b`, modulo `contatti` in una scheda bianca. Voce «Contatti» del footer (colonna Aiuto) → `/contatti/`; il vecchio `/contatti/` non ha più bisogno di redirect. Testi e orari di partenza da confermare. Creata da `crea-pagine.php`. **Non** verificata a video |
| Domande frequenti | `domande-frequenti` / `faq` (`page-domande-frequenti.php`, namespace `testo`, `perladetersivi_contenuti_faq()`) | Intestazione blu, 3 gruppi (Ordini e pagamenti, Spedizioni e resi, Prodotti e uso) da 4 slot `details.faq` (domanda vuota = non stampata; risposte con link relativi), riquadro «Non hai trovato la risposta?» → `/contatti/`. Ordine minimo e peso massimo nei default letti da `perladetersivi_negozio_regole()`. Risposte di partenza da confermare (tempi di consegna, metodi di pagamento). Creata da `crea-pagine.php`. **Non** verificata a video |
| Spedizioni e consegne | `spedizioni-e-consegne` (pagina di testo) | Testo di partenza `template-parts/testi/spedizioni-e-consegne.php`: tabella delle fasce, supplementi isole/disagiati, minimo e peso massimo, kit, tempi, consegna danneggiata, recesso; tariffe e regole lette da Impostazioni globali > Negozio (cambiano da sole). Tempi di consegna (1-2 + 2-4 giorni lavorativi) da confermare. **Non** verificata a video |
| Pagine legali | `testo` | `page-testo.php` scelto per slug da `perladetersivi_pagine_testo()` (`informativa-privacy`, `cookie-policy`, `condizioni-di-vendita`, `recesso` con il modulo, `dichiarazione-di-accessibilita`, `spedizioni-e-consegne`): intestazione `components/pagina-testata.php` con "Ultimo aggiornamento", scheda bianca `prose`. Testi di partenza definitivi in `template-parts/testi/{slug}.php` con i dati di `perladetersivi_azienda()` (impostazioni globali del footer); versioni EN (`{slug}-en.php`) da scrivere quando si decidono le lingue. Verificate a video su desktop |

---

## Script di migrazione (`scripts/`, fuori da `theme/`)

Script PHP una tantum: si caricano nella root di WordPress, si aprono dal browser da admin (controllo `current_user_can( 'manage_options' )`), mostrano un'**anteprima**, poi bottone "Applica", poi **si cancellano**. Lavori lunghi a blocchi ("Continua"). Sempre dopo un backup.
Presente: `crea-negozio.php` + cartella `crea-negozio/` (53 foto WebP dal mockup). Passo 1: "Coming soon" di WooCommerce tolto (casella), homepage statica, pagina Impostazioni globali, euro e formato "2,10 €", paese, pagine WooCommerce rinominate con gli shortcode classici, URL del negozio, le 7 categorie in ordine con intro e domande delle FAQ. Passo 2: i 51 prodotti del mockup a blocchi di 10 (foto, testo breve, etichetta, in evidenza i 4 de "I più amati", bollini, dati completi di Incanto Stellato; prezzo solo per i 3 ammorbidenti a 2,10 €, gli altri senza prezzo; campo "prezzo di prova" per il locale). Salta categorie e prodotti già esistenti.
`crea-pagine.php`: crea vuote le 6 pagine di testo, Contatti e Domande frequenti (salta le esistenti), imposta pagina privacy di WP, pagina dei termini, fuso `Europe/Rome`, mittente e colori delle email di WooCommerce. Lanciato in locale (il fuso è stato aggiunto dopo: in locale va impostato a mano).
`aggiorna-catalogo.php` + cartella `aggiorna-catalogo/` (55 foto WebP dal Drive): allinea il catalogo al listino (vedi WooCommerce), a blocchi di 8, rilanciabile (trova i prodotti per nome, vecchio nome o SKU). Va lanciato dopo `crea-negozio.php` (e prima di `metadati.php`).
`configura-negozio.php`: unità kg, zona Italia con la Spedizione Perla (disattiva gli altri metodi della zona), categoria Kit e i 3 kit, `prod_lavaggi` dall'etichetta, pagine `/kit/` e `/schede-ingredienti/`. Dopo `aggiorna-catalogo.php`, rilanciabile.
`migra-scuola.php` + cartella `migra-scuola/` (`articoli.json` + 5 copertine WebP): pagine La nostra storia e Scuola del Pulito, format e argomenti, i 5 articoli «Consigli» del sito attuale (stessi titolo, testo e data, link interni già verso `/negozio/…`, format «Perla ti spiega in 30 secondi», argomento, copertina, prodotti usati per codice articolo; di una variante si prende il prodotto principale). Rilanciabile. Dopo `aggiorna-catalogo.php`, prima di `metadati.php`.
`metadati.php`: `rank_math_title` / `rank_math_description` di home, negozio, pagine di testo, Kit, Schede, Storia, Scuola, Contatti, Domande frequenti, articoli della Scuola, categorie (intro) e prodotti (testo breve), noindex su carrello, pagamento e account; salta i campi già compilati (casella "Sovrascrivi"). Funziona anche con Rank Math non ancora attivo.
`testi-prodotti.php` (testi dentro lo script): descrizione, `prod_uso` (consigli) e `prod_dosaggio` (tabella «Dosi consigliate» in testo, solo i detersivi lavatrice 1,85 L) di 38 prodotti dalle schede del sito attuale, abbinati con `docs/redirect/redirect.csv`; scrive solo i campi vuoti (casella «Sovrascrivi»), rilanciabile. Esclusi: il testo dell'Anticalcare Spray (sul sito attuale è quello dello Sgrassatore), i Pavimenti 4 L e il Gel omaggio (fuori listino). I 14 prodotti nuovi del listino restano con i segnaposto. Dopo `aggiorna-catalogo.php`. **Non** provato in locale.
`migra-testi.php` + `migra-testi/vecchi.json` (testi di partenza delle versioni precedenti del tema): aggiorna ai testi nuovi i campi ACF di Home, Storia, Schede e Negozio e le descrizioni delle categorie **solo** se il valore salvato è uguale a un testo vecchio (quelli scritti a mano restano); rilanciabile. Quando i testi di partenza cambiano di nuovo, aggiungere i valori attuali a `vecchi.json` prima di modificarli.
Altri previsti: `crea-traduzioni.php`, `importa-negozio.php`, `importa-ordini.php`, `sconti.php`, `sostituisci-dominio.php` (rispettando i dati serializzati, salta `guid`).

## SEO, legale, redirect
- Metadati in Rank Math (`rank_math_title`, `rank_math_description`) scritti da script.
- Complianz: banner UE, blocco script; stile del banner in `components.css` (variabili `--cmplz_*` su `.cmplz-cookiebanner`, accetta e rifiuta ugualmente evidenti), **non verificato** (plugin non installato in locale). La cookie policy del tema elenca i cookie tecnici; i servizi con consenso li elenca il banner.
- Pagine legali: Informativa privacy, Cookie policy, Condizioni di vendita, Recesso (con modulo), Dichiarazione di accessibilità, tutte linkate nel footer (`globale_legali_*`); link "Vai al contenuto" in `header.php`.
- Traduzioni: `theme/languages/perladetersivi.pot` generato con `xgettext` (wp-cli non c'è) dai file PHP del tema.
- Redirect dal sito precedente: `docs/redirect/redirect.csv` (tabella §7.3 delle specifiche, destinazioni relative) da importare in Redirection, note in `docs/redirect/README.md`.

## Da fare sullo stage / in produzione
Lista go-live in `docs/go-live.md`: tenerla aggiornata.

## Task aperti

Fasi del porting (ognuna presentata in 2-3 righe e confermata prima di partire):

- [x] Fase 0: tema _tw in Local, CLAUDE.md, `docs/`, git nella root WP
- [x] Fase 1: fondamenta (token e componenti generici in `tailwind/`, Poppins in `theme/fonts/`, `theme.json`, `functions.php` ripulito, scheletro JS con Barba, Lenis e GSAP; Swiper entra con la hero). Compilata in prova, **non verificata a video**. I componenti del mockup legati a una parte (header, tendina, carrello, preloader, hero, categorie, kit, perla, respira) si portano con la loro fase
- [x] Fase 2: layout globale (header con tendina e barra spedizione, menu mobile, footer, preloader, bolle fluttuanti `initScent` nella view home, pannello carrello, impostazioni globali ACF). Verificata a video su desktop (tendina, carrello, menu mobile aperto via JS, preloader); **non** provati a 390px reali, navigazione Barba tra pagine e carrello con prodotti (WooCommerce non attivo)
- [x] Fase 3: homepage, sezione per sezione, con i campi ACF (verifiche: vedi Homepage)
- [x] Fase 4: WooCommerce (shop, categorie, scheda prodotto, pagina prodotto, carrello, pagamento, account). Verificata a video su desktop dopo `crea-negozio.php`: griglia, categorie, URL `/negozio/{categoria}/{prodotto}/`, pagina prodotto, aggiunta al carrello con quantità, +/− del pannello, carrello, pagamento, account. **Non** provati: mobile (barra d'acquisto fissa), un ordine completo (nessun metodo di pagamento attivo), WooCommerce in italiano (lingua del sito ancora inglese)
- [ ] Fase 5: fatto: pagine legali, moduli (B2B, iscrizione, recesso) con registro ed email, recesso in account ed email d'ordine, stile delle email WooCommerce, stile del banner Complianz, `crea-pagine.php`, `metadati.php`, `.pot`. Verificati a video su desktop: pagine legali, modulo di recesso (errori, invio, registro, due email in Mailpit), iscrizione e footer. Restano: Complianz e WPML da provare con i plugin installati, versioni EN dei testi, email d'ordine viste con un ordine vero, prova a 390px

Dal cliente: soglia della spedizione gratuita, frequenza e prezzo dell'abbonamento, prezzi dei prodotti non ammorbidenti, testo dei kit senza abbonamento (e conferma del contenuto dei kit: nel listino 4-6 pezzi), foto della Storia e numeri dello stabilimento, link social, lingue del multilingua, plugin degli abbonamenti.

---

## Comportamento dell'Agent

- **Non eseguire mai comandi npm** — `npm run watch` lo lancia l'utente.
- **Non copiare codice da altri progetti**: dai siti di riferimento si riscrive il comportamento, non si copia.
- Prima di agire su richieste che toccano più file o introducono nuova logica, sintetizzare in 2-3 righe l'approccio e aspettare conferma.
- **Niente commenti narrativi nel codice**: niente date, decisioni o riferimenti alla chat; al massimo una riga per un WHY non deducibile. La storia va qui (come stato) o in `docs/storico-decisioni.md`.
- Non editare mai i file compilati (`theme/style.css`, `theme/js/*.min.js`).
- Figma in sola lettura: **mai** "Ask to edit".
- QA animazioni con scroll reale, mai `window.scrollTo`.
- Quando una sezione cambia: aggiornare la sua riga qui descrivendo lo stato nuovo e indicare se non è stata verificata a video.
- Modifiche del cliente: solo quelle richieste, alla lettera.
- **Niente commit né push**: li fa Alessandro. Mai la riga `Co-Authored-By` di Claude nei messaggi di commit.

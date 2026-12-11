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
    languages/                   ← perladetersivi.pot, en_GB.po/.mo …
    functions.php, header.php, footer.php, 404.php
    page-home.php                ← home: container Barba + sezioni
    page-{slug}.php              ← pagine interne (template scelto per slug)
    single-{cpt}.php             ← singoli dei custom post type
    page-carrello.php, page-pagamento.php, page-mio-account.php ← pagine WooCommerce
    woocommerce/                 ← override dei template WooCommerce
      archive-product.php        ← negozio + categorie
      content-product.php        ← scheda prodotto nelle griglie
      single-product.php         ← pagina prodotto
      single-product/related.php ← correlati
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
    template-parts/
      layout/                    ← header-content, fullmenu, footer-content
      components/                ← icon-sprite, page-transition, page-hero, page-intro, page-closing, page-testo, galleria, lightbox, richiesta-form, negozio-pagina
      sections/home/             ← una sezione = un file
      sections/{pagina}/         ← sezioni delle pagine interne
      negozio/                   ← vetrina del negozio
      testi/                     ← testi legali di partenza ({nome}.php, {nome}-en.php)
      email/                     ← template email HTML
      content/                   ← template generici di _tw
  javascript/
    script.js                    ← entry + init Barba + hook globali
    utils/                       ← persistenti (scroll, menu, footer…) · scoped con cleanup (animations, slider, lightbox…)
    transitions/page.js
    views/                       ← una per pagina/namespace
  tailwind/
    tailwind-theme.css           ← @theme: SOLO colori e font-family
    tailwind-typography.css, tailwind-editor.css
    custom/                      ← file-header.css, fonts.css, base.css, utilities.css
      components/                ← components.css, menu.css, woocommerce.css, wp-content.css
  scripts/                       ← script PHP una tantum da lanciare sullo stage (vedi Script di migrazione)
  docs/                          ← storico-decisioni.md, go-live.md, traduzioni-en.md, redirect/
  node_scripts/zip.js
```

### Font

| Famiglia | Classe | Uso |
|---|---|---|
| Poppins | `font-sans` | Corpo, nav, eyebrow, bottoni |
| Poppins | `font-headline` | Titoli (`h1`–`h4`, `.h-catalogo`: semibold 600, non corsivo) |

Poppins (font di comunicazione Perla) ospitato nel tema in `theme/fonts/`: 400, 500, 600, 700, 800 e 400 corsivo. Niente Google Fonts dal CDN.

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

Colore del singolo prodotto: variabili `--p` / `--p-tint` sulla sezione del prodotto, da un campo ACF del prodotto (fallback: colore della categoria).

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
| Pagine di testo (privacy, cookie, condizioni, recesso…) | `page-{slug}.php` | `testo` | `testo.js` |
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

La pagina `impostazioni-globali` dal front end fa 301 verso la home.

**Immagini**: `perladetersivi_img( array( 'src', 'field', 'setting', 'alt', 'class', 'attrs', 'loading' ) )` in `functions.php`. Campo valorizzato → `src`, `width`/`height` e alt dalla media library; altrimenti il file di `assets/media/`. Senza `src` e con campo vuoto stampa un `<div>` segnaposto (`bg-checkerboard`) con le stesse classi.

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
| Sprite SVG | `components/icon-sprite.php` | Dopo `wp_body_open()`, fuori da `#page`. Con `<use>`: se il symbol ha un offset nel `viewBox`, l'`<svg>` esterno ha il `viewBox` senza offset |
| Header | `layout/header-content.php` | Logo → `home_url( '/' )`, link via `perladetersivi_url()`, icona carrello col conteggio (solo nelle pagine del negozio) |
| Menu full-screen | `layout/fullmenu.php` + `utils/menu.js` + `components/menu.css` | View Transitions + `@keyframes`; `overflow-y-auto` + `data-lenis-prevent`; `close()` ritorna una promise per far partire Barba a menu chiuso |
| Footer | `layout/footer-content.php` | Dopo `</main>`, fuori dal container; note legali, credits, "Gestisci consenso" (Complianz) |
| Transizione | `components/page-transition.php` + `transitions/page.js` | |
| Popup / pannelli globali | `components/*.php` + `utils/*.js` | Dialog con `inert` da chiuso, Esc / fondo per chiudere, Lenis fermo, focus restituito |

- **CTA testuali**: classe `cta-underline` (`components.css`), le CTA nuove vanno create con questa classe.

### Componenti delle pagine interne (`template-parts/components/`, `get_template_part( …, null, $args )` con `prefix`)
- `page-hero.php`: foto `h-svh` + testo, argomenti `posizione`, `bottone`.
- `page-intro.php`: manifesto con titolo, frase, paragrafo.
- `page-closing.php`: foto + velo + bottone.
- `page-testo.php`: pagine di testo (legali): il testo è quello dell'**editor della pagina**; finché è vuoto compare quello del tema (`template-parts/testi/*.php`).
- `galleria.php` + `lightbox.php`: Swiper free mode, foto alte uguali e larghe secondo le proporzioni, lightbox al clic.
- `richiesta-form.php`: modulo di richiesta generico (vedi Moduli).

### Animazioni (`utils/animations.js`, tutte `init*(scope)` con cleanup)
- Pin: `initPinLayers` (`data-pin`, `data-pin-outer`, `data-pin-overlay`).
- Reveal: `[data-reveal]`, `[data-reveal-mask]`, `[data-reveal-stagger]`, `[data-reveal-img]` (SplitText con `smartWrap`); pagine interne `initPageReveals` (`[data-rv]`, `[data-rv-img]`, classe `is-in` + `transition` CSS, `prefers-reduced-motion` mostra tutto subito).
- `initParallax`, `initImageExpand` (foto che si apre a tutto schermo), `initAccordion`.
- `utils/slider.js`: `initCarousels(scope)`, `initGallery(scope)`; `utils/lightbox.js`: `initLightbox`.

---

## Moduli e richieste (`inc/forms.php`, `inc/richieste.php`)

- Tipi di modulo e campi in `perladetersivi_moduli()` (es. `contatti`, `info`, `candidatura` con CV allegato, `recesso` con conferma al cliente). Un campo `file` rende il modulo `multipart`.
- Gestore unico: POST ad `admin-post.php`, azione `perladetersivi_richiesta`, nonce, campo trappola, validazione obbligatori e opzioni, `wp_mail` al `richiesta_email` della pagina o al `destinatario` del tipo (mai l'email dell'admin WP), ritorno su `?richiesta=…#richiesta`.
- **Email istituzionale**: HTML a tabelle con stili in linea (`template-parts/email/richiesta.php`: logo PNG, titolo, campi, bottone "Rispondi", recapiti), AltBody testo, mittente `noreply@{dominio}`, Reply-To chi ha scritto. Provare in Mailpit (Local) e poi su Gmail/Outlook.
- **Registro in admin**: ogni invio diventa un post del CPT privato `perladetersivi_richiesta` (colonne, filtro per modulo, ricerca, scheda in sola lettura, export CSV `;` UTF-8 con BOM). Gli allegati non si salvano.
- Consenso privacy con link a `/informativa-privacy/`. In produzione **escludere dalla cache** le pagine con un modulo (nonce).

---

## WooCommerce

**Integrazione** (`inc/woocommerce.php`):
- `add_theme_support( 'woocommerce' )` + zoom/lightbox/slider della galleria prodotto a scelta.
- CSS di WooCommerce **disattivato** (`woocommerce_enqueue_styles` → `__return_empty_array`); tutti gli stili in `tailwind/custom/components/woocommerce.css` (avvisi, bottoni, quantità, stelle, schede, recensioni, carrello, pagamento, account; carrello/pagamento/account dentro un wrapper `.perladetersivi-woo`).
- `perladetersivi_is_negozio()`: vero su shop, categorie, prodotto, carrello, pagamento, account.
- Icona carrello nell'header con conteggio aggiornato dai frammenti di WooCommerce (`woocommerce_add_to_cart_fragments`), visibile **in tutte le pagine** e collegata al pannello laterale (vedi Elementi propri di Perla).
- **Pagamento**: dati cliente e riepilogo in due colonne aperte/chiuse dagli hook di `form-checkout.php` (così i bottoni di pagamento rapido di WooPayments restano nella colonna dei dati); separatore "— OR —" nascosto finché non c'è un bottone.
- Casella dei termini = pagina `condizioni-di-vendita` (filtro `woocommerce_terms_and_conditions_page_id`).
- Correlati solo disponibili (`woocommerce_related_products`).
- Link "Recedi dal contratto" nell'email d'ordine e nelle azioni degli ordini dell'account → `/recesso/?ordine=N#richiesta` (`perladetersivi_recesso_url()`).
- **Email d'ordine** nello stile dell'email istituzionale: `pre_option_woocommerce_email_*` (colori, header, footer) + `woocommerce_email_styles`.

**Template override** (`theme/woocommerce/`):
| File | Contenuto |
|---|---|
| `archive-product.php` | Hero del negozio, vetrina (`template-parts/negozio/vetrina.php`) sulla pagina shop, filtri-link per categoria e griglia sulle categorie |
| `content-product.php` | Scheda prodotto (foto, categoria, nome, prezzo) con `data-rv` |
| `single-product.php` | Foto, categoria, nome, valutazione, testo breve, prezzo, add to cart (gli hook di WooPayments restano), "Continua lo shopping" / "Concludi l'ordine", schede, correlati |
| `single-product/related.php` | Correlati |

Carrello, pagamento e account: `page-carrello.php`, `page-pagamento.php`, `page-mio-account.php` con `components/negozio-pagina.php` (shortcode classici `[woocommerce_cart]`, `[woocommerce_checkout]`, `[woocommerce_my_account]`). Slug italiani: `/negozio/`, `/carrello/`, `/pagamento/`, `/mio-account/`; base prodotti `negozio/%product_cat%`.

**Barba**: le pagine del negozio sono escluse (`prevent` per percorso, incluse categorie, prodotti e `?add-to-cart`) e si caricano per intero; `views/negozio.js` chiama solo `initPageReveals`.

**Impostazioni tipiche**: valuta/paese, spedizioni (zone e classi), tasse (prezzi IVA inclusa o no), acquisto da ospite, coupon. Se si importa da un negozio esistente: script in `scripts/` che legge l'API pubblica (`/wp-json/wc/store/v1/products`) o un dump.

---

## Elementi propri di Perla

Scelte prese per adattare il mockup al boilerplate (concordate con Alessandro):

- **Barba solo fuori dal negozio**: transizioni Barba su home e pagine informative/legali. Shop, categorie, prodotto, carrello, pagamento e account si caricano per intero, con la dissolvenza d'entrata in CSS del mockup (`pt-in`).
- **Carrello in tutte le pagine**: a differenza del boilerplate, l'icona del carrello nell'header è sempre visibile e apre il pannello laterale `#carrello` (classi `.cart-*` del mockup), riempito dal mini-cart WooCommerce con i frammenti (`woocommerce_add_to_cart_fragments`). È un pannello globale: init una volta al `DOMContentLoaded`, `inert` da chiuso, Lenis fermo da aperto.
- **ACF Free, niente Repeater**: dove il mockup prevedeva un ripetitore si usano slot fissi numerati. Hero: 3 slide (`home_hero_1_…`, `_2_`, `_3_`; una slide con l'immagine vuota non viene stampata) con Swiper (effetto fade, autoplay 7 s, pausa con mouse/focus, frecce e pallini come nel mockup; solo la prima slide usa `<h1>`). Valori della mascotte: 4 slot (`home_perla_1_titolo` …).
- **Bolle e perle fluttuanti** (`scent.js` del mockup): `utils/scent.js`, `initScent(scope)` con cleanup, parallasse legata a Lenis/ScrollTrigger. Il contenitore della pagina ha `data-scent-layer`; le sezioni non hanno `z-index`, il contenuto sì (`relative z-10`). Con `prefers-reduced-motion` restano ferme.
- **Preloader** (`components/preloader.php`): solo al primo caricamento della sessione (`sessionStorage` `perla-intro`), script inline in `wp_head` con priorità alta; con Barba non ricompare. L'intro della hero parte dopo il preloader.
- **Barra spedizione** in cima all'header: soglia della spedizione gratuita da `perladetersivi_setting( 'globale_spedizione_soglia' )`.
- **Tendina "Prodotti"**: menu WP (Aspetto > Menu, posizione `menu-1`) con le categorie `product_cat` come figlie di "Prodotti"; un walker genera le classi del mockup (`.nav-sub`, `.nav-sub-trigger`, `.nav-sub-panel`, `.nav-sub-link`, `.nav-sub-all`).
- **Categorie prodotto**: 7, in quest'ordine: Lavatrice, Ammorbidenti, Lady Perla Bucato, Candeggine, Pavimenti, Spray multiuso, Cura della casa. Campi ACF della categoria: colore (`--c`/`--t` delle etichette) e 3 immagini pack per la card in home (slot fissi `cat_pack_1..3`).

---

## Homepage

Ordine delle sezioni nell'array `$perladetersivi_home_sections` di `page-home.php`, una sezione = un file in `sections/home/`. Le sezioni nascoste restano commentate nell'array con template, campi ACF e media.

| Sezione | Template | Stato attuale |
|---|---|---|
| Hero (slider novità) | `hero` | Da portare |
| Categorie ("la collana") | `categorie` | Da portare: loop `product_cat`, card `.cat-card`, ottava card "Tutti i prodotti" |
| Perla, la mascotte | `perla` | Da portare: testi = proposta da approvare |
| Kit lancio | `kit` | Da portare: prezzo e 3° prodotto da definire |
| Meno tempo (prima/dopo) | `tempo` | Presente nel mockup ma il README del mockup la dà per rimossa: **da chiedere** prima di portarla. Valori di esempio |
| Respira il pulito | `respira` | Da portare |
| I più amati | `piu-amati` | Da portare: loop prodotti in evidenza |
| Scuola del pulito + community | `scuola` | Da portare: UGC e link TikTok da fornire |
| Storia | `storia` | Da portare: `[Anno]` da fornire |
| Ricevilo a casa (abbonamento) | `abbonamento` | Da portare: copy da Ilaria, frequenza e prezzo da Giada |
| B2B | `b2b` | Da portare: copy da Ilaria |

## Pagine interne

Regola: layout dal mockup HTML, testi dal cliente. Foto mancanti → segnaposto di `perladetersivi_img()`; testi da fornire → segnaposto `[…]`; link senza destinazione → `#`.

| Pagina | Slug / prefisso campi | Contenuto e note |
|---|---|---|
| Negozio (Tutti i prodotti) | `negozio` | Da `tutti-i-prodotti.html`: intestazione `bg-catalogo`, `.chip-row` di categorie (link alle pagine di categoria, `aria-current` sull'attiva), `ul.prod-grid`, testo SEO, FAQ `details.faq`, newsletter |
| Categoria prodotto | `negozio/{categoria}/` | Stesso template dello shop (`lavatrice.html` & co.): titolo e descrizione della categoria |
| Prodotto | `negozio/{categoria}/{prodotto}/` | Da `prodotto.html`: galleria, riepilogo, opzione singolo/abbonamento, schede come accordion `<details>`, correlati |
| Pagine legali | `testo` | Privacy, cookie, condizioni di vendita, recesso, accessibilità |

---

## Script di migrazione (`scripts/`, fuori da `theme/`)

Script PHP una tantum: si caricano nella root di WordPress, si aprono dal browser da admin (controllo `current_user_can( 'manage_options' )`), mostrano un'**anteprima**, poi bottone "Applica", poi **si cancellano**. Lavori lunghi a blocchi ("Continua"). Sempre dopo un backup.
Esempi: `crea-pagine.php` (pagine, CPT con i genitori, non tocca l'esistente), `migra-testi.php` (porta ai nuovi default i campi rimasti al vecchio default), `crea-traduzioni.php`, `importa-negozio.php`, `importa-ordini.php`, `metadati.php` (Rank Math), `sconti.php`, `sostituisci-dominio.php` (rispettando i dati serializzati, salta `guid`).

## SEO, legale, redirect
- Metadati in Rank Math (`rank_math_title`, `rank_math_description`) scritti da script.
- Complianz: banner UE, blocco script, pagine Privacy e Cookie policy; stile del banner in `components.css` (variabili `--cmplz_*`).
- Pagine legali: Informativa privacy, Cookie policy, Condizioni di vendita, Recesso (con modulo), Dichiarazione di accessibilità, link "Salta al contenuto".
- Redirect dal sito precedente: mappa e CSV per Redirection in `docs/redirect/`.

## Da fare sullo stage / in produzione
Lista go-live in `docs/go-live.md`: tenerla aggiornata.

## Task aperti

Fasi del porting (ognuna presentata in 2-3 righe e confermata prima di partire):

- [x] Fase 0: tema _tw in Local, CLAUDE.md, `docs/`, git nella root WP
- [ ] Fase 1: fondamenta (token e componenti in `tailwind/`, Poppins in `theme/fonts/`, `theme.json`, `functions.php` ripulito, scheletro JS con Barba, Lenis, GSAP e Swiper)
- [ ] Fase 2: layout globale (header con tendina e barra spedizione, menu mobile, footer, preloader, bolle fluttuanti, pannello carrello)
- [ ] Fase 3: homepage, sezione per sezione, con i campi ACF
- [ ] Fase 4: WooCommerce (shop, categorie, scheda prodotto, pagina prodotto, carrello, pagamento, account)
- [ ] Fase 5: pagine legali, moduli, Complianz, Rank Math, WPML, script di creazione di categorie e prodotti

Dal cliente: soglia della spedizione gratuita, frequenza e prezzo dell'abbonamento, prezzo e 3° prodotto del kit, prezzi dei prodotti non ammorbidenti, copy di abbonamento e B2B, `[Anno]` della storia, UGC e link social, lingue del multilingua, plugin degli abbonamenti.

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

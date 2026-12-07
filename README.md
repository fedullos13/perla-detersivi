# Perla Detersivi: restyling del sito (mockup HTML)

Homepage e template della pagina prodotto, in HTML, Tailwind CSS v4 e GSAP.
Alessandro li porterà su WordPress + WooCommerce, con tema **_tw** (underscoretw.com).

## Avvio

```bash
npm install
npm run build      # compila assets/css/style.css e copia GSAP in assets/js/vendor
npm run dev        # come build, ma ricompila il CSS a ogni modifica
npm run images     # da src-img/ crea i WebP ottimizzati in assets/img/
```

Le pagine si aprono anche con doppio clic (file://). In alternativa: `npm run serve`, poi `http://localhost:8080`.

## File

| File | Cosa contiene |
|---|---|
| `index.html` | Homepage |
| `prodotto.html` | Template della pagina prodotto (esempio: Ammorbidente Incanto Stellato) |
| `src/css/main.css` | Sorgente Tailwind: token in `@theme`, componenti in `@layer components` |
| `assets/js/scent.js` | Bolle di sapone e perle che fluttuano in parallasse con lo scroll |
| `assets/js/main.js` | Header, menu mobile, carrello demo, moduli, galleria e animazioni GSAP |
| `assets/img/` | Pack e asset in WebP (fonti: Drive Perla e bozza di Giada) |

## Note per il porting su WordPress / _tw

- **Token:** copiare il blocco `@theme` e i componenti di `src/css/main.css` nel `tailwind.css` del tema _tw.
- **Template part:** nell'HTML i commenti `TEMPLATE PART: header/footer` e i commenti di sezione segnano i blocchi da separare.
- **WooCommerce:**
  - la collana delle categorie diventa il loop di `product_cat`, con immagine e colore della categoria;
  - "I più amati" e "Scopri anche" diventano loop di prodotti (in evidenza / correlati);
  - il kit e l'opzione "Ricevilo a casa" richiedono un plugin di abbonamenti (WooCommerce Subscriptions o All Products for Subscriptions);
  - la pagina prodotto segue `single-product`: la galleria, il riepilogo, le tab rese come accordion `<details>` e i correlati.
- **Colore del prodotto:** in `prodotto.html` le variabili `--p` / `--p-tint` (sulla sezione) possono arrivare da un campo ACF.
- **Banner novità:** l'hero va reso modificabile (ACF o Customizer): pack, fatina, titolo, testo e link cambiano a ogni lancio.
- **JS:** enqueue nell'ordine `gsap`, `ScrollTrigger`, `scent.js`, `main.js`, tutti in footer. Ogni modulo parte solo se trova il suo markup.
- **Bolle e perle:** il contenitore `<main class="relative">` deve contenere `<div class="scent-layer" data-scent-layer>`. Le sezioni non devono avere `z-index`, il contenuto sì (`relative z-10`).
- **Accessibilità:** con `prefers-reduced-motion` bolle e perle restano ferme e le animazioni sono spente. Menu mobile con Esc e gestione del focus. I moduli hanno validazione accessibile.
- **Font:** Poppins (font di comunicazione Perla, online e offline): 400, 500, 600, 700, 800 e 400 corsivo, da Google Fonts. In produzione meglio ospitarlo sul server.

## Segnaposto da completare (in giallo nella pagina)

- `[SOGLIA €]`: soglia per la spedizione gratuita
- `[FREQUENZA]` / `[PREZZO]`: frequenza e prezzo dell'abbonamento. La mail di Giada dice "ogni mese", la bozza "ogni 3 mesi · 45,00 €": va chiesto a Giada
- `[PREZZO KIT]`, il 3° prodotto del kit e i prezzi dei prodotti non ammorbidenti
- Tempi "Prima / Con Perla": sono **valori di esempio**, da validare con il cliente
- Copy della sezione abbonamento e della sezione B2B (da Ilaria)
- `[Anno]` nella storia ("Di generazione in generazione")
- Dosaggio e link alla scheda composizione di Incanto Stellato, foto del solo flacone da 1,850 L
- Contenuti UGC della community e link TikTok

## Stile dai cataloghi (04/12)
- `.bg-catalogo`: fondo blu royal con alone chiaro, come nei cataloghi Perla. Token `royal-500/700/900` in `@theme`.
- `.h-catalogo`: titoli in maiuscole e minuscole, Poppins semibold (600), non corsivi, senza parole in rosso.
- `.bubble` + `assets/img/bolla.svg`: bolla di sapone.
  - `.bubble-bob`: oscillazione lenta, per le bolle fisse.
  - Le bolle fluttuanti le genera `scent.js`.
- Hero: il banner `<picture>` (2400 px desktop / 1200 px mobile) va reso modificabile da WP, per esempio con un campo ACF immagine.

## Slider della hero (04/12)
- Markup: `[data-hero-slider]` con le slide `[data-hero-slide]` impilate nella stessa cella della griglia (`.hero-slide`, `.is-active` per quella visibile; dissolvenza in CSS).
- Comandi: `[data-hero-prev]` / `[data-hero-next]` (chevron `.hero-chevron`), pallini `.hero-dot`, frecce da tastiera, swipe su mobile. Autoplay ogni 7 s, in pausa con mouse o focus, disattivato con `prefers-reduced-motion`. JS in `assets/js/main.js`.
- Su WP: un ripetitore ACF (immagine desktop 2400×1200 e mobile 1200, etichetta, titolo, testo, bottone). Solo la prima slide usa `<h1>`, le altre `<h2>`.
- Slide 2 e 3 sono placeholder: riquadri grigi senza testo.

## Categorie (04/12)
- Stile delle pagine del catalogo digitale: `.cat-card` (card bianca con bolle), `.cat-pill` (etichetta rossa a pillola; la parola chiave va in `<b>`), `.cat-packs` (pack allineati con l'ombra a terra), `.cat-more`.
- Su WP: loop di `product_cat`. Per ogni categoria servono 1–3 immagini pack scontornate (campo ACF galleria, oppure i prodotti in evidenza).

## Colore d'accento (04/12)
- Il token `--color-perla-red` ora vale **#FA4BAB**, il magenta della palette nelle reference stilistiche; l'hover `--color-perla-red-dark` vale #D8308F. Il nome è rimasto per non dover cambiare le classi: in porting si può rinominare in `perla-magenta`.

## Sezione "tempo" (05/12)
- Il box "La tua pulizia quotidiana" (tempi prima/dopo, `[data-timer]`) è stato rimosso dalla homepage. Il codice JS in `main.js` è rimasto, ma parte solo se trova il markup: si può eliminare in porting.

## Favicon (05/12)
- `assets/img/favicon.png` (256 px) e `favicon-32.png`: logo Perla con le parti trasparenti interne (scritta, raggi, perla, fascia esterna) riempite di bianco; fuori dal logo resta trasparente. `apple-touch-icon.png` (180 px) su fondo bianco.
- Il logo del sito (`logo-perla.webp`) non è cambiato. Nel footer, su fondo blu, si usa `logo-perla-pieno.webp` (stessa grafica della favicon), senza cerchio bianco. Su WP: Aspetto > Personalizza > Icona del sito, caricando `favicon.png`.

## Preloader (05/12)
- Markup `[data-preloader]` subito dopo `<body>`: logo `logo-perla-pieno.webp` dentro `.preloader-mark` (il respiro sta sull'immagine, l'uscita sul contenitore, così il logo non scatta quando il respiro si ferma) e bolle `.pl-b` (posizione, dimensione e ritardo di uscita nelle variabili CSS `--x --s --b --d`).
- Script inline nel `<head>`: aggiunge `is-loading` (blocca lo scroll) oppure `no-preloader` se in questa sessione il preloader è già stato visto (`sessionStorage` `perla-intro`). Senza JS il preloader non compare.
- `main.js`: all'evento `load`, con un minimo di 1,6 s dall'inizio della navigazione e un massimo di 7 s, aggiunge `.is-done`. Le bolle salgono e sfumano in CSS, poi il velo si dissolve. `whenReady()` fa partire dopo il preloader l'intro della hero (titolo, testi, zoom del banner, pack e fatina nella pagina prodotto) e l'autoplay dello slider.
- Con `prefers-reduced-motion`: solo dissolvenza, senza bolle che salgono.
- Su WP: markup in `header.php` subito dopo `wp_body_open()`, script inline in `wp_head` con priorità alta.

## Footer (05/12)
- Icone social `.social-ico` sotto il logo (Facebook, Instagram, WhatsApp, TikTok, YouTube), come nel catalogo. I link di WhatsApp, TikTok e YouTube sono `#`, da completare.
- Riga in basso: Privacy Policy, Cookie Policy, `[data-cookie-preferences]` (bottone da collegare al banner cookie, es. Iubenda o Complianz, per riaprire le preferenze) e "by Qcore Agency".

## Tendina "Prodotti" (05/12)
- Markup: `li.nav-sub[data-nav-sub]` con `.nav-sub-trigger` e `ul.nav-sub-panel` (`.nav-sub-link`; `.nav-sub-all` per "Tutti i prodotti"). Si apre con `:hover` e con la classe `.is-open` (JS: hover, focus, Esc, chiusura dopo il clic).
- Mobile: bottone `[data-sub-toggle]` accanto a "Prodotti", elenco `[data-sub-list]`.
- Su WP: menu di Aspetto > Menu con le categorie `product_cat` come voci figlie di "Prodotti"; un walker del tema _tw genera queste classi.

## Fluttuanti (05/12)
- `scent.js` genera solo bolle di sapone (circa 70%) e perline. Le foglioline/petali sono stati tolti. La classe `.petal` resta come classe di posizionamento comune a tutti i fluttuanti.

## Categorie (05/12)
- 7 categorie come nel catalogo Perla, nomi brevi: Lavatrice, Ammorbidenti, Lady Perla Bucato, Candeggine, Pavimenti, Spray multiuso, Cura della casa. Stessi nomi nella tendina del menu.
- Card: `li[data-cat-card] > a.cat-card` con `.cat-pill`, `.cat-packs` (3 pack: il secondo è il centrale, più grande e davanti) e `.cat-more`. L'ottava card `.cat-card-all` porta a tutti i prodotti.
- Griglia `xl:grid-cols-4`; sotto i 1280 px scorrimento orizzontale con snap.
- Pack nuovi in `assets/img/` (WebP alti 900 px, ritagliati sul contorno): `lady-perla-*`, `amm-bianco-latte`, `super-candeggina`, `candeggina-gel`, `pavimenti-lavanda`, `pavimenti-tramonto`, `spray-*`, `wc-gel`, `anticalcare`. Sorgenti: Drive, cartella MOCKUP QCORE (link nel CLAUDE.md del cliente). `deo-perla-multiuso.webp` non è più usato.
- Su WP: categorie `product_cat` con lo stesso ordine; i 3 pack possono stare in un campo ACF della categoria.

## Sezione Perla, la mascotte (07/12)
- `section#perla`, tra le categorie e il kit. Griglia `lg:grid-cols-[1fr_minmax(0,26rem)_1fr]`: due valori a sinistra (testo allineato a destra), Perla al centro, due valori a destra. Su mobile Perla sopra e valori sotto.
- Classi `.perla-val`, `.perla-val-title`, `.perla-val-text`, `.perla-floor` (ombra a terra).
- JS: `[data-perla-mascot]` sale dal basso con ScrollTrigger; il fluttuare parte in `onComplete`.
- Testi = proposta da approvare. Su WP: 4 campi ripetibili (titolo + testo) e un'immagine.

## Pagine elenco prodotti (07/12)
- `tutti-i-prodotti.html` = pagina Shop di WooCommerce; `lavatrice.html` = template della categoria (archive-product / taxonomy-product_cat). Le altre categorie usano lo stesso template.
- Struttura: intestazione (`bg-catalogo`, breadcrumb, titolo e descrizione della categoria) → `.chip-row` con le categorie (`aria-current="page"` sulla attiva) → `ul.prod-grid` di `li.prod-card` (loop content-product) → testo SEO → FAQ (`details.faq`) → iscrizione newsletter.
- `.prod-card[data-cat]` imposta il colore dell'etichetta (`--c`, `--t`). Etichetta (`.prod-badge`) e riga (`.prod-desc`) sono facoltative: su WP possono essere un campo personalizzato o un attributo.
- Filtro JS solo per la demo (`[data-filters]` in `main.js`): su WP le pillole sono link alle pagine di categoria.
- Immagini dei prodotti: `assets/img/prodotti/`, WebP alti 900 px, sfondo trasparente.
- Pagine di categoria: `lavatrice.html`, `ammorbidenti.html`, `lady-perla-bucato.html`, `candeggine.html`, `pavimenti.html`, `spray-multiuso.html`, `cura-della-casa.html` (stesso template).
- Nella demo di Tutti i prodotti le pillole hanno `data-title` e `data-intro`: il JS aggiorna `[data-hero-title]`, `[data-hero-intro]`, `[data-hero-crumb]` e `document.title`. Su WP non serve: ogni pillola apre la sua pagina di categoria con il suo titolo e la sua descrizione.

## Dissolvenza tra le pagine (07/12)
- Entrata solo CSS (`#contenuto` e `body > footer`, animazione `pt-in` 0,8 s). Uscita: `main.js` intercetta i clic sui link interni verso un'altra pagina, aggiunge `html.pt-out` (0,3 s) e poi cambia pagina. `pageshow` toglie la classe se la pagina torna dalla cache (tasto Indietro).
- Su WP: tenere `#contenuto` come `<main>` e il footer figlio diretto del body; escludere dal JS i link del carrello AJAX se serve.

## Carrello (07/12)
- L'icona del carrello (`[data-cart-open]`) apre il pannello `#carrello`, creato da `main.js` (classi `.cart-*` in `main.css`). Demo salvata in `localStorage` (`perla-cart`).
- I dati arrivano dal bottone `[data-add-to-cart]`: nome dall'`aria-label`, foto e prezzo dalla card; nelle form (`[data-cart-name]`, `data-cart-img`, `data-cart-cat`) dal radio scelto (singolo/abbonamento) e dalla quantità.
- Su WP: sostituire con il mini-cart WooCommerce (fragments AJAX per contatore e lista), tenendo lo stesso markup e le stesse classi.

# Storico delle decisioni

Non viene caricato in automatico: si consulta solo per capire il perché di una scelta. Lo stato attuale è in `CLAUDE.md`.

## Mockup HTML (Francesco, dicembre 2026)

Il sito nasce come mockup HTML + Tailwind v4 + GSAP (`~/Local Sites/perla-detersivi`, branch `main` del repo, anteprima su GitHub Pages), pensato fin dall'inizio per il porting su WordPress _tw. La cronologia completa è nel README del mockup; qui le scelte che contano per il tema.

- **Accento**: il token si chiama `perla-red` ma è magenta. Prima `#FA4BAB` (dalle reference stilistiche), poi `#EB5C9C` con hover `#E52A7E` (Francesco, 07/12). Nome tenuto per non cambiare le classi.
- **Stile cataloghi** (04/12): fondo `.bg-catalogo` blu royal con alone, titoli `.h-catalogo` in semibold non corsivo, senza parole in rosso; bolla di sapone `bolla.svg`.
- **Hero** (04/12, 07/12): da banner singolo a slider di 3 slide (slide 2 e 3 segnaposto). Su mobile tutto nella prima schermata, foto più alta, chevron in basso a destra (riferimento di comportamento: kestepizzago), niente parallax su mobile e tablet.
- **Categorie** (04/12, 05/12): card nello stile del catalogo digitale (pillola magenta, 3 pack con il centrale più grande). 7 categorie con i nomi brevi del catalogo; `deo-perla-multiuso.webp` non più usato.
- **Sezione "tempo"** (05/12): il README la dice rimossa dalla home, ma nel mockup è ancora presente: da chiarire prima del porting.
- **Fluttuanti** (05/12): solo bolle (~70%) e perline; foglioline e petali tolti.
- **Favicon e logo** (05/12): favicon con le parti interne del logo riempite di bianco; nel footer su fondo blu `logo-perla-pieno.webp`.
- **Preloader** (05/12): solo al primo caricamento della sessione, minimo 1,6 s e massimo 7 s.
- **Mascotte Perla** (07/12): sezione tra categorie e kit, testi da approvare.
- **Pagina prodotto** (07/12): galleria flacone + busta su fondo bianco, fatina senza note, card bianche senza ombre, etichetta "EDIZIONE LIMITATA" senza fondo e senza stella.

## Porting su WordPress (dall'11/12/2026)

- Il boilerplate WP dell'agenzia (`CLAUDE-boilerplate.md`) è la regola; il mockup HTML è la fonte del design.
- **ACF Free**: i ripetitori previsti dal README del mockup (slider hero, valori della mascotte) diventano slot fissi.
- **Barba**: le pagine WooCommerce sono escluse come da boilerplate; per un e-shop vuol dire che Barba copre solo home e pagine informative. Accettato.
- **Carrello**: icona e pannello laterale in tutte le pagine (deroga al boilerplate, che lo mostra solo nel negozio).
- **Abbonamenti**: il plugin (a pagamento) va deciso con il cliente.
- **Git**: branch `wordpress` dello stesso repo del mockup, con la root WP; `main` resta il mockup con GitHub Pages. Repo pubblico, quindi `wp-config.php` e gli upload esclusi.

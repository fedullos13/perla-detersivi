# Redirect dal sito attuale (perladetersivi.it)

`redirect.csv`: tabella §7.3 delle specifiche QCore, con gli indirizzi del sito nuovo
(`/negozio/{categoria}/{prodotto}/`). Si importa in **Strumenti > Redirection > Importa/Esporta** (CSV).

- Colonne: `source`, `target`, `regex` (0/1), `code` (301). Destinazioni relative: valgono su stage e produzione.
- Non servono redirect per `/`, `/negozio/`, `/carrello/`, `/mio-account/`, `/schede-ingredienti/`: l'indirizzo resta uguale.
- `/la-nostra-storia/` e `/scuola-del-pulito/` sono le pagine del punto 6 delle specifiche: i redirect funzionano quando esistono.
- I 5 articoli «Consigli» sul sito attuale stanno alla radice (`/come-…/`): ognuno va al suo `/scuola/<slug>/` (creati da `scripts/migra-scuola.php`). `/category/consigli/…` resta verso `/scuola-del-pulito/`.
- In Redirection > Opzioni impostare **"Parametri URL: ignora"**, così `?v=…` segue lo stesso redirect.
- "Qualsiasi altra vecchia URL → home" non si fa con una regola generale (catturerebbe anche le 404 del sito nuovo): si controlla il registro 404 di Redirection dopo il lancio e si aggiungono i redirect mancanti.

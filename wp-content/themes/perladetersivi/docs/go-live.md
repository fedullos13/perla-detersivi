# Go-live

Da tenere aggiornata durante lo sviluppo.

## Plugin e account
- [ ] ACF, WooCommerce, pagamenti (WooPayments / PayPal) collegati all'account del cliente
- [ ] Plugin abbonamenti (scelta del cliente)
- [ ] WPML + String Translation + ACFML + WooCommerce Multilingual (licenza)
- [ ] Rank Math, Complianz, Redirection, fatture PDF, Customer Reviews

## WooCommerce
- [ ] Valuta, paese, prezzi IVA inclusa, spedizioni e soglia della spedizione gratuita
- [ ] Slug `/negozio/`, `/carrello/`, `/pagamento/`, `/mio-account/`, base prodotti `negozio/%product_cat%`
- [ ] Pagina dei termini = `condizioni-di-vendita`
- [ ] `crea-pagine.php` sullo stage (pagine legali, privacy, fuso Europe/Rome, email WooCommerce), poi cancellarlo
- [ ] Recesso: prova completa (account → "Recedi dal contratto qui" → conferma → email con data e ora)
- [ ] `crea-negozio.php` sullo stage (decidere se togliere il "Coming soon"), poi cancellarlo con la cartella `crea-negozio/`
- [ ] Prezzi di tutti i prodotti (oggi solo i 3 ammorbidenti a 2,10 €); nessun "prezzo di prova" sullo stage
- [ ] `aggiorna-catalogo.php` (+ cartella), `configura-negozio.php`, `migra-scuola.php` (+ cartella) sullo stage, poi `metadati.php` con «Sovrascrivi»; cancellarli
- [ ] `testi-prodotti.php` sullo stage (dopo `aggiorna-catalogo.php`), poi cancellarlo
- [ ] Testi dei 14 prodotti nuovi del listino (non presenti sul sito attuale) e dell'Anticalcare Spray; scheda PDF di Candeggina Gel Spray, ammorbidenti 1,85 L e Lavatrice Incanto Stellato
- [ ] Confermare col cliente: prezzo Pavimenti profumati 3 L (2,50 € provvisorio), fascia fino a 5 kg, supplemento isole (3,20 o 6,40 €), elenco CAP disagiati, le 3 regole dei kit (Impostazioni globali > Negozio)
- [ ] Foto dei 3 kit (mockup di Francesco), Lavatrice Cicli Brevi e Lavatrice Incanto Stellato
- [ ] Prova di un ordine completo: spedizione, supplemento, righe con codice/formato/contenuto del kit nell'email all'azienda
- [ ] Separatore "— OR —" dei pagamenti rapidi controllato con WooPayments collegato

## Contenuti
- [ ] Segnaposto `[…]` sostituiti con i testi del cliente (La nostra storia e intro della Scuola: testi e foto d'archivio da Ilaria)
- [ ] Foto della community `#fatinedelpulito` (Impostazioni globali > Community, 6 foto con link Instagram)
- [ ] Favicon (`favicon.png`) in Aspetto > Personalizza > Icona del sito
- [ ] Redirect dal sito attuale (`docs/redirect/`)

## Tecnico
- [ ] `npm run bundle` e caricamento della sola cartella `theme/`
- [ ] Pagine con moduli escluse dalla cache
- [ ] Email (moduli e ordini) provate su Gmail e Outlook
- [ ] Mittente `noreply@{dominio}` autorizzato (SPF/DKIM) o SMTP configurato
- [ ] Iscrizioni newsletter dal registro "Richieste" passate a Brevo quando è collegato

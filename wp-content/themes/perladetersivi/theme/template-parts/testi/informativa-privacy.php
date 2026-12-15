<?php
/**
 * Testo di partenza: informativa privacy (artt. 13 e 14 GDPR).
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a = $args;
?>
<p>Questa informativa spiega come <?php echo esc_html( $perladetersivi_a['nome'] ); ?> tratta i dati personali di chi visita il sito <?php echo esc_html( $perladetersivi_a['sito'] ); ?>, acquista nel negozio online, si iscrive alla newsletter o ci scrive tramite i moduli del sito, ai sensi del Regolamento (UE) 2016/679 (“GDPR”) e del D.Lgs. 196/2003 (“Codice privacy”).</p>

<h2>1. Titolare del trattamento</h2>
<p><?php echo esc_html( $perladetersivi_a['nome'] ); ?>, <?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, P.IVA <?php echo esc_html( $perladetersivi_a['piva'] ); ?>.<br>
Email: <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> · Telefono: <?php echo esc_html( $perladetersivi_a['telefono'] ); ?>.</p>

<h2>2. Quali dati trattiamo e perché</h2>

<h3>Acquisti nel negozio online</h3>
<p>Nome, cognome, indirizzo di fatturazione e di spedizione, email, telefono, prodotti ordinati, importi e, se richiesta, la fattura (codice fiscale o partita IVA). Li usiamo per gestire l’ordine, il pagamento, la spedizione, l’assistenza, i resi e i recessi.<br>
<strong>Base giuridica:</strong> esecuzione del contratto (art. 6.1.b GDPR) e obblighi di legge contabili e fiscali (art. 6.1.c).</p>
<p>I dati della carta di pagamento non arrivano mai a noi: li inserisci direttamente nei sistemi dei fornitori di pagamento (vedi punto 4).</p>

<h3>Account cliente</h3>
<p>Se crei un account conserviamo i tuoi dati di contatto, gli indirizzi e lo storico degli ordini, così li ritrovi negli acquisti successivi. Puoi chiudere l’account in qualsiasi momento scrivendoci.<br>
<strong>Base giuridica:</strong> esecuzione del contratto e delle misure richieste da te (art. 6.1.b).</p>

<h3>Invito a recensire e comunicazioni sui prodotti acquistati</h3>
<p>Dopo un ordine completato possiamo inviarti un’email per chiederti un parere sui prodotti acquistati e, all’indirizzo email che ci hai dato, comunicazioni su prodotti Perla analoghi a quelli acquistati. Puoi opporti in qualsiasi momento, anche dal link presente in ogni email.<br>
<strong>Base giuridica:</strong> legittimo interesse (art. 6.1.f GDPR e art. 130, comma 4, Codice privacy).</p>

<h3>Newsletter</h3>
<p>Email e, se li indichi, nome e preferenze. Li usiamo per inviarti consigli di pulizia, novità e offerte Perla. Puoi disiscriverti quando vuoi dal link in fondo a ogni email.<br>
<strong>Base giuridica:</strong> consenso (art. 6.1.a), che puoi revocare in ogni momento senza conseguenze sugli acquisti.</p>

<h3>Richieste dai moduli (rivenditori e aziende, recesso, contatti)</h3>
<p>I dati che inserisci nel modulo (per esempio ragione sociale, partita IVA, nome, email, telefono, numero d’ordine, messaggio). Li usiamo per rispondere alla richiesta e, nel caso del recesso, per gestirlo e mandarti la conferma di ricezione.<br>
<strong>Base giuridica:</strong> misure precontrattuali o contrattuali richieste da te (art. 6.1.b) e, per il recesso, obbligo di legge (art. 6.1.c).</p>

<h3>Navigazione e cookie</h3>
<p>Il sito usa cookie tecnici necessari al funzionamento (carrello, accesso, sicurezza dei pagamenti) e, solo con il tuo consenso, cookie statistici e di marketing. I dettagli sono nella <a href="<?php echo esc_url( perladetersivi_url( '/cookie-policy/' ) ); ?>">Cookie policy</a>. I sistemi che fanno funzionare il sito registrano inoltre dati tecnici (indirizzo IP, browser, pagine richieste) per sicurezza e per individuare abusi, per il tempo strettamente necessario.<br>
<strong>Base giuridica:</strong> legittimo interesse alla sicurezza del sito (art. 6.1.f) e consenso per i cookie non tecnici (art. 6.1.a).</p>

<h2>3. Il conferimento dei dati</h2>
<p>I dati segnati come obbligatori nei moduli e nel pagamento servono per concludere l’ordine o rispondere alla richiesta: senza di essi non possiamo farlo. Gli altri sono facoltativi.</p>

<h2>4. A chi comunichiamo i dati</h2>
<p>I dati sono trattati dal nostro personale autorizzato e da fornitori che agiscono come responsabili del trattamento (art. 28 GDPR), solo per quanto serve al loro servizio:</p>
<ul>
	<li>fornitore di hosting e manutenzione del sito;</li>
	<li>fornitori di pagamento: WooPayments (Stripe) e PayPal, che trattano i dati di pagamento come titolari autonomi per la parte di loro competenza, anche a fini antifrode;</li>
	<li>corrieri, per la consegna degli ordini;</li>
	<li>fornitore del servizio di invio delle email e della newsletter;</li>
	<li>consulenti fiscali e legali, per gli adempimenti di legge.</li>
</ul>
<p>I dati possono essere comunicati alle autorità quando la legge lo richiede. Non vendiamo né cediamo i dati a terzi per loro finalità di marketing.</p>

<h2>5. Trasferimenti fuori dall’Unione europea</h2>
<p>Alcuni fornitori (per esempio i servizi di pagamento) possono trattare dati anche fuori dallo Spazio economico europeo, in particolare negli Stati Uniti. In questi casi il trasferimento avviene sulla base di una decisione di adeguatezza della Commissione europea (come l’EU-U.S. Data Privacy Framework) o delle clausole contrattuali tipo approvate dalla Commissione.</p>

<h2>6. Per quanto tempo conserviamo i dati</h2>
<ul>
	<li>Ordini, fatture e documenti contabili: 10 anni, come richiesto dalla legge (art. 2220 c.c.).</li>
	<li>Account cliente: finché resta attivo; dopo la chiusura restano solo i dati degli ordini, per il tempo indicato sopra.</li>
	<li>Newsletter: finché non ti disiscrivi.</li>
	<li>Invito a recensire e comunicazioni sui prodotti acquistati: finché non ti opponi, e comunque non oltre 24 mesi dall’ultimo acquisto.</li>
	<li>Richieste dai moduli: 24 mesi dall’ultima comunicazione, salvo che diventino un ordine o un contratto.</li>
	<li>Recessi: 10 anni dalla richiesta, per la tutela dei diritti in caso di contestazioni.</li>
</ul>

<h2>7. I tuoi diritti</h2>
<p>Puoi chiederci in qualsiasi momento di accedere ai tuoi dati, correggerli, cancellarli, limitarne il trattamento, riceverli in un formato leggibile (portabilità) e opporti al trattamento basato sul legittimo interesse o a fini di marketing (artt. 15-22 GDPR). Se il trattamento si basa sul consenso puoi revocarlo quando vuoi, senza effetti su quanto avvenuto prima.</p>
<p>Per esercitare i tuoi diritti scrivi a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a>: ti rispondiamo entro un mese. Hai anche il diritto di proporre reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">garanteprivacy.it</a>).</p>

<h2>8. Minori</h2>
<p>Il negozio online è riservato ai maggiorenni. Non raccogliamo consapevolmente dati di minori di 18 anni.</p>

<h2>9. Sicurezza</h2>
<p>Il sito usa una connessione cifrata (HTTPS). Adottiamo misure tecniche e organizzative adeguate per proteggere i dati da perdita, accesso non autorizzato o uso improprio.</p>

<h2>10. Modifiche</h2>
<p>Possiamo aggiornare questa informativa, per esempio per cambiamenti di legge o dei servizi del sito. La data dell’ultimo aggiornamento è indicata in cima alla pagina.</p>

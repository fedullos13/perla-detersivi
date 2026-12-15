<?php
/**
 * Testo di partenza: dichiarazione di accessibilità (D.Lgs. 82/2022, norma EN 301 549).
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a = $args;
?>
<p><?php echo esc_html( $perladetersivi_a['nome'] ); ?> si impegna a rendere il sito <?php echo esc_html( $perladetersivi_a['sito'] ); ?> e il suo negozio online accessibili a tutte le persone, comprese quelle con disabilità, come previsto dal D.Lgs. 82/2022, che attua in Italia la direttiva (UE) 2019/882 sui requisiti di accessibilità dei prodotti e dei servizi (European Accessibility Act).</p>

<h2>Stato di conformità</h2>
<p>Il sito è <strong>parzialmente conforme</strong> ai requisiti della norma europea EN 301 549, che riprende le Linee guida per l’accessibilità dei contenuti web (WCAG) 2.1 al livello AA, per i motivi indicati sotto.</p>

<h2>Come abbiamo reso il sito accessibile</h2>
<ul>
	<li>Si può usare tutto il sito con la sola tastiera, con il focus sempre visibile; il link “Vai al contenuto” in cima alla pagina permette di saltare il menu.</li>
	<li>Le pagine hanno una struttura di titoli ordinata e punti di riferimento (intestazione, contenuto, piè di pagina) leggibili dai lettori di schermo.</li>
	<li>Testi e bottoni rispettano i rapporti di contrasto richiesti; il testo si può ingrandire fino al 200% senza perdere contenuti.</li>
	<li>Le immagini informative hanno un testo alternativo; quelle decorative vengono ignorate dai lettori di schermo.</li>
	<li>I moduli hanno etichette, indicano i campi obbligatori e spiegano gli errori campo per campo.</li>
	<li>Il carrello, il menu e le finestre si aprono e chiudono da tastiera (anche con Esc) e annunciano le modifiche ai lettori di schermo.</li>
	<li>Se nel sistema operativo è attiva l’opzione “Riduci movimento”, le animazioni d’ingresso e gli elementi fluttuanti si fermano.</li>
</ul>

<h2>Contenuti non ancora accessibili</h2>
<ul>
	<li>Alcune foto dei prodotti riportano in etichetta informazioni (per esempio dosaggi e avvertenze) che non sono ancora tutte riprese nel testo della scheda: le stesse informazioni sono disponibili su richiesta e nelle schede di sicurezza scaricabili.</li>
	<li>Le finestre di pagamento di WooPayments (Stripe) e PayPal e il banner dei cookie sono forniti da terze parti: ne verifichiamo l’accessibilità con i fornitori, ma non dipendono interamente da noi.</li>
</ul>
<p>Lavoriamo per risolvere questi punti con gli aggiornamenti del sito.</p>

<h2>Come è stata preparata questa dichiarazione</h2>
<p>La dichiarazione si basa su una verifica effettuata internamente sulle pagine principali (homepage, negozio, categorie, pagina prodotto, carrello, pagamento, account e pagine informative), con navigazione da tastiera, lettore di schermo e strumenti di controllo automatici. Viene rivista a ogni modifica importante del sito.</p>

<h2>Segnalazioni e contatti</h2>
<p>Se incontri un ostacolo o un contenuto che non riesci a usare, scrivici a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> o chiama il <?php echo esc_html( $perladetersivi_a['telefono'] ); ?>: ti rispondiamo entro 30 giorni e, nel frattempo, ti aiutiamo a completare l’acquisto o ad avere l’informazione che cerchi in un altro modo.</p>
<p>Se la risposta non è soddisfacente o non arriva, puoi presentare una segnalazione all’Agenzia per l’Italia Digitale (AgID), l’autorità che vigila sull’accessibilità dei servizi, attraverso il sito <a href="https://www.agid.gov.it" target="_blank" rel="noopener">agid.gov.it</a>.</p>

<?php
/**
 * Testo di partenza: diritto di recesso (artt. 52-59 Codice del consumo) e modulo tipo.
 * Sotto il testo la pagina stampa il modulo `recesso` (funzione di recesso online).
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a = $args;
?>
<p>Se hai acquistato come consumatore hai diritto di recedere dal contratto, senza dare spiegazioni, entro <strong>14 giorni</strong>. Il periodo parte dal giorno in cui ricevi i prodotti; se un ordine arriva in più pacchi, dal giorno in cui ricevi l’ultimo.</p>

<h2>Come recedere</h2>
<p>Il modo più semplice è il modulo qui sotto, <strong>“Recedi dal contratto qui”</strong>: indica il numero d’ordine e confermalo con il bottone “Conferma il recesso”. Ti mandiamo subito per email la conferma di ricezione, con la data e l’ora della richiesta. Lo stesso collegamento si trova nel tuo account, accanto a ogni ordine, e nelle email dell’ordine.</p>
<p>In alternativa puoi inviarci una dichiarazione esplicita per email a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> o per lettera a <?php echo esc_html( $perladetersivi_a['nome'] ); ?>, <?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, anche usando il modulo tipo in fondo alla pagina (non è obbligatorio). Per rispettare il termine basta inviare la comunicazione prima che scadano i 14 giorni.</p>

<h2>Come restituire i prodotti</h2>
<p>Rispediscici i prodotti entro 14 giorni dalla comunicazione del recesso, a <?php echo esc_html( $perladetersivi_a['nome'] ); ?>, <?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, indicando nel pacco il numero d’ordine. Il termine è rispettato se spedisci il pacco prima della scadenza. Il costo della restituzione è a tuo carico.</p>
<p>I prodotti vanno restituiti integri, ben chiusi e imballati in modo che non possano perdere liquido durante il trasporto. Rispondi della diminuzione di valore dei prodotti dovuta a una manipolazione diversa da quella necessaria per verificarne la natura e le caratteristiche.</p>

<h2>Rimborso</h2>
<p>Ti rimborsiamo tutto quello che hai pagato, comprese le spese di consegna standard, entro 14 giorni dal giorno in cui riceviamo la tua comunicazione di recesso. Il rimborso avviene con lo stesso mezzo di pagamento che hai usato per l’ordine, salvo accordi diversi, e senza costi per te. Possiamo trattenere il rimborso finché non riceviamo i prodotti o finché non ci mostri di averli spediti, se avviene prima. Se avevi scelto una consegna più costosa di quella standard, la differenza non viene rimborsata.</p>

<h2>Quando il recesso non si applica</h2>
<p>Come previsto dall’art. 59, lettera e), del Codice del consumo, il diritto di recesso è escluso per i prodotti sigillati che sono stati aperti dopo la consegna, perché per motivi igienici e di sicurezza non si prestano a essere restituiti (per esempio un flacone di detersivo aperto o usato). Restano sempre valide la garanzia legale di conformità e le tutele per i prodotti danneggiati o difettosi, descritte nelle <a href="<?php echo esc_url( perladetersivi_url( '/condizioni-di-vendita/' ) ); ?>">Condizioni di vendita</a>.</p>

<h2>Modulo tipo di recesso</h2>
<p>Da compilare e restituire solo se non usi il modulo online.</p>
<blockquote>
	<p>Destinatario: <?php echo esc_html( $perladetersivi_a['nome'] ); ?>, <?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, <?php echo esc_html( $perladetersivi_a['email'] ); ?></p>
	<p>Con la presente io/noi notifico/notifichiamo il recesso dal mio/nostro contratto di vendita dei seguenti beni:<br>
	Ordinato il / ricevuto il:<br>
	Numero d’ordine:<br>
	Nome del/dei consumatore/i:<br>
	Indirizzo del/dei consumatore/i:<br>
	Firma del/dei consumatore/i (solo se il modulo è inviato su carta):<br>
	Data:</p>
</blockquote>

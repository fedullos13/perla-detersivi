<?php
/**
 * Testo di partenza: cookie policy. Con Complianz attivo l'elenco dei cookie si può sostituire
 * con il suo shortcode nell'editor della pagina.
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a = $args;
?>
<p>Questa pagina spiega quali cookie e tecnologie simili usa il sito <?php echo esc_html( $perladetersivi_a['sito'] ); ?>, gestito da <?php echo esc_html( $perladetersivi_a['nome'] ); ?> (<?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?>, P.IVA <?php echo esc_html( $perladetersivi_a['piva'] ); ?>), e come puoi scegliere quali accettare. Per il resto del trattamento dei dati vale l’<a href="<?php echo esc_url( perladetersivi_url( '/informativa-privacy/' ) ); ?>">Informativa privacy</a>.</p>

<h2>Cosa sono i cookie</h2>
<p>I cookie sono piccoli file di testo che il sito salva nel browser per ricordare informazioni durante la visita o tra una visita e l’altra. Funzionano allo stesso modo le tecnologie simili, come la memoria locale del browser (localStorage e sessionStorage).</p>

<h2>Cookie tecnici (sempre attivi)</h2>
<p>Servono a far funzionare il sito e il negozio: senza di essi non potresti aggiungere prodotti al carrello, accedere al tuo account o pagare in sicurezza. Non richiedono il consenso (art. 122 Codice privacy).</p>
<ul>
	<li><strong>Carrello e sessione</strong> (<code>woocommerce_cart_hash</code>, <code>woocommerce_items_in_cart</code>, <code>wp_woocommerce_session_*</code>): ricordano i prodotti nel carrello. Durata: fino a 2 giorni.</li>
	<li><strong>Accesso all’account</strong> (<code>wordpress_logged_in_*</code>, <code>wordpress_sec_*</code>, <code>wordpress_test_cookie</code>): tengono aperto l’accesso. Durata: la sessione o fino a 14 giorni se scegli “Ricordami”.</li>
	<li><strong>Sicurezza dei pagamenti</strong> (<code>__stripe_mid</code>, <code>__stripe_sid</code> e cookie di PayPal): prevengono le frodi durante il pagamento. Durata: da 30 minuti a 1 anno.</li>
	<li><strong>Preferenze sui cookie</strong> (<code>cmplz_*</code>): ricordano le scelte che fai nel banner. Durata: 1 anno.</li>
	<li><strong>Animazione d’apertura</strong> (<code>perla-intro</code>, sessionStorage): evita di ripetere l’animazione iniziale durante la stessa visita. Si cancella alla chiusura della scheda.</li>
</ul>

<h2>Cookie statistici e di marketing (solo con il tuo consenso)</h2>
<p>Se ce lo permetti, usiamo cookie statistici per capire in forma aggregata come viene usato il sito e migliorarlo, e cookie di marketing, anche di terze parti, per mostrarti pubblicità Perla più pertinenti e misurarne i risultati. Questi cookie vengono installati solo dopo che li hai accettati nel banner: finché non scegli, o se rifiuti, il sito funziona comunque.</p>
<p>L’elenco aggiornato dei servizi attivi, con fornitori e durate, è riportato nel banner dei cookie, alla voce delle preferenze.</p>

<h2>Come cambiare le tue scelte</h2>
<p>Puoi rivedere o revocare il consenso in qualsiasi momento dal link <button type="button" class="cmplz-show-banner cursor-pointer font-semibold text-navy-800 underline decoration-navy-800/30 hover:text-perla-red">Preferenze cookie</button>, presente anche in fondo a ogni pagina.</p>
<p>Puoi anche cancellare o bloccare i cookie dalle impostazioni del browser (Chrome, Firefox, Safari, Edge hanno tutti una sezione “Privacy” o “Cookie”). Bloccando i cookie tecnici, però, il carrello e l’accesso all’account non funzionano.</p>

<h2>Contatti</h2>
<p>Per qualsiasi domanda sui cookie scrivi a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a>.</p>

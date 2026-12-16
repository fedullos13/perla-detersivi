<?php
/**
 * Testo di partenza: spedizioni e consegne. Tariffe, minimo, peso massimo e supplementi
 * da Impostazioni globali > Negozio (perladetersivi_negozio_regole()).
 *
 * Argomenti: dati dell'azienda da perladetersivi_azienda().
 *
 * @package perladetersivi
 */

$perladetersivi_a      = $args;
$perladetersivi_regole = function_exists( 'perladetersivi_negozio_regole' ) ? perladetersivi_negozio_regole() : null;
$perladetersivi_euro   = static function ( $value ) {
	return number_format_i18n( (float) $value, 2 ) . ' €';
};
$perladetersivi_kg     = static function ( $value ) {
	return number_format_i18n( (float) $value, floor( $value ) == $value ? 0 : 1 ) . ' kg'; // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual
};
?>
<p>Spediamo in tutta Italia, direttamente dal nostro stabilimento di Giffoni Valle Piana. Il costo della spedizione dipende dal peso dell’ordine e lo vedi sempre nel carrello, prima di pagare.</p>

<h2>Quanto costa la spedizione</h2>
<?php if ( $perladetersivi_regole && $perladetersivi_regole['tariffe'] ) : ?>
	<table>
		<thead>
			<tr><th>Peso dell’ordine</th><th>Spedizione</th></tr>
		</thead>
		<tbody>
			<?php foreach ( $perladetersivi_regole['tariffe'] as $perladetersivi_tariffa ) : ?>
				<tr><td>fino a <?php echo esc_html( $perladetersivi_kg( $perladetersivi_tariffa[0] ) ); ?></td><td><?php echo esc_html( $perladetersivi_euro( $perladetersivi_tariffa[1] ) ); ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p>Il peso è la somma dei prodotti nel carrello: come riferimento, un flacone da 1 litro pesa circa 1 kg.</p>
<?php else : ?>
	<p>Il costo dipende dal peso dei prodotti e viene calcolato nel carrello.</p>
<?php endif; ?>

<?php if ( $perladetersivi_regole && ( $perladetersivi_regole['isole'] > 0 || $perladetersivi_regole['disagiati'] > 0 ) ) : ?>
	<h3>Isole e località disagiate</h3>
	<p>
		<?php if ( $perladetersivi_regole['isole'] > 0 ) : ?>
			Per le consegne in Sicilia e in Sardegna si aggiunge un supplemento di <strong><?php echo esc_html( $perladetersivi_euro( $perladetersivi_regole['isole'] ) ); ?></strong>.
		<?php endif; ?>
		<?php if ( $perladetersivi_regole['disagiati'] > 0 && $perladetersivi_regole['cap_disagiati'] ) : ?>
			Alcune località considerate disagiate dal corriere hanno un supplemento di <strong><?php echo esc_html( $perladetersivi_euro( $perladetersivi_regole['disagiati'] ) ); ?></strong>.
		<?php endif; ?>
		Il supplemento compare come riga a parte nel carrello, appena inserisci il CAP di consegna.
	</p>
<?php endif; ?>

<?php if ( $perladetersivi_regole && ( $perladetersivi_regole['minimo'] > 0 || $perladetersivi_regole['peso_max'] > 0 ) ) : ?>
	<h2>Quantità minima e peso massimo</h2>
	<ul>
		<?php if ( $perladetersivi_regole['minimo'] > 0 ) : ?>
			<li>Ogni ordine deve contenere almeno <strong><?php echo esc_html( $perladetersivi_regole['minimo'] ); ?> pezzi</strong>, anche diversi tra loro<?php echo $perladetersivi_regole['kit_minimo'] ? esc_html( ': un kit basta da solo' ) : ''; ?>.</li>
		<?php endif; ?>
		<?php if ( $perladetersivi_regole['peso_max'] > 0 ) : ?>
			<li>Un ordine può pesare al massimo <strong><?php echo esc_html( $perladetersivi_kg( $perladetersivi_regole['peso_max'] ) ); ?></strong>. Per quantità più grandi scrivici a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_regole['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_regole['email'] ) ); ?></a>: ti prepariamo una spedizione su misura.</li>
		<?php endif; ?>
	</ul>
	<p>Se il carrello non rispetta questi limiti te lo segnaliamo subito, e il bottone per andare alla cassa resta disattivato finché non li sistemi.</p>
<?php endif; ?>

<?php if ( ! $perladetersivi_regole || $perladetersivi_regole['kit_fissa'] ) : ?>
	<h2>I kit</h2>
	<p>Se nel carrello c’è un solo kit e nient’altro, paghi la spedizione fissa indicata nella scheda del kit. Se aggiungi altri prodotti, la spedizione si calcola a peso su tutto l’ordine.</p>
<?php endif; ?>

<h2>Tempi di consegna</h2>
<p>Prepariamo il pacco entro 1-2 giorni lavorativi dall’ordine. Il corriere consegna di solito in 2-4 giorni lavorativi; per le isole e le località disagiate può servire qualche giorno in più. Gli ordini del sabato, della domenica e dei festivi partono dal primo giorno lavorativo successivo.</p>
<p>Quando il pacco parte ti mandiamo un’email. Puoi controllare lo stato dei tuoi ordini anche nel tuo <a href="<?php echo esc_url( perladetersivi_url( '/mio-account/' ) ); ?>">account</a>.</p>

<h2>Alla consegna</h2>
<p>Controlla che il pacco sia integro. Se è danneggiato o bagnato accettalo “con riserva”, indicandolo al corriere, e scrivici entro 8 giorni a <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>"><?php echo esc_html( antispambot( $perladetersivi_a['email'] ) ); ?></a> con qualche foto: ti rispediamo i prodotti o ti rimborsiamo. I dettagli sono nelle <a href="<?php echo esc_url( perladetersivi_url( '/condizioni-di-vendita/' ) ); ?>">Condizioni di vendita</a>.</p>
<p>Hai cambiato idea? Puoi recedere dall’acquisto entro 14 giorni dalla consegna: trovi come fare nella pagina <a href="<?php echo esc_url( perladetersivi_url( '/recesso/' ) ); ?>">Recesso</a>.</p>

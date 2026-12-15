<?php
/**
 * Pagina di testo: intestazione, testo dell'editor della pagina (vuoto: testo di partenza del tema
 * in template-parts/testi/) ed eventuale modulo di richiesta.
 *
 * Argomenti: testo (nome del file in template-parts/testi/), aggiornato (data del testo di partenza, Y-m-d),
 * modulo (tipo in perladetersivi_moduli()).
 *
 * @package perladetersivi
 */

$perladetersivi_editor = trim( get_post_field( 'post_content', get_the_ID() ) );
$perladetersivi_testo  = $args['testo'] ?? '';
$perladetersivi_lingua = substr( determine_locale(), 0, 2 );
if ( $perladetersivi_testo && 'it' !== $perladetersivi_lingua && locate_template( 'template-parts/testi/' . $perladetersivi_testo . '-' . $perladetersivi_lingua . '.php' ) ) {
	$perladetersivi_testo .= '-' . $perladetersivi_lingua;
}
?>
<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="testo">
	<div class="scent-layer" data-scent-layer aria-hidden="true"></div>
	<?php
	get_template_part(
		'template-parts/components/pagina-testata',
		null,
		array(
			/* translators: %s: data dell'ultima modifica */
			'sotto' => sprintf( __( 'Ultimo aggiornamento: %s', 'perladetersivi' ), $perladetersivi_editor ? get_the_modified_date() : wp_date( get_option( 'date_format' ), strtotime( ( $args['aggiornato'] ?? '' ) . ' 12:00' ) ) ),
		)
	);
	?>
	<section class="relative -mt-8 pb-24 sm:pb-28">
		<div class="wrap relative z-10">
			<article class="mx-auto max-w-[52rem] rounded-[2rem] bg-white px-6 py-10 shadow-[0_30px_60px_-40px_rgba(13,22,64,.35)] sm:px-12 sm:py-14">
				<div class="prose prose-perladetersivi max-w-none prose-headings:font-semibold prose-h2:mt-12 prose-h2:text-2xl prose-h3:text-lg prose-a:decoration-navy-800/30 hover:prose-a:text-perla-red">
					<?php
					if ( $perladetersivi_editor ) {
						the_content();
					} elseif ( $perladetersivi_testo ) {
						get_template_part( 'template-parts/testi/' . $perladetersivi_testo, null, perladetersivi_azienda() );
					}
					?>
				</div>
				<?php if ( ! empty( $args['modulo'] ) ) : ?>
					<?php get_template_part( 'template-parts/components/richiesta-form', null, array( 'tipo' => $args['modulo'] ) ); ?>
				<?php endif; ?>
			</article>
		</div>
	</section>
</div>

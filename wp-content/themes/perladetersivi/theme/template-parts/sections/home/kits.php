<?php
/**
 * Home: i kit (prodotti della categoria Kit), carosello a scorrimento fino a 1024px,
 * griglia da 1024px. Senza kit la sezione non viene stampata.
 *
 * @package perladetersivi
 */

$perladetersivi_kits = function_exists( 'perladetersivi_kits' ) ? perladetersivi_kits() : array();
if ( ! $perladetersivi_kits ) {
	return;
}
?>
<section id="kit" class="relative pt-16 pb-24 sm:pb-32 lg:pt-24">
	<div class="wrap relative z-10">
		<div class="flex flex-wrap items-end justify-between gap-6">
			<div class="max-w-[40rem]">
				<p class="cat-pill"><?php echo wp_kses_post( $args['etichetta'] ); ?></p>
				<h2 class="h-catalogo mt-5 text-[clamp(2.4rem,5vw,4rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
				<?php if ( '' !== $args['testo'] ) : ?>
					<p class="mt-5 text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>
				<?php endif; ?>
			</div>
			<a href="<?php echo esc_url( perladetersivi_url( $args['cta_link'] ) ); ?>" class="link-arrow"><?php echo esc_html( $args['cta_label'] ); ?></a>
		</div>
		<ul class="kit-track">
			<?php
			foreach ( $perladetersivi_kits as $perladetersivi_kit_product ) {
				get_template_part( 'template-parts/components/kit-card', null, array( 'product' => $perladetersivi_kit_product ) );
			}
			?>
		</ul>
	</div>
</section>

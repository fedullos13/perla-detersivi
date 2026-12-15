<?php
/**
 * Home: i più amati. Prodotti WooCommerce in evidenza (fino a 4); senza prodotti, le card del mockup.
 *
 * @package perladetersivi
 */

$perladetersivi_cards = array();

if ( function_exists( 'wc_get_products' ) ) {
	$perladetersivi_products = wc_get_products(
		array(
			'status'   => 'publish',
			'featured' => true,
			'limit'    => 4,
		)
	);

	foreach ( $perladetersivi_products as $perladetersivi_product ) {
		$perladetersivi_cards[] = perladetersivi_card_args( $perladetersivi_product );
	}
}

if ( ! $perladetersivi_cards ) {
	$perladetersivi_cards = array(
		array( __( 'Detersivo Lavatrice Igienizzante Classico', 'perladetersivi' ), __( 'Lavatrice', 'perladetersivi' ), 'lavatrice-classico-flacone.webp', __( 'Perla Lavatrice Igienizzante Classico', 'perladetersivi' ), __( 'Best seller', 'perladetersivi' ), '' ),
		array( __( 'Detersivo Lavatrice Fior di Loto', 'perladetersivi' ), __( 'Lavatrice', 'perladetersivi' ), 'lavatrice-fior-di-loto.webp', __( 'Perla Lavatrice Igienizzante Fior di Loto', 'perladetersivi' ), __( 'Profumo che dura', 'perladetersivi' ), '' ),
		array( __( 'Ammorbidente Magico Fior di Loto', 'perladetersivi' ), __( 'Ammorbidenti', 'perladetersivi' ), 'amm-magico-fior-di-loto.webp', __( 'Ammorbidente Perla Magico Fior di Loto', 'perladetersivi' ), __( 'Più amato', 'perladetersivi' ), '2,10' ),
		array( __( 'Detersivo Lavatrice Tropical', 'perladetersivi' ), __( 'Lavatrice', 'perladetersivi' ), 'lavatrice-tropical.webp', __( 'Perla Lavatrice Igienizzante Tropical', 'perladetersivi' ), '', '' ),
	);
	$perladetersivi_cards = array_map(
		static function ( $card ) {
			return array(
				'nome'    => $card[0],
				'link'    => '#',
				'cat'     => $card[1],
				'prezzo'  => $card[5],
				'img'     => array(
					'src' => $card[2],
					'alt' => $card[3],
				),
				'sticker' => $card[4],
				'product' => null,
			);
		},
		$perladetersivi_cards
	);
}

?>
<section id="piu-amati" class="relative py-24 sm:py-32">
	<div class="wrap relative z-10">
		<div class="flex flex-wrap items-end justify-between gap-5">
			<h2 class="h-catalogo text-[clamp(2.6rem,6vw,4.75rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
			<a href="<?php echo esc_url( perladetersivi_url( $args['link'] ) ); ?>" class="link-arrow"><?php echo esc_html( $args['link_label'] ); ?></a>
		</div>
		<ul class="mt-12 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4 lg:gap-6">
			<?php
			foreach ( $perladetersivi_cards as $perladetersivi_card ) {
				get_template_part( 'template-parts/components/prodotto-card', null, $perladetersivi_card );
			}
			?>
		</ul>
	</div>
</section>

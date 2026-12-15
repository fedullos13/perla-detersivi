<?php
/**
 * Home: Perla, la mascotte, con due valori per lato.
 *
 * @package perladetersivi
 */

$perladetersivi_lati = array(
	array( 1, 2, 'order-2 mt-10 grid gap-10 pb-16 text-center sm:grid-cols-2 lg:order-1 lg:mt-0 lg:grid-cols-1 lg:gap-14 lg:self-center lg:pb-0', 'lg:text-right' ),
	array( 3, 4, 'order-3 grid gap-10 pb-20 text-center sm:grid-cols-2 lg:grid-cols-1 lg:gap-14 lg:self-center lg:pb-0', 'lg:text-left' ),
);

$perladetersivi_valori = static function ( $lato ) use ( $args ) {
	?>
	<div class="<?php echo esc_attr( $lato[2] ); ?>">
		<?php foreach ( array( $lato[0], $lato[1] ) as $perladetersivi_n ) : ?>
			<div class="perla-val <?php echo esc_attr( $lato[3] ); ?>" data-reveal>
				<h3 class="perla-val-title"><?php echo wp_kses_post( $args[ $perladetersivi_n ]['titolo'] ); ?></h3>
				<p class="perla-val-text"><?php echo wp_kses_post( $args[ $perladetersivi_n ]['testo'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
};
?>
<section id="perla" class="relative overflow-hidden bg-white pt-32 pb-16 sm:pt-40 lg:pb-24" aria-labelledby="perla-title">
	<div class="wrap relative z-10 text-center">
		<p class="perla-val-title text-perla-red" data-reveal><?php echo wp_kses_post( $args['sopratitolo'] ); ?></p>
		<h2 id="perla-title" class="h-catalogo mt-3 text-[clamp(2.4rem,5vw,4rem)] font-semibold text-navy-800" data-reveal><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
	</div>
	<div class="wrap relative z-10 mt-16 grid items-end gap-x-12 lg:mt-20 lg:grid-cols-[1fr_minmax(0,22rem)_1fr]">
		<?php $perladetersivi_valori( $perladetersivi_lati[0] ); ?>
		<div class="relative order-1 mx-auto w-[min(68%,18rem)] lg:order-2 lg:w-full">
			<span class="bubble bubble-bob absolute top-[8%] -left-[6%] size-12" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute top-[2%] -right-[4%] size-8" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute right-[2%] bottom-[34%] size-14" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute bottom-[22%] left-[4%] size-6" aria-hidden="true"></span>
			<div class="perla-floor" aria-hidden="true"></div>
			<?php
			perladetersivi_img(
				array_merge(
					$args['immagine'],
					array(
						'alt'   => $args['immagine_alt'],
						'class' => 'relative w-full',
						'attrs' => array( 'data-perla-mascot' => '1' ),
					)
				)
			);
			?>
		</div>
		<?php $perladetersivi_valori( $perladetersivi_lati[1] ); ?>
	</div>
</section>

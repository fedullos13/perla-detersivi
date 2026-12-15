<?php
/**
 * Home: Scuola del Pulito (tre card) + community "Fatine del Pulito" con iscrizione.
 *
 * @package perladetersivi
 */

$perladetersivi_card_style = array(
	array( 'bg-lav', '[--c:#8fb0ff]', 'text-white/90', 'play', 'ml-1 size-6', array() ),
	array( 'bg-amm', '[--c:#ffc0db]', 'text-white', 'question', 'size-6', array() ),
	array( 'bg-forest', '[--c:#a6e0b4]', 'text-white/90', 'scia', 'size-6', array( 'stroke-width' => '1.8' ) ),
);
$perladetersivi_c          = $args['community'];
?>
<section id="scuola" class="relative py-24 sm:py-32">
	<div class="wrap relative z-10">
		<div class="grid items-center gap-10 lg:grid-cols-[auto_1fr] lg:gap-16">
			<div class="relative mx-auto w-[13rem] sm:w-[15rem]">
				<?php
				perladetersivi_img(
					array_merge(
						$args['immagine'],
						array(
							'alt'   => $args['immagine_alt'],
							'class' => 'w-full',
							'attrs' => array( 'data-mascot' => '1' ),
						)
					)
				);
				?>
				<p class="absolute -top-4 -right-6 rotate-3 rounded-3xl rounded-bl-md bg-perla-red px-4 py-2.5 font-display text-lg font-bold text-white shadow-lg sm:-right-16"><?php echo wp_kses_post( $args['fumetto'] ); ?></p>
			</div>
			<div>
				<h2 class="h-catalogo text-[clamp(2.6rem,6vw,4.75rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
				<p class="mt-5 max-w-[38rem] text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>
			</div>
		</div>

		<ul class="mt-14 grid gap-5 md:grid-cols-3">
			<?php foreach ( $perladetersivi_card_style as $perladetersivi_n => $perladetersivi_style ) : ?>
				<?php $perladetersivi_card = $args[ $perladetersivi_n + 1 ]; ?>
				<li>
					<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_card['link'] ) ); ?>" class="group relative flex h-full min-h-[22rem] flex-col justify-end overflow-hidden rounded-[2rem] p-7 text-white <?php echo esc_attr( $perladetersivi_style[0] ); ?>">
						<span class="pearl absolute -top-10 -right-10 size-48 opacity-40 transition-transform duration-700 ease-(--ease-out-expo) group-hover:scale-110 <?php echo esc_attr( $perladetersivi_style[1] ); ?>" aria-hidden="true"></span>
						<span class="absolute top-7 left-7 grid size-14 place-items-center rounded-full bg-white/20 backdrop-blur transition-transform group-hover:scale-110"><?php echo perladetersivi_icon( $perladetersivi_style[3], $perladetersivi_style[4], $perladetersivi_style[5] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<p class="text-sm font-semibold <?php echo esc_attr( $perladetersivi_style[2] ); ?>"><?php echo wp_kses_post( $perladetersivi_card['sopratitolo'] ); ?></p>
						<h3 class="mt-2 text-3xl font-semibold"><?php echo wp_kses_post( $perladetersivi_card['titolo'] ); ?></h3>
						<p class="mt-3 text-white"><?php echo wp_kses_post( $perladetersivi_card['testo'] ); ?></p>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php get_template_part( 'template-parts/components/fatine', null, array_merge( $perladetersivi_c, array( 'classe' => 'mt-24' ) ) ); ?>
	</div>
</section>

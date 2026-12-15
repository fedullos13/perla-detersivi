<?php
/**
 * Home: Ricevilo a casa (abbonamento). Frequenza e copy da fornire.
 *
 * @package perladetersivi
 */

$perladetersivi_tbd_light = '!bg-white/20 !text-white';
?>
<section id="abbonamento" class="relative pb-24 sm:pb-32">
	<div class="wrap relative z-10">
		<div class="relative overflow-hidden rounded-[var(--radius-blob)] bg-perla-red px-7 py-12 text-white sm:px-12 sm:py-16 lg:px-16">
			<span class="pearl absolute -bottom-40 -left-24 size-80 opacity-25 [--c:#ffa6d4]" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute top-[8%] right-[5%] size-20 max-sm:hidden" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute top-[48%] right-[2%] size-9 max-sm:hidden" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute right-[44%] bottom-[6%] size-14 max-sm:hidden" aria-hidden="true"></span>
			<div class="relative grid gap-10 lg:grid-cols-[1fr_1.2fr] lg:items-center">
				<div>
					<h2 class="h-catalogo text-[clamp(2.4rem,5vw,4rem)] font-semibold"><?php echo wp_kses_post( $args['titolo'] ); ?> <?php perladetersivi_tbd( $args['frequenza'], '[FREQUENZA]', $perladetersivi_tbd_light ); ?></h2>
					<p class="mt-4 max-w-[28rem] text-lg text-white/90"><?php perladetersivi_tbd( $args['testo'], '[Copy abbonamento da Ilaria]', $perladetersivi_tbd_light ); ?></p>
				</div>
				<ol class="grid gap-4 sm:grid-cols-3">
					<?php foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) : ?>
						<li class="rounded-3xl bg-navy-950/15 p-5 ring-1 ring-white/25"><span class="font-display text-3xl font-semibold text-white/90"><?php echo (int) $perladetersivi_n; ?></span><p class="mt-2 font-semibold"><?php echo wp_kses_post( $args[ $perladetersivi_n ] ); ?></p></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<a href="<?php echo esc_url( perladetersivi_url( $args['cta_link'] ) ); ?>" class="btn relative mt-10 bg-white text-perla-red hover:bg-navy-900 hover:text-white"><?php echo esc_html( $args['cta_label'] ); ?></a>
		</div>
	</div>
</section>

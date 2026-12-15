<?php
/**
 * Home: meno tempo a pulire (tre punti).
 *
 * @package perladetersivi
 */

$perladetersivi_perle = array( '[--c:var(--color-lav)]', '[--c:var(--color-amm)]', '[--c:#7C4FD0]' );
?>
<section id="tempo" class="relative py-24 sm:py-32">
	<div class="wrap relative z-10 grid gap-14 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
		<div>
			<h2 class="h-catalogo text-[clamp(2.4rem,5vw,4rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
			<p class="mt-6 max-w-[34rem] text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>
		</div>

		<div class="self-center">
			<ol class="space-y-6">
				<?php foreach ( $perladetersivi_perle as $perladetersivi_n => $perladetersivi_perla ) : ?>
					<li class="grid grid-cols-[auto_1fr] gap-4">
						<span class="pearl mt-1 size-5 <?php echo esc_attr( $perladetersivi_perla ); ?>" aria-hidden="true"></span>
						<div><h3 class="text-xl font-bold"><?php echo wp_kses_post( $args[ $perladetersivi_n + 1 ]['titolo'] ); ?></h3><p class="mt-1 text-ink-soft"><?php echo wp_kses_post( $args[ $perladetersivi_n + 1 ]['testo'] ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

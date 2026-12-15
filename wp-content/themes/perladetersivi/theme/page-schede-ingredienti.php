<?php
/**
 * Schede ingredienti (/schede-ingredienti/): un blocco per categoria, ogni voce apre il PDF.
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c = perladetersivi_contenuto( 'schede', perladetersivi_contenuti_schede() );
?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="testo">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>
		<?php get_template_part( 'template-parts/components/pagina-testata', null, array( 'titolo' => $perladetersivi_c['testata']['titolo'] ) ); ?>

		<section class="relative pt-14 pb-24 sm:pt-20 sm:pb-32">
			<div class="wrap relative z-10">
				<p class="max-w-[40rem] text-lg text-ink-soft"><?php perladetersivi_tbd( $perladetersivi_c['testata']['intro'], '[Testo introduttivo di Ilaria]' ); ?></p>
				<div class="mt-12 grid gap-6 md:grid-cols-2">
					<?php foreach ( perladetersivi_schede() as $perladetersivi_cat => $perladetersivi_voci ) : ?>
						<section class="rounded-[2rem] bg-white p-7 ring-1 ring-navy-800/[0.06] sm:p-9" aria-label="<?php echo esc_attr( $perladetersivi_cat ); ?>">
							<h2 class="font-display text-2xl font-bold text-navy-800"><?php echo esc_html( $perladetersivi_cat ); ?></h2>
							<ul class="mt-5 divide-y divide-navy-800/10">
								<?php foreach ( $perladetersivi_voci as $perladetersivi_voce ) : ?>
									<li>
										<a href="<?php echo esc_url( perladetersivi_scheda_url( $perladetersivi_voce[1] ) ); ?>" class="group flex items-center gap-4 py-3.5 font-semibold text-ink transition-colors hover:text-perla-red" target="_blank" rel="noopener">
											<span class="grid size-10 shrink-0 place-items-center rounded-full bg-pearl-200 text-navy-800 transition-colors group-hover:bg-perla-red group-hover:text-white"><?php echo perladetersivi_icon( 'scheda', 'size-5', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
											<span class="flex-1"><?php echo esc_html( $perladetersivi_voce[0] ); ?></span>
											<span class="text-xs font-bold tracking-wider text-ink-soft uppercase">PDF<span class="sr-only"> <?php esc_html_e( '(si apre in una nuova scheda)', 'perladetersivi' ); ?></span></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	</div>

<?php
get_footer();

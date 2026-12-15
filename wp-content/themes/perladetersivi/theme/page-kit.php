<?php
/**
 * Kit & Novità (/kit/): novità Incanto Stellato e i kit (categoria Kit).
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c    = perladetersivi_contenuto( 'kit', perladetersivi_contenuti_kit() );
$perladetersivi_kits = function_exists( 'perladetersivi_kits' ) ? perladetersivi_kits() : array();
$perladetersivi_nov  = $perladetersivi_c['novita'];
?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="kit">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>
		<?php get_template_part( 'template-parts/components/pagina-testata', null, array( 'titolo' => $perladetersivi_c['testata']['titolo'] ) ); ?>

		<section class="relative py-20 sm:py-28" aria-labelledby="kit-novita">
			<div class="wrap relative z-10 grid items-center gap-12 lg:grid-cols-[1.25fr_1fr] lg:gap-20">
				<div class="overflow-hidden rounded-(--radius-blob) bg-white" data-reveal>
					<?php
					perladetersivi_img(
						array_merge(
							$perladetersivi_nov['immagine'],
							array(
								'alt'   => $perladetersivi_nov['immagine_alt'],
								'class' => 'block h-auto w-full',
							)
						)
					);
					?>
				</div>
				<div>
					<p class="cat-pill"><?php echo wp_kses_post( $perladetersivi_nov['etichetta'] ); ?></p>
					<h2 id="kit-novita" class="h-catalogo mt-5 text-[clamp(2.4rem,5vw,4rem)] leading-[0.95] font-semibold text-navy-800" data-split><?php echo wp_kses_post( $perladetersivi_nov['titolo'] ); ?></h2>
					<p class="mt-5 max-w-[34rem] text-lg text-ink-soft" data-reveal><?php perladetersivi_tbd( $perladetersivi_nov['testo'], '[Testo novità da Ilaria]' ); ?></p>
					<div class="mt-8 flex flex-wrap gap-3" data-reveal>
						<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_nov['cta_1_link'] ) ); ?>" class="btn btn-red"><?php echo esc_html( $perladetersivi_nov['cta_1_label'] ); ?></a>
						<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_nov['cta_2_link'] ) ); ?>" class="btn btn-ghost"><?php echo esc_html( $perladetersivi_nov['cta_2_label'] ); ?></a>
					</div>
				</div>
			</div>
		</section>

		<section class="relative pb-24 sm:pb-32" aria-labelledby="kit-elenco">
			<div class="wrap relative z-10">
				<h2 id="kit-elenco" class="h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800" data-split><?php echo wp_kses_post( $perladetersivi_c['kit']['titolo'] ); ?></h2>
				<?php if ( '' !== $perladetersivi_c['kit']['testo'] ) : ?>
					<p class="mt-4 max-w-[36rem] text-lg text-ink-soft" data-reveal><?php echo wp_kses_post( $perladetersivi_c['kit']['testo'] ); ?></p>
				<?php endif; ?>
				<?php if ( $perladetersivi_kits ) : ?>
					<ul class="kit-track">
						<?php
						foreach ( $perladetersivi_kits as $perladetersivi_kit_product ) {
							get_template_part( 'template-parts/components/kit-card', null, array( 'product' => $perladetersivi_kit_product ) );
						}
						?>
					</ul>
				<?php else : ?>
					<p class="mt-10"><span class="tbd">[I kit compaiono qui quando esistono i prodotti della categoria Kit]</span></p>
				<?php endif; ?>
			</div>
		</section>
	</div>

<?php
get_footer();

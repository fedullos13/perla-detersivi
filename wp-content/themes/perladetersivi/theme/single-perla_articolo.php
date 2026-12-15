<?php
/**
 * Articolo della Scuola del Pulito (/scuola/<slug>/): format, titolo, video o immagine,
 * testo, prodotti usati, 3 correlati, community.
 *
 * @package perladetersivi
 */

get_header();

while ( have_posts() ) :
	the_post();

	$perladetersivi_id       = get_the_ID();
	$perladetersivi_formati  = perladetersivi_scuola_termini_di( $perladetersivi_id, 'perla_format' );
	$perladetersivi_video    = perladetersivi_scuola_video( perladetersivi_field( 'art_video', '', $perladetersivi_id ) );
	$perladetersivi_prodotti = array();
	if ( function_exists( 'wc_get_product' ) ) {
		foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) {
			$perladetersivi_p = wc_get_product( (int) perladetersivi_field( 'art_prodotto_' . $perladetersivi_n, 0, $perladetersivi_id ) );
			if ( $perladetersivi_p && $perladetersivi_p->is_visible() ) {
				$perladetersivi_prodotti[] = $perladetersivi_p;
			}
		}
	}
	$perladetersivi_correlati = perladetersivi_scuola_correlati( $perladetersivi_id );
	$perladetersivi_home      = perladetersivi_contenuto( 'home', perladetersivi_contenuti_home(), (int) get_option( 'page_on_front' ) );
	$perladetersivi_h2        = 'h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800';
	?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="scuola">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>

		<article class="relative pt-10 pb-24 sm:pt-14 sm:pb-32">
			<div class="wrap relative z-10">
				<nav aria-label="<?php esc_attr_e( 'Percorso', 'perladetersivi' ); ?>" class="text-sm text-ink-soft">
					<ol class="flex flex-wrap items-center gap-2">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-perla-red"><?php esc_html_e( 'Home', 'perladetersivi' ); ?></a></li>
						<li aria-hidden="true">/</li>
						<li><a href="<?php echo esc_url( perladetersivi_url( '/scuola-del-pulito/' ) ); ?>" class="hover:text-perla-red"><?php esc_html_e( 'Scuola del Pulito', 'perladetersivi' ); ?></a></li>
					</ol>
				</nav>

				<div class="mt-8 grid gap-12 lg:grid-cols-[minmax(0,26rem)_1fr] lg:gap-20">
					<div class="lg:self-start" data-pin data-pin-top="16">
						<?php if ( $perladetersivi_video ) : ?>
							<div class="aspect-[9/16] w-full overflow-hidden rounded-(--radius-blob) bg-navy-950 [&_iframe]:size-full"><?php echo $perladetersivi_video; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php else : ?>
							<?php
							perladetersivi_img(
								array(
									'url'     => get_post_thumbnail_id(),
									'alt'     => '',
									'class'   => 'aspect-[4/3] w-full rounded-(--radius-blob) object-cover lg:aspect-[4/5]',
									'loading' => 'eager',
									'attrs'   => array( 'fetchpriority' => 'high' ),
								)
							);
							?>
						<?php endif; ?>
					</div>

					<div>
						<?php if ( $perladetersivi_formati ) : ?>
							<p class="cat-pill" data-reveal><?php echo esc_html( $perladetersivi_formati[0]->name ); ?></p>
						<?php endif; ?>
						<h1 class="h-catalogo mt-5 text-[clamp(2.4rem,5vw,4rem)] leading-[0.95] font-semibold text-navy-800" data-split><?php the_title(); ?></h1>
						<div class="prose prose-perladetersivi mt-8 max-w-none text-lg" data-reveal><?php the_content(); ?></div>

						<?php if ( $perladetersivi_prodotti ) : ?>
							<section class="mt-14 rounded-(--radius-blob) bg-white p-6 sm:p-8" aria-labelledby="art-prodotti">
								<h2 id="art-prodotti" class="font-display text-2xl font-bold text-navy-800"><?php esc_html_e( 'Prodotti usati', 'perladetersivi' ); ?></h2>
								<ul class="mt-6 grid gap-x-5 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
									<?php
									foreach ( $perladetersivi_prodotti as $perladetersivi_p ) {
										get_template_part( 'template-parts/components/prodotto-card', null, perladetersivi_card_args( $perladetersivi_p ) );
									}
									?>
								</ul>
							</section>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</article>

		<?php if ( $perladetersivi_correlati ) : ?>
			<section class="relative pb-24 sm:pb-32" aria-labelledby="art-correlati">
				<div class="wrap relative z-10">
					<div class="flex flex-wrap items-end justify-between gap-5">
						<h2 id="art-correlati" class="<?php echo esc_attr( $perladetersivi_h2 ); ?>"><?php esc_html_e( 'Leggi anche', 'perladetersivi' ); ?></h2>
						<a href="<?php echo esc_url( perladetersivi_url( '/scuola-del-pulito/' ) ); ?>" class="link-arrow"><?php esc_html_e( 'Tutti gli articoli', 'perladetersivi' ); ?></a>
					</div>
					<ul class="mt-10 grid gap-6 md:grid-cols-3">
						<?php
						foreach ( $perladetersivi_correlati as $perladetersivi_post ) {
							get_template_part( 'template-parts/components/articolo-card', null, array( 'post' => $perladetersivi_post ) );
						}
						?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<section class="relative pb-24 sm:pb-32">
			<div class="wrap relative z-10">
				<?php get_template_part( 'template-parts/components/fatine', null, $perladetersivi_home['scuola']['community'] ); ?>
			</div>
		</section>
	</div>
	<?php
endwhile;
get_footer();

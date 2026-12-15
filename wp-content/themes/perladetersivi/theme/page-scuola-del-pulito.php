<?php
/**
 * Scuola del Pulito (/scuola-del-pulito/): apertura con la mascotte, filtri Format e Argomento
 * (utils/scuola.js, senza ricaricare), griglia degli articoli, community.
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c        = perladetersivi_contenuto( 'scuola', perladetersivi_contenuti_scuola() );
$perladetersivi_a        = $perladetersivi_c['apertura'];
$perladetersivi_g        = $perladetersivi_c['griglia'];
$perladetersivi_articoli = perladetersivi_scuola_articoli();
$perladetersivi_home     = perladetersivi_contenuto( 'home', perladetersivi_contenuti_home(), (int) get_option( 'page_on_front' ) );
$perladetersivi_gruppi   = array(
	'format'    => array( 'perla_format', $perladetersivi_g['format_label'] ),
	'argomento' => array( 'perla_argomento', $perladetersivi_g['argomento_label'] ),
);
$perladetersivi_pill     = 'rounded-full bg-white px-4 py-2 text-sm font-semibold text-navy-800 ring-2 ring-navy-800/10 transition-[box-shadow,background-color,color] hover:ring-navy-800/40 aria-pressed:bg-navy-800 aria-pressed:text-white aria-pressed:ring-navy-800';
?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="scuola">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>

		<section class="relative pt-14 pb-16 sm:pt-20">
			<div class="wrap relative z-10 grid items-center gap-10 lg:grid-cols-[auto_1fr] lg:gap-16">
				<div class="relative mx-auto w-[11rem] sm:w-[13rem]">
					<?php
					perladetersivi_img(
						array_merge(
							$perladetersivi_a['immagine'],
							array(
								'alt'     => $perladetersivi_a['immagine_alt'],
								'class'   => 'w-full',
								'loading' => 'eager',
								'attrs'   => array( 'data-mascot' => '1' ),
							)
						)
					);
					?>
					<p class="absolute -top-4 -right-6 rotate-3 rounded-3xl rounded-bl-md bg-perla-red px-4 py-2.5 font-display text-lg font-bold text-white shadow-lg sm:-right-16"><?php echo wp_kses_post( $perladetersivi_a['fumetto'] ); ?></p>
				</div>
				<div>
					<h1 class="h-catalogo text-[clamp(2.6rem,6vw,4.75rem)] leading-[0.95] font-semibold text-navy-800" data-split><?php echo wp_kses_post( $perladetersivi_a['titolo'] ); ?></h1>
					<p class="mt-5 max-w-[38rem] text-lg text-ink-soft" data-reveal><?php perladetersivi_tbd( $perladetersivi_a['intro'], '[Introduzione da Ilaria]' ); ?></p>
				</div>
			</div>
		</section>

		<section class="relative pb-24 sm:pb-32" data-scuola aria-label="<?php esc_attr_e( 'Articoli', 'perladetersivi' ); ?>">
			<div class="wrap relative z-10">
				<div class="grid gap-5">
					<?php foreach ( $perladetersivi_gruppi as $perladetersivi_chiave => list( $perladetersivi_tax, $perladetersivi_label ) ) : ?>
						<?php
						$perladetersivi_terms = get_terms(
							array(
								'taxonomy'   => $perladetersivi_tax,
								'hide_empty' => false,
							)
						);
						$perladetersivi_terms = is_wp_error( $perladetersivi_terms ) ? array() : $perladetersivi_terms;
						$perladetersivi_ordine = array_keys( perladetersivi_scuola_termini()[ $perladetersivi_tax ] );
						usort(
							$perladetersivi_terms,
							static function ( $a, $b ) use ( $perladetersivi_ordine ) {
								$pa = array_search( $a->slug, $perladetersivi_ordine, true );
								$pb = array_search( $b->slug, $perladetersivi_ordine, true );
								return ( false === $pa ? 99 : $pa ) <=> ( false === $pb ? 99 : $pb );
							}
						);
						if ( ! $perladetersivi_terms ) {
							continue;
						}
						?>
						<div class="flex flex-wrap items-center gap-2" role="group" aria-label="<?php echo esc_attr( $perladetersivi_label ); ?>">
							<span class="mr-2 w-24 text-sm font-bold text-ink-soft"><?php echo esc_html( $perladetersivi_label ); ?></span>
							<button type="button" class="<?php echo esc_attr( $perladetersivi_pill ); ?>" data-filtro="<?php echo esc_attr( $perladetersivi_chiave ); ?>" data-valore="" aria-pressed="true"><?php echo esc_html( $perladetersivi_g['tutti_label'] ); ?></button>
							<?php foreach ( $perladetersivi_terms as $perladetersivi_term ) : ?>
								<button type="button" class="<?php echo esc_attr( $perladetersivi_pill ); ?>" data-filtro="<?php echo esc_attr( $perladetersivi_chiave ); ?>" data-valore="<?php echo esc_attr( $perladetersivi_term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $perladetersivi_term->name ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( $perladetersivi_articoli ) : ?>
					<ul class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
						<?php
						foreach ( $perladetersivi_articoli as $perladetersivi_post ) {
							get_template_part( 'template-parts/components/articolo-card', null, array( 'post' => $perladetersivi_post ) );
						}
						?>
					</ul>
				<?php endif; ?>
				<p class="mt-12 text-lg text-ink-soft" data-scuola-vuoto<?php echo $perladetersivi_articoli ? ' hidden' : ''; ?> role="status"><?php echo esc_html( $perladetersivi_g['vuoto'] ); ?></p>

				<?php get_template_part( 'template-parts/components/fatine', null, array_merge( $perladetersivi_home['scuola']['community'], array( 'classe' => 'mt-24' ) ) ); ?>
			</div>
		</section>
	</div>

<?php
get_footer();

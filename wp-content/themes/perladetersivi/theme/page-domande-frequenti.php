<?php
/**
 * Domande frequenti (/domande-frequenti/): tre gruppi di domande a fisarmonica, rimando ai Contatti.
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c     = perladetersivi_contenuto( 'faq', perladetersivi_contenuti_faq() );
$perladetersivi_aiuto = $perladetersivi_c['aiuto'];
?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="testo">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>
		<?php
		get_template_part(
			'template-parts/components/pagina-testata',
			null,
			array(
				'titolo' => $perladetersivi_c['testata']['titolo'],
				'sotto'  => $perladetersivi_c['testata']['sotto'],
			)
		);
		?>

		<section class="relative pt-14 pb-24 sm:pt-20 sm:pb-32">
			<div class="wrap relative z-10 max-w-[56rem]">
				<?php foreach ( array( 'ordini', 'spedizioni', 'prodotti' ) as $perladetersivi_gruppo ) : ?>
					<?php
					$perladetersivi_g  = $perladetersivi_c[ $perladetersivi_gruppo ];
					$perladetersivi_qa = array_filter(
						$perladetersivi_g,
						static function ( $item ) {
							return is_array( $item ) && '' !== trim( $item['domanda'] );
						}
					);
					if ( ! $perladetersivi_qa ) {
						continue;
					}
					?>
					<div class="mb-14 last:mb-0">
						<h2 class="h-catalogo text-[clamp(1.8rem,3.4vw,2.5rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $perladetersivi_g['titolo'] ); ?></h2>
						<div class="mt-6 space-y-3">
							<?php foreach ( $perladetersivi_qa as $perladetersivi_item ) : ?>
								<details class="faq group">
									<summary><?php echo wp_kses_post( $perladetersivi_item['domanda'] ); ?><?php echo perladetersivi_icon( 'plus', 'size-5 shrink-0 transition-transform duration-300 group-open:rotate-45', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
									<p class="faq-a [&_a]:underline [&_a]:decoration-navy-800/30 [&_a:hover]:text-perla-red"><?php echo wp_kses_post( $perladetersivi_item['risposta'] ); ?></p>
								</details>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="mt-16 rounded-[2rem] bg-catalogo p-8 text-center text-white sm:p-12">
					<h2 class="h-catalogo text-[clamp(1.8rem,3.4vw,2.5rem)] font-semibold"><?php echo wp_kses_post( $perladetersivi_aiuto['titolo'] ); ?></h2>
					<p class="mt-3 text-white/80"><?php echo wp_kses_post( $perladetersivi_aiuto['testo'] ); ?></p>
					<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_aiuto['cta_link'] ) ); ?>" class="btn btn-red mt-6"><?php echo esc_html( $perladetersivi_aiuto['cta_label'] ); ?></a>
				</div>
			</div>
		</section>
	</div>

<?php
get_footer();

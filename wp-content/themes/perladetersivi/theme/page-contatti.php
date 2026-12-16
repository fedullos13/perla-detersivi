<?php
/**
 * Contatti (/contatti/): recapiti dalle impostazioni globali, modulo `contatti`, rimando al B2B.
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c       = perladetersivi_contenuto( 'contatti', perladetersivi_contenuti_contatti() );
$perladetersivi_r       = $perladetersivi_c['recapiti'];
$perladetersivi_b2b     = $perladetersivi_c['b2b'];
$perladetersivi_azienda = perladetersivi_azienda();
$perladetersivi_ordini  = perladetersivi_globale( 'globale_ordini_email' );
$perladetersivi_voci    = array(
	array( 'mail', $perladetersivi_r['email_label'], antispambot( $perladetersivi_azienda['email'] ), 'mailto:' . $perladetersivi_azienda['email'] ),
	array( 'mail', $perladetersivi_r['ordini_label'], antispambot( $perladetersivi_ordini ), is_email( $perladetersivi_ordini ) ? 'mailto:' . $perladetersivi_ordini : '' ),
	array( 'telefono', $perladetersivi_r['tel_label'], $perladetersivi_azienda['telefono'], perladetersivi_globale( 'globale_footer_telefono_link' ) ),
	array( 'orario', $perladetersivi_r['orari_label'], $perladetersivi_r['orari'], '' ),
	array( 'luogo', $perladetersivi_r['sede_label'], $perladetersivi_azienda['indirizzo'], '' ),
);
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
			<div class="wrap relative z-10 grid items-start gap-10 lg:grid-cols-[1fr_1.35fr] lg:gap-14">
				<div>
					<h2 class="h-catalogo text-[clamp(2rem,4vw,3rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $perladetersivi_r['titolo'] ); ?></h2>
					<p class="mt-4 max-w-[32rem] text-lg text-ink-soft"><?php echo wp_kses_post( $perladetersivi_r['testo'] ); ?></p>

					<ul class="mt-10 grid gap-3">
						<?php foreach ( $perladetersivi_voci as $perladetersivi_voce ) : ?>
							<?php
							if ( '' === trim( (string) $perladetersivi_voce[2] ) ) {
								continue;
							}
							?>
							<li class="flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-navy-800/[0.06] sm:p-5">
								<span class="grid size-11 shrink-0 place-items-center rounded-full bg-pearl-200 text-navy-800"><?php echo perladetersivi_icon( $perladetersivi_voce[0], 'size-5', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div class="min-w-0">
									<p class="text-sm font-semibold text-ink-soft"><?php echo esc_html( $perladetersivi_voce[1] ); ?></p>
									<?php if ( $perladetersivi_voce[3] ) : ?>
										<a href="<?php echo esc_url( $perladetersivi_voce[3], array( 'mailto', 'tel' ) ); ?>" class="font-semibold break-words text-navy-800 transition-colors hover:text-perla-red"><?php echo esc_html( $perladetersivi_voce[2] ); ?></a>
									<?php else : ?>
										<p class="font-semibold text-navy-800"><?php echo esc_html( $perladetersivi_voce[2] ); ?></p>
									<?php endif; ?>
									<?php if ( 'luogo' === $perladetersivi_voce[0] ) : ?>
										<a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $perladetersivi_azienda['indirizzo'] ) ); ?>" class="cta-underline mt-2 inline-block text-sm font-semibold text-navy-800" target="_blank" rel="noopener"><?php echo esc_html( $perladetersivi_r['mappa_label'] ); ?><span class="sr-only"> <?php esc_html_e( '(si apre in una nuova scheda)', 'perladetersivi' ); ?></span></a>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>

					<div class="mt-6 rounded-[2rem] bg-catalogo p-7 text-white sm:p-8">
						<h2 class="text-2xl font-semibold"><?php echo wp_kses_post( $perladetersivi_b2b['titolo'] ); ?></h2>
						<p class="mt-2 text-white/80"><?php echo wp_kses_post( $perladetersivi_b2b['testo'] ); ?></p>
						<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_b2b['cta_link'] ) ); ?>" class="btn btn-red mt-5"><?php echo esc_html( $perladetersivi_b2b['cta_label'] ); ?></a>
					</div>
				</div>

				<div class="rounded-[2rem] bg-white p-7 ring-1 ring-navy-800/[0.06] sm:p-10">
					<?php
					get_template_part(
						'template-parts/components/richiesta-form',
						null,
						array(
							'tipo'   => 'contatti',
							'titolo' => $perladetersivi_c['modulo']['titolo'],
							'intro'  => $perladetersivi_c['modulo']['intro'],
							'class'  => '',
						)
					);
					?>
				</div>
			</div>
		</section>
	</div>

<?php
get_footer();

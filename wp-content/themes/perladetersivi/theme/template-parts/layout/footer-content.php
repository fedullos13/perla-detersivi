<?php
/**
 * Footer: logo, social, colonne di link (menu-2), recapiti, note legali, credits.
 *
 * @package perladetersivi
 */

$perladetersivi_social  = array(
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'whatsapp'  => 'WhatsApp',
	'tiktok'    => 'TikTok',
	'youtube'   => 'YouTube',
);
$perladetersivi_heading = 'font-sans text-sm font-bold tracking-[0.12em] text-white uppercase';
?>
<footer class="relative overflow-hidden bg-catalogo pt-20 text-white/80">
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<span class="bubble bubble-bob absolute top-10 right-[4%] size-16" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute top-28 right-[12%] size-7" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute bottom-24 left-[3%] size-12" aria-hidden="true"></span>
	</div>
	<div class="wrap relative z-10">
		<?php $perladetersivi_columns = perladetersivi_menu_footer(); ?>
		<div class="grid gap-12 lg:grid-cols-[1.3fr_repeat(var(--cols),1fr)]" style="--cols:<?php echo (int) count( $perladetersivi_columns ) + 1; ?>">
			<div>
				<?php
				perladetersivi_img(
					array(
						'src'     => 'logo-perla-pieno.webp',
						'setting' => 'globale_logo_pieno',
						'alt'     => 'Perla',
						'class'   => 'h-20 w-auto',
					)
				);
				?>
				<ul class="mt-6 -ml-1.5 flex items-center gap-3" aria-label="<?php esc_attr_e( 'Perla sui social', 'perladetersivi' ); ?>">
					<?php foreach ( $perladetersivi_social as $perladetersivi_key => $perladetersivi_name ) : ?>
						<?php
						$perladetersivi_href     = perladetersivi_globale( 'globale_social_' . $perladetersivi_key );
						$perladetersivi_external = '#' !== $perladetersivi_href;
						?>
						<li><a class="social-ico" href="<?php echo esc_url( perladetersivi_url( $perladetersivi_href ) ); ?>"<?php echo $perladetersivi_external ? ' target="_blank" rel="noopener"' : ''; ?> aria-label="<?php echo esc_attr( $perladetersivi_name ); ?>"><?php echo perladetersivi_icon( $perladetersivi_key, 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php foreach ( $perladetersivi_columns as $perladetersivi_column ) : ?>
				<nav aria-label="<?php echo esc_attr( $perladetersivi_column['title'] ); ?>">
					<h2 class="<?php echo esc_attr( $perladetersivi_heading ); ?>"><?php echo esc_html( $perladetersivi_column['title'] ); ?></h2>
					<ul class="mt-4 space-y-2.5">
						<?php foreach ( $perladetersivi_column['children'] as $perladetersivi_item ) : ?>
							<li><a class="hover:text-white" href="<?php echo esc_url( $perladetersivi_item['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_item['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endforeach; ?>
			<div>
				<h2 class="<?php echo esc_attr( $perladetersivi_heading ); ?>"><?php echo esc_html( perladetersivi_globale( 'globale_footer_azienda' ) ); ?></h2>
				<address class="mt-4 leading-relaxed not-italic">
					<?php echo wp_kses_post( perladetersivi_globale( 'globale_footer_indirizzo' ) ); ?><br>
					<a class="tabular hover:text-white" href="<?php echo esc_url( perladetersivi_globale( 'globale_footer_telefono_link' ), array( 'tel' ) ); ?>"><?php echo esc_html( perladetersivi_globale( 'globale_footer_telefono' ) ); ?></a> · <a class="hover:text-white" href="<?php echo esc_url( 'mailto:' . perladetersivi_globale( 'globale_footer_email' ) ); ?>"><?php echo esc_html( antispambot( perladetersivi_globale( 'globale_footer_email' ) ) ); ?></a><br>
					<?php echo esc_html( perladetersivi_globale( 'globale_footer_piva' ) ); ?>
				</address>
			</div>
		</div>
		<div class="mt-16 flex flex-col gap-4 border-t border-white/10 py-8 text-sm sm:flex-row sm:items-center sm:justify-between">
			<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . perladetersivi_globale( 'globale_footer_copyright' ) ); ?></p>
			<ul class="flex flex-wrap items-center gap-x-5 gap-y-2">
				<?php foreach ( array( 'privacy', 'cookie', 'condizioni', 'recesso', 'accessibilita' ) as $perladetersivi_legale ) : ?>
					<li><a class="hover:text-white" href="<?php echo esc_url( perladetersivi_url( perladetersivi_globale( 'globale_legali_' . $perladetersivi_legale . '_link' ) ) ); ?>"><?php echo esc_html( perladetersivi_globale( 'globale_legali_' . $perladetersivi_legale . '_label' ) ); ?></a></li>
				<?php endforeach; ?>
				<li><button type="button" class="cmplz-show-banner cursor-pointer hover:text-white" data-cookie-preferences><?php echo esc_html( perladetersivi_globale( 'globale_legali_consenso' ) ); ?></button></li>
				<li class="sm:ml-3"><a class="font-semibold text-white hover:text-white/70" href="<?php echo esc_url( perladetersivi_globale( 'globale_legali_credits_link' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( perladetersivi_globale( 'globale_legali_credits_label' ) ); ?></a></li>
			</ul>
		</div>
	</div>
</footer>

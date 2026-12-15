<?php
/**
 * Community "Diventa una Fatina del Pulito": iscrizione alla newsletter e 6 foto #fatinedelpulito
 * (Impostazioni globali > Community; senza foto, segnaposto [UGC]).
 *
 * Argomenti: titolo, testo, placeholder, cta, privacy, hashtag (testi della home: home_scuola_community_*),
 * classe (classi in più del contenitore).
 *
 * @package perladetersivi
 */

$perladetersivi_c = $args;
?>
<div id="community" class="<?php echo esc_attr( $args['classe'] ?? '' ); ?> relative overflow-hidden rounded-[var(--radius-blob)] bg-catalogo text-white">
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<span class="bubble bubble-bob absolute top-[6%] right-[4%] size-16 max-sm:hidden" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute bottom-[6%] left-[46%] size-10 max-sm:hidden" aria-hidden="true"></span>
	</div>
	<div class="grid lg:grid-cols-[1.1fr_1fr]">
		<div class="relative z-10 p-8 sm:p-12 lg:p-14">
			<h2 class="h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold"><?php echo wp_kses_post( $perladetersivi_c['titolo'] ); ?></h2>
			<p class="mt-5 max-w-[32rem] text-lg text-white/85"><?php echo wp_kses_post( $perladetersivi_c['testo'] ); ?></p>
			<form class="mt-8 max-w-[30rem]" id="richiesta-newsletter" novalidate data-newsletter data-msg-email="<?php esc_attr_e( 'Inserisci un indirizzo email valido.', 'perladetersivi' ); ?>" data-msg-privacy="<?php esc_attr_e( 'Per iscriverti serve il consenso alla privacy.', 'perladetersivi' ); ?>" <?php echo perladetersivi_form_attrs( 'newsletter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php perladetersivi_form_hidden( 'newsletter' ); ?>
				<div class="flex flex-col gap-3 sm:flex-row">
					<label for="nl-email" class="sr-only"><?php echo esc_html( $perladetersivi_c['placeholder'] ); ?></label>
					<input id="nl-email" type="email" name="email" autocomplete="email" required placeholder="<?php echo esc_attr( $perladetersivi_c['placeholder'] ); ?>" class="input flex-1 !border-white/30 !bg-royal-900/60 !text-white placeholder:!text-white/80 focus:!border-white" aria-describedby="nl-msg">
					<button type="submit" class="btn btn-red"><?php echo esc_html( $perladetersivi_c['cta'] ); ?></button>
				</div>
				<label class="mt-4 flex items-start gap-3 text-sm text-white/75">
					<input type="checkbox" name="privacy" required class="mt-0.5 size-4 shrink-0 accent-perla-red">
					<span class="[&_a]:underline [&_a:hover]:text-white"><?php echo wp_kses_post( $perladetersivi_c['privacy'] ); ?></span>
				</label>
				<p id="nl-msg" class="mt-3 min-h-6 text-sm font-semibold" role="status" aria-live="polite"><?php perladetersivi_form_messaggio( 'newsletter' ); ?></p>
			</form>
		</div>
		<div class="relative min-h-[20rem]">
			<ul class="absolute inset-0 grid grid-cols-3 grid-rows-2 gap-2 p-2 lg:p-3" aria-label="<?php esc_attr_e( 'Foto della community', 'perladetersivi' ); ?>">
				<?php
				foreach ( range( 1, 6 ) as $perladetersivi_n ) :
					$perladetersivi_foto = perladetersivi_setting( 'globale_ugc_' . $perladetersivi_n . '_immagine', '' );
					$perladetersivi_link = perladetersivi_setting( 'globale_ugc_' . $perladetersivi_n . '_link', '' );
					$perladetersivi_bg   = array( 'bg-white/10', 'bg-[#ffb3d1]/25', 'bg-lav/40' )[ $perladetersivi_n % 3 ];
					?>
					<li class="relative overflow-hidden rounded-2xl <?php echo esc_attr( $perladetersivi_bg ); ?>">
						<?php if ( $perladetersivi_foto ) : ?>
							<?php echo $perladetersivi_link ? '<a href="' . esc_url( $perladetersivi_link ) . '" target="_blank" rel="noopener" class="block size-full">' : ''; ?>
							<?php
							perladetersivi_img(
								array(
									'url'   => $perladetersivi_foto,
									/* translators: %d: numero */
									'alt'   => sprintf( __( 'Foto %d della community #fatinedelpulito', 'perladetersivi' ), $perladetersivi_n ),
									'class' => 'size-full object-cover',
								)
							);
							?>
							<?php echo $perladetersivi_link ? '</a>' : ''; ?>
						<?php else : ?>
							<span class="grid size-full place-items-center text-sm font-semibold text-white/60">[UGC]</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="absolute bottom-6 left-1/2 -translate-x-1/2 rounded-full bg-white px-4 py-2 text-sm font-bold whitespace-nowrap text-navy-800 shadow-lg"><?php echo wp_kses_post( $perladetersivi_c['hashtag'] ); ?></p>
		</div>
	</div>
</div>

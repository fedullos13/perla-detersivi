<?php
/**
 * Community Fatine del Pulito: iscrizione alla newsletter e 4 video verticali
 * (Impostazioni globali > Community; campi vuoti = i video del tema in assets/media/).
 *
 * Argomenti: titolo, testo, placeholder, cta, privacy, hashtag (testi della home: home_scuola_community_*),
 * classe (classi in più del contenitore).
 *
 * @package perladetersivi
 */

$perladetersivi_c      = $args;
$perladetersivi_video  = array(
	1 => array( 'fatine-perla-presentazione', __( 'Perla si presenta', 'perladetersivi' ) ),
	2 => array( 'fatine-presentazione', __( 'Le Fatine del Pulito', 'perladetersivi' ) ),
	3 => array( 'fatine-bianco-latte', __( 'La fatina di Bianco Latte', 'perladetersivi' ) ),
	4 => array( 'fatine-incanto-stellato', __( 'La fatina di Incanto Stellato', 'perladetersivi' ) ),
);
$perladetersivi_btn    = 'group grid size-9 place-items-center rounded-full bg-navy-950/55 text-white transition-colors hover:bg-perla-red focus-visible:bg-perla-red';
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
		<div class="relative z-10 flex min-w-0 flex-col justify-center gap-6 px-4 pb-10 sm:px-8 lg:py-12 lg:pr-10 lg:pl-0">
			<ul class="-mx-4 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-1 [scrollbar-width:none] lg:mx-0 lg:grid lg:grid-cols-4 lg:overflow-visible lg:px-0 lg:pb-8" aria-label="<?php esc_attr_e( 'Video delle Fatine del Pulito', 'perladetersivi' ); ?>">
				<?php
				foreach ( $perladetersivi_video as $perladetersivi_n => $perladetersivi_v ) :
					$perladetersivi_src    = perladetersivi_setting( 'globale_ugc_' . $perladetersivi_n . '_video', '' );
					$perladetersivi_poster = perladetersivi_setting( 'globale_ugc_' . $perladetersivi_n . '_poster', '' );
					if ( ! $perladetersivi_src ) {
						$perladetersivi_src    = perladetersivi_media_url( $perladetersivi_v[0] . '.mp4' );
						$perladetersivi_poster = $perladetersivi_poster ? $perladetersivi_poster : perladetersivi_media_url( $perladetersivi_v[0] . '.webp' );
					}
					$perladetersivi_titolo = perladetersivi_setting( 'globale_ugc_' . $perladetersivi_n . '_titolo', '' );
					$perladetersivi_titolo = $perladetersivi_titolo ? $perladetersivi_titolo : $perladetersivi_v[1];
					?>
					<li class="relative w-[44%] shrink-0 snap-start sm:w-[30%] lg:w-auto lg:even:translate-y-8" data-fatine-item>
						<video class="block aspect-[9/16] w-full rounded-2xl bg-royal-900 object-cover" src="<?php echo esc_url( $perladetersivi_src ); ?>"<?php echo $perladetersivi_poster ? ' poster="' . esc_url( $perladetersivi_poster ) . '"' : ''; ?> muted loop playsinline preload="none" aria-label="<?php echo esc_attr( $perladetersivi_titolo ); ?>" data-fatine-video></video>
						<div class="absolute right-2 bottom-2 flex gap-1.5">
							<button type="button" class="<?php echo esc_attr( $perladetersivi_btn ); ?>" aria-pressed="false" data-video-play>
								<span class="sr-only">
									<?php
									/* translators: %s: titolo del video */
									echo esc_html( sprintf( __( 'Riproduci: %s', 'perladetersivi' ), $perladetersivi_titolo ) );
									?>
								</span>
								<?php echo perladetersivi_icon( 'play', 'size-4 group-aria-pressed:hidden' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo perladetersivi_icon( 'pausa', 'hidden size-4 group-aria-pressed:block' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<button type="button" class="<?php echo esc_attr( $perladetersivi_btn ); ?>" aria-pressed="false" data-video-audio>
								<span class="sr-only">
									<?php
									/* translators: %s: titolo del video */
									echo esc_html( sprintf( __( 'Audio: %s', 'perladetersivi' ), $perladetersivi_titolo ) );
									?>
								</span>
								<?php echo perladetersivi_icon( 'muto', 'size-4 group-aria-pressed:hidden', array( 'stroke-width' => '1.8' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo perladetersivi_icon( 'audio', 'hidden size-4 group-aria-pressed:block', array( 'stroke-width' => '1.8' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="mx-auto rounded-full bg-white px-4 py-2 text-sm font-bold whitespace-nowrap text-navy-800 shadow-lg"><?php echo wp_kses_post( $perladetersivi_c['hashtag'] ); ?></p>
		</div>
	</div>
</div>

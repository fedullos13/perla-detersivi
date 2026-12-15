<?php
/**
 * Iscrizione "Diventa una Fatina del Pulito" (negozio e categorie): testi della community in homepage.
 *
 * @package perladetersivi
 */

$perladetersivi_c = perladetersivi_contenuto( 'home', perladetersivi_contenuti_home(), (int) get_option( 'page_on_front' ) )['scuola']['community'];
?>
<section class="relative overflow-hidden bg-catalogo py-20 text-center text-white sm:py-24">
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<span class="bubble bubble-bob absolute top-[18%] left-[7%] size-16 max-sm:size-10"></span>
		<span class="bubble bubble-bob absolute right-[9%] bottom-[16%] size-12 max-sm:hidden"></span>
		<span class="bubble bubble-bob absolute top-[14%] right-[22%] size-6"></span>
	</div>
	<div class="wrap relative z-10 max-w-[44rem]">
		<h2 class="h-catalogo text-[clamp(2.1rem,4.4vw,3.3rem)] font-semibold"><?php echo wp_kses_post( $perladetersivi_c['titolo'] ); ?></h2>
		<p class="mx-auto mt-4 max-w-[34rem] text-lg text-white/85"><?php echo wp_kses_post( $perladetersivi_c['testo'] ); ?></p>
		<form class="mx-auto mt-8 max-w-[30rem] text-left" id="richiesta-newsletter" novalidate data-newsletter data-msg-email="<?php esc_attr_e( 'Inserisci un indirizzo email valido.', 'perladetersivi' ); ?>" data-msg-privacy="<?php esc_attr_e( 'Per iscriverti serve il consenso alla privacy.', 'perladetersivi' ); ?>" <?php echo perladetersivi_form_attrs( 'newsletter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
</section>

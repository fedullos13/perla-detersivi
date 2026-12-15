<?php
/**
 * Intestazione blu delle pagine senza hero fotografica (negozio, pagine di testo).
 *
 * Argomenti: titolo (default: titolo della pagina), sotto (riga sotto il titolo, opzionale).
 *
 * @package perladetersivi
 */

$perladetersivi_titolo = $args['titolo'] ?? get_the_title();
?>
<section class="relative overflow-hidden bg-catalogo pt-12 pb-20 text-center text-white sm:pt-16 sm:pb-24">
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<span class="bubble bubble-bob absolute top-[24%] left-[7%] size-12 max-sm:hidden"></span>
		<span class="bubble bubble-bob absolute top-[30%] right-[9%] size-16 max-sm:size-10"></span>
		<span class="bubble bubble-bob absolute right-[20%] bottom-[14%] size-7 max-sm:hidden"></span>
	</div>
	<div class="wrap relative z-10">
		<h1 class="h-catalogo text-[clamp(2.4rem,5vw,4rem)] font-semibold"><?php echo esc_html( $perladetersivi_titolo ); ?></h1>
		<?php if ( ! empty( $args['sotto'] ) ) : ?>
			<p class="mt-4 text-white/80"><?php echo esc_html( $args['sotto'] ); ?></p>
		<?php endif; ?>
	</div>
</section>

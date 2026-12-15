<?php
/**
 * Home: kit lancio (3 prodotti, sistema 4P, acquisto singolo o abbonamento).
 * Il campo home_kit_prodotto (ID WooCommerce) collega il bottone al carrello;
 * l'abbonamento non è acquistabile finché non c'è il plugin.
 *
 * @package perladetersivi
 */

$perladetersivi_punti = array(
	array( 'fibre', 'bg-lav', 'text-lav ring-lav' ),
	array( 'scia', 'bg-amm', 'text-amm ring-amm' ),
	array( 'morbido', 'bg-[#7C4FD0]', 'text-[#7C4FD0] ring-[#7C4FD0]' ),
	array( 'scudo', 'bg-cand', 'text-[#13806a] ring-cand' ),
);
$perladetersivi_product = ( $args['prodotto'] && function_exists( 'wc_get_product' ) ) ? wc_get_product( (int) $args['prodotto'] ) : null;
$perladetersivi_radio   = 'absolute top-5 right-5 size-5 rounded-full ring-2 ring-navy-800/30 peer-checked:bg-navy-800 peer-checked:ring-navy-800 peer-checked:[box-shadow:inset_0_0_0_4px_#fff]';
?>
<section id="kit" class="relative pt-16 pb-24 sm:pb-32 lg:pt-24">
	<div class="wrap relative z-10 grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
		<div class="relative mt-6 lg:order-1 lg:mt-0">
			<div class="kit-stage bg-catalogo">
				<span class="bubble absolute top-[34%] right-[7%] size-12" aria-hidden="true"></span>
				<span class="bubble absolute top-[18%] right-[30%] size-8" aria-hidden="true"></span>
				<span class="bubble absolute top-[22%] left-[30%] size-5" aria-hidden="true"></span>
				<span class="bubble absolute top-[12%] right-[18%] size-5" aria-hidden="true"></span>
				<div class="kit-packs" data-kit-packs>
					<?php foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) : ?>
						<?php if ( $perladetersivi_n > 1 ) : ?>
							<span class="kit-plus" aria-hidden="true">+</span>
						<?php endif; ?>
						<?php
						perladetersivi_img(
							array_merge(
								$args[ $perladetersivi_n ]['immagine'],
								array(
									'alt'   => $args[ $perladetersivi_n ]['alt'],
									'class' => 'kit-pack ' . ( 2 === $perladetersivi_n ? 'h-[100%]' : 'h-[86%]' ),
								)
							)
						);
						?>
					<?php endforeach; ?>
				</div>
			</div>
			<p class="absolute -top-9 right-2 max-w-[12.5rem] rotate-2 rounded-3xl rounded-br-md bg-white px-4 py-3 font-display text-[0.95rem] leading-snug font-bold text-navy-800 shadow-[0_18px_40px_-16px_rgba(13,22,64,.35)] sm:-top-7 sm:right-6 sm:max-w-[15rem] sm:px-5 sm:py-4 sm:text-lg" data-bubble><?php echo wp_kses_post( $args['fumetto'] ); ?></p>
		</div>

		<div class="lg:order-2">
			<p class="cat-pill"><?php echo wp_kses_post( $args['etichetta'] ); ?></p>
			<h2 class="h-catalogo mt-5 text-[clamp(2.4rem,5vw,4rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
			<p class="mt-5 max-w-[34rem] text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>

			<ul class="kit-items" aria-label="<?php esc_attr_e( 'Nel kit', 'perladetersivi' ); ?>">
				<?php foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) : ?>
					<li>
						<?php perladetersivi_img( $args[ $perladetersivi_n ]['immagine'] ); ?>
						<span><?php echo wp_kses_post( $args[ $perladetersivi_n ]['nome'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>

			<ul class="mt-8 grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-4">
				<?php foreach ( $perladetersivi_punti as $perladetersivi_n => $perladetersivi_punto ) : ?>
					<li class="flex flex-col gap-2.5">
						<span class="relative grid size-14 place-items-center rounded-full text-white <?php echo esc_attr( $perladetersivi_punto[1] ); ?>">
							<?php echo perladetersivi_icon( $perladetersivi_punto[0], 'size-7', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="absolute -top-1 -right-1 grid size-6 place-items-center rounded-full bg-white font-display text-[0.7rem] font-extrabold ring-2 <?php echo esc_attr( $perladetersivi_punto[2] ); ?>">P<?php echo (int) ( $perladetersivi_n + 1 ); ?></span>
						</span>
						<span class="text-[0.95rem] leading-snug font-semibold"><?php echo wp_kses_post( $args[ 'p_' . ( $perladetersivi_n + 1 ) ] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>

			<form class="mt-10" method="post" action="<?php echo esc_url( perladetersivi_url( '/carrello/' ) ); ?>" data-kit-form<?php echo $perladetersivi_product ? '' : ' data-kit-demo'; ?>>
				<?php if ( $perladetersivi_product ) : ?>
					<input type="hidden" name="add-to-cart" value="<?php echo (int) $perladetersivi_product->get_id(); ?>">
					<input type="hidden" name="quantity" value="1">
				<?php endif; ?>
				<fieldset>
					<legend class="sr-only"><?php esc_html_e( 'Scegli come acquistare il kit', 'perladetersivi' ); ?></legend>
					<div class="grid gap-3 sm:grid-cols-2">
						<label class="group relative flex cursor-pointer flex-col gap-1 rounded-3xl bg-white p-5 ring-2 ring-navy-800/10 transition-[box-shadow,background-color] hover:ring-navy-800/40 has-[:checked]:bg-white has-[:checked]:ring-navy-800">
							<input type="radio" name="plan" value="single" class="peer sr-only">
							<span class="flex items-center gap-2 pr-7 font-semibold"><?php echo perladetersivi_icon( 'bag', 'size-5 text-navy-800' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $args['singolo_label'] ); ?></span>
							<span class="tabular font-display text-2xl font-semibold text-navy-800">
								<?php
								if ( $perladetersivi_product && '' === $args['singolo_prezzo'] ) {
									echo wp_kses_post( $perladetersivi_product->get_price_html() );
								} else {
									perladetersivi_tbd( $args['singolo_prezzo'], '[PREZZO KIT]' );
									echo ' €';
								}
								?>
							</span>
							<span class="<?php echo esc_attr( $perladetersivi_radio ); ?>"></span>
						</label>
						<label class="group relative flex cursor-pointer flex-col gap-1 rounded-3xl bg-white p-5 ring-2 ring-navy-800/10 transition-[box-shadow,background-color] hover:ring-navy-800/40 has-[:checked]:ring-navy-800">
							<input type="radio" name="plan" value="sub" class="peer sr-only" checked>
							<span class="flex flex-wrap items-center gap-2 pr-7 font-semibold"><?php echo perladetersivi_icon( 'rinnovo', 'size-5 text-perla-red' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $args['abbonamento_label'] ); ?> <?php perladetersivi_tbd( $args['abbonamento_frequenza'], '[FREQUENZA]' ); ?></span>
							<span class="tabular font-display text-2xl font-semibold text-navy-800"><?php perladetersivi_tbd( $args['abbonamento_prezzo'], '[PREZZO]' ); ?> €</span>
							<span class="text-sm text-ink-soft"><?php echo esc_html( $args['abbonamento_nota'] ); ?></span>
							<span class="<?php echo esc_attr( $perladetersivi_radio ); ?>"></span>
						</label>
					</div>
				</fieldset>
				<button type="submit" class="btn btn-red mt-5 w-full sm:w-auto">
					<?php echo perladetersivi_icon( 'bag', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-label><?php echo esc_html( $args['cta_label'] ); ?></span>
				</button>
			</form>
		</div>
	</div>
</section>

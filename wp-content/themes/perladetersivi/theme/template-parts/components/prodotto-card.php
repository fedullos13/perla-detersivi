<?php
/**
 * Card grande di un prodotto (I più amati, Scopri anche).
 *
 * Argomenti: nome, link, cat ('' = non mostrata), prezzo (testo, se non c'è il prodotto),
 * img (argomenti di perladetersivi_img), sticker, product (WC_Product o null).
 *
 * @package perladetersivi
 */

$perladetersivi_card    = wp_parse_args(
	$args,
	array(
		'nome'    => '',
		'link'    => '#',
		'cat'     => '',
		'prezzo'  => '',
		'img'     => array(),
		'sticker' => '',
		'product' => null,
	)
);
$perladetersivi_product = $perladetersivi_card['product'];
/* translators: %s: nome del prodotto */
$perladetersivi_label = sprintf( __( 'Aggiungi al carrello: %s', 'perladetersivi' ), $perladetersivi_card['nome'] );
$perladetersivi_add   = 'grid size-11 shrink-0 place-items-center rounded-full bg-navy-800 text-white transition-[background-color,transform] hover:bg-perla-red active:scale-95';
?>
<li class="group">
	<a href="<?php echo esc_url( $perladetersivi_card['link'] ); ?>" class="relative block aspect-[4/5] overflow-hidden rounded-[2rem] bg-white ring-1 ring-navy-800/[0.06]" tabindex="-1" aria-hidden="true">
		<span class="bubble absolute top-[24%] right-[8%] size-8" aria-hidden="true"></span><span class="bubble absolute bottom-[18%] left-[8%] size-5" aria-hidden="true"></span>
		<?php
		perladetersivi_img(
			array_merge(
				$perladetersivi_card['img'],
				array( 'class' => 'absolute bottom-[7%] left-1/2 h-[80%] w-auto -translate-x-1/2 transition-transform duration-700 ease-(--ease-out-expo) group-hover:-translate-y-2' )
			)
		);
		?>
		<?php if ( $perladetersivi_card['sticker'] ) : ?>
			<span class="sticker absolute top-4 left-4 z-10 bg-pearl text-navy-800"><?php echo esc_html( $perladetersivi_card['sticker'] ); ?></span>
		<?php endif; ?>
	</a>
	<div class="mt-4 flex items-start justify-between gap-3">
		<div>
			<?php if ( $perladetersivi_card['cat'] ) : ?>
				<p class="text-sm text-ink-soft"><?php echo esc_html( $perladetersivi_card['cat'] ); ?></p>
			<?php endif; ?>
			<h3 class="mt-0.5 font-sans text-lg leading-snug font-bold tracking-normal"><a href="<?php echo esc_url( $perladetersivi_card['link'] ); ?>" class="hover:text-perla-red"><?php echo esc_html( $perladetersivi_card['nome'] ); ?></a></h3>
			<p class="tabular mt-1 font-semibold text-navy-800">
				<?php
				if ( $perladetersivi_product ) {
					perladetersivi_the_price( $perladetersivi_product );
				} else {
					perladetersivi_tbd( $perladetersivi_card['prezzo'], '[PREZZO]' );
					echo ' €';
				}
				?>
			</p>
		</div>
		<?php if ( $perladetersivi_product && perladetersivi_can_quick_add( $perladetersivi_product ) ) : ?>
			<button type="button" class="<?php echo esc_attr( $perladetersivi_add ); ?>" data-add-to-cart data-product-id="<?php echo (int) $perladetersivi_product->get_id(); ?>" data-product-name="<?php echo esc_attr( $perladetersivi_card['nome'] ); ?>" aria-label="<?php echo esc_attr( $perladetersivi_label ); ?>"><?php echo perladetersivi_icon( 'plus', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<?php else : ?>
			<a href="<?php echo esc_url( $perladetersivi_card['link'] ); ?>" class="<?php echo esc_attr( $perladetersivi_add ); ?>" aria-label="<?php echo esc_attr( $perladetersivi_label ); ?>"><?php echo perladetersivi_icon( 'plus', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
	</div>
</li>

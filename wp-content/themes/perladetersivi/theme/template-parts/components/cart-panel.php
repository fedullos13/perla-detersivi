<?php
/**
 * Pannello laterale del carrello (#carrello), globale: fuori da #page.
 * Il contenuto (cart-body) si aggiorna con i frammenti di WooCommerce.
 *
 * @package perladetersivi
 */

?>
<div id="carrello" class="cart" role="dialog" aria-modal="true" aria-labelledby="cart-title" hidden inert data-cart>
	<div class="cart-scrim" data-cart-close></div>
	<aside class="cart-panel">
		<header class="cart-head">
			<h2 id="cart-title" class="cart-title"><?php esc_html_e( 'Il tuo carrello', 'perladetersivi' ); ?> <?php perladetersivi_cart_n(); ?></h2>
			<button type="button" class="cart-x" data-cart-close aria-label="<?php esc_attr_e( 'Chiudi il carrello', 'perladetersivi' ); ?>">
				<?php echo perladetersivi_icon( 'close', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</header>
		<?php if ( perladetersivi_has_spedizione() ) : ?>
			<p class="cart-ship"><?php perladetersivi_the_spedizione(); ?></p>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/components/cart-body' ); ?>
	</aside>
</div>

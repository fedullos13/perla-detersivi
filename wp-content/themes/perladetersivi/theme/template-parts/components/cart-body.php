<?php
/**
 * Contenuto del pannello carrello (frammento WooCommerce `div[data-cart-body]`):
 * lista, stato vuoto, totale. Senza WooCommerce mostra il carrello vuoto.
 *
 * @package perladetersivi
 */

$perladetersivi_items = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart() : array();
?>
<div class="contents" data-cart-body>
	<?php if ( $perladetersivi_items ) : ?>
		<ul class="cart-list" data-lenis-prevent data-cart-list data-nonce="<?php echo esc_attr( wp_create_nonce( 'perladetersivi-cart' ) ); ?>">
			<?php
			foreach ( $perladetersivi_items as $perladetersivi_key => $perladetersivi_item ) :
				$perladetersivi_product = $perladetersivi_item['data'];
				if ( ! $perladetersivi_product || ! $perladetersivi_product->exists() || $perladetersivi_item['quantity'] <= 0 ) {
					continue;
				}
				$perladetersivi_cats = wp_get_post_terms( $perladetersivi_product->get_parent_id() ? $perladetersivi_product->get_parent_id() : $perladetersivi_product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
				?>
				<li class="cart-item" data-cart-key="<?php echo esc_attr( $perladetersivi_key ); ?>" data-qty="<?php echo (int) $perladetersivi_item['quantity']; ?>">
					<span class="cart-thumb"><?php echo wp_kses_post( $perladetersivi_product->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ); ?></span>
					<div class="min-w-0 flex-1">
						<p class="cart-name"><?php echo esc_html( $perladetersivi_product->get_name() ); ?></p>
						<?php if ( ! is_wp_error( $perladetersivi_cats ) && $perladetersivi_cats ) : ?>
							<p class="cart-meta"><?php echo esc_html( $perladetersivi_cats[0] ); ?></p>
						<?php endif; ?>
						<div class="cart-row">
							<div class="cart-qty">
								<?php /* translators: %s: nome del prodotto */ ?>
								<button type="button" data-cart-step="-1" aria-label="<?php echo esc_attr( sprintf( __( 'Togli uno: %s', 'perladetersivi' ), $perladetersivi_product->get_name() ) ); ?>">−</button>
								<span class="tabular" aria-live="polite"><?php echo (int) $perladetersivi_item['quantity']; ?></span>
								<?php /* translators: %s: nome del prodotto */ ?>
								<button type="button" data-cart-step="1" aria-label="<?php echo esc_attr( sprintf( __( 'Aggiungi uno: %s', 'perladetersivi' ), $perladetersivi_product->get_name() ) ); ?>">+</button>
							</div>
							<p class="cart-price tabular"><?php echo wp_kses_post( WC()->cart->get_product_subtotal( $perladetersivi_product, $perladetersivi_item['quantity'] ) ); ?></p>
						</div>
						<a class="cart-rm" data-cart-rm href="<?php echo esc_url( wc_get_cart_remove_url( $perladetersivi_key ) ); ?>">
							<?php esc_html_e( 'Rimuovi', 'perladetersivi' ); ?>
						</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<footer class="cart-foot">
			<div class="cart-sum"><span><?php esc_html_e( 'Subtotale', 'perladetersivi' ); ?></span><span class="tabular"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span></div>
			<p class="cart-note"><?php esc_html_e( 'Spedizione calcolata alla cassa.', 'perladetersivi' ); ?></p>
			<?php $perladetersivi_blocco = function_exists( 'perladetersivi_carrello_blocco' ) ? perladetersivi_carrello_blocco() : ''; ?>
			<?php if ( $perladetersivi_blocco ) : ?>
				<p class="cart-block" role="status"><?php echo wp_kses_post( $perladetersivi_blocco ); ?></p>
				<span class="btn btn-red w-full justify-center" aria-disabled="true"><?php esc_html_e( 'Vai alla cassa', 'perladetersivi' ); ?></span>
			<?php else : ?>
				<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-red w-full justify-center"><?php esc_html_e( 'Vai alla cassa', 'perladetersivi' ); ?></a>
			<?php endif; ?>
			<button type="button" class="cart-continue" data-cart-close><?php esc_html_e( 'Continua lo shopping', 'perladetersivi' ); ?></button>
		</footer>
	<?php else : ?>
		<div class="cart-empty">
			<span class="bubble size-16" aria-hidden="true"></span>
			<p class="cart-empty-t"><?php esc_html_e( 'Il carrello è vuoto', 'perladetersivi' ); ?></p>
			<p class="text-ink-soft"><?php esc_html_e( 'Aggiungi i tuoi prodotti Perla preferiti.', 'perladetersivi' ); ?></p>
			<a href="<?php echo esc_url( perladetersivi_url( '/negozio/' ) ); ?>" class="btn btn-red mt-6"><?php esc_html_e( 'Scopri i prodotti', 'perladetersivi' ); ?></a>
		</div>
	<?php endif; ?>
</div>

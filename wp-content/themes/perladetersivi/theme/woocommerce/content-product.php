<?php
/**
 * Card prodotto della griglia del negozio (.prod-card del mockup).
 *
 * @package perladetersivi
 */

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$perladetersivi_term  = perladetersivi_product_cat( $product->get_id() );
$perladetersivi_badge = perladetersivi_field( 'prod_etichetta', '', $product->get_id() );
$perladetersivi_desc  = wp_strip_all_tags( $product->get_short_description() );
/* translators: %s: nome del prodotto */
$perladetersivi_label = sprintf( __( 'Aggiungi al carrello: %s', 'perladetersivi' ), $product->get_name() );
?>
<li class="prod-card group" style="<?php echo esc_attr( perladetersivi_cat_style( $perladetersivi_term ) ); ?>">
	<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="prod-media" tabindex="-1" aria-hidden="true">
		<?php
		perladetersivi_img(
			array(
				'url'   => $product->get_image_id() ? $product->get_image_id() : '',
				'alt'   => '',
				'class' => 'prod-img',
			)
		);
		?>
		<?php if ( $perladetersivi_badge ) : ?>
			<span class="prod-badge"><?php echo esc_html( $perladetersivi_badge ); ?></span>
		<?php endif; ?>
	</a>
	<div class="prod-body">
		<h3 class="prod-title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php if ( $perladetersivi_desc ) : ?>
			<p class="prod-desc"><?php echo esc_html( $perladetersivi_desc ); ?></p>
		<?php endif; ?>
		<div class="prod-foot">
			<p class="prod-price tabular"><?php perladetersivi_the_price( $product ); ?></p>
			<?php if ( perladetersivi_can_quick_add( $product ) ) : ?>
				<button type="button" class="prod-add" data-add-to-cart data-product-id="<?php echo (int) $product->get_id(); ?>" data-product-name="<?php echo esc_attr( $product->get_name() ); ?>" aria-label="<?php echo esc_attr( $perladetersivi_label ); ?>"><?php echo perladetersivi_icon( 'plus', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<?php elseif ( $product->is_type( 'variable' ) && $product->is_purchasable() ) : ?>
				<?php /* translators: %s: nome del prodotto */ ?>
				<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="prod-add" aria-label="<?php echo esc_attr( sprintf( __( 'Scegli il formato: %s', 'perladetersivi' ), $product->get_name() ) ); ?>"><?php echo perladetersivi_icon( 'plus', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</div>
</li>

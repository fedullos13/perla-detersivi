<?php
/**
 * Carrello, pagamento e account: intestazione del negozio + shortcode classico di WooCommerce.
 *
 * Argomenti: shortcode (es. woocommerce_cart).
 *
 * @package perladetersivi
 */

?>
<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="negozio">
	<?php get_template_part( 'template-parts/components/pagina-testata' ); ?>
	<section class="relative -mt-8 pb-24 sm:pb-28">
		<div class="wrap relative z-10">
			<div class="perladetersivi-woo">
				<?php echo do_shortcode( '[' . sanitize_key( $args['shortcode'] ) . ']' ); ?>
			</div>
		</div>
	</section>
</div>

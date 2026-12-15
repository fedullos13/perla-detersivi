<?php
/**
 * Il mio account (WooCommerce, shortcode classico).
 *
 * @package perladetersivi
 */

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/components/negozio-pagina', null, array( 'shortcode' => 'woocommerce_my_account' ) );
}

get_footer();

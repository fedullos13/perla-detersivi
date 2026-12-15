<?php
/**
 * Header: <head>, sprite, preloader, apertura del wrapper Barba con header e menu.
 *
 * @package perladetersivi
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'overflow-x-clip' ); ?>>

<?php
wp_body_open();
get_template_part( 'template-parts/components/icon-sprite' );
get_template_part( 'template-parts/components/preloader' );
?>

<div id="page" data-barba="wrapper">
	<a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-semibold"><?php esc_html_e( 'Vai al contenuto', 'perladetersivi' ); ?></a>

	<?php
	get_template_part( 'template-parts/layout/header', 'content' );
	get_template_part( 'template-parts/layout/fullmenu' );
	?>

	<main id="content" class="relative">

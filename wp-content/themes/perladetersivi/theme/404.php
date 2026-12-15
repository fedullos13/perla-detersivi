<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package perladetersivi
 */

get_header();
?>

	<section id="primary" class="wrap pt-32 pb-24" data-barba="container" data-barba-namespace="default">
		<div id="main">

			<div>
				<header class="page-header">
					<h1 class="page-title"><?php esc_html_e( 'Page Not Found', 'perladetersivi' ); ?></h1>
				</header><!-- .page-header -->

				<div <?php perladetersivi_content_class( 'page-content' ); ?>>
					<p><?php esc_html_e( 'This page could not be found. It might have been removed or renamed, or it may never have existed.', 'perladetersivi' ); ?></p>
					<?php get_search_form(); ?>
				</div><!-- .page-content -->
			</div>

		</div><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();

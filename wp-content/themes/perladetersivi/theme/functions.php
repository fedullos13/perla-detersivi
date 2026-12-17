<?php
/**
 * Perla Detersivi: funzioni del tema
 *
 * @package perladetersivi
 */

if ( ! defined( 'PERLADETERSIVI_VERSION' ) ) {
	// `npm run bundle` lo sostituisce con un timestamp nello zip.
	define( 'PERLADETERSIVI_VERSION', '0.1.10' );
}

if ( ! defined( 'PERLADETERSIVI_TYPOGRAPHY_CLASSES' ) ) {
	define(
		'PERLADETERSIVI_TYPOGRAPHY_CLASSES',
		'prose prose-perladetersivi max-w-none'
	);
}

/**
 * Supporti del tema e menu.
 */
function perladetersivi_setup() {
	load_theme_textdomain( 'perladetersivi', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );
	remove_theme_support( 'block-templates' );
	remove_theme_support( 'core-block-patterns' );
	add_editor_style( 'style-editor.css' );

	register_nav_menus(
		array(
			'menu-1' => __( 'Menu principale', 'perladetersivi' ),
			'menu-2' => __( 'Menu del footer', 'perladetersivi' ),
		)
	);
}
add_action( 'after_setup_theme', 'perladetersivi_setup' );

/**
 * Stili e script del front end.
 */
function perladetersivi_scripts() {
	wp_enqueue_style( 'perladetersivi-style', get_stylesheet_uri(), array(), PERLADETERSIVI_VERSION );
	wp_enqueue_script(
		'perladetersivi-script',
		get_template_directory_uri() . '/js/script.min.js',
		array(),
		PERLADETERSIVI_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'perladetersivi-script',
		'window.perladetersiviTesti = ' . wp_json_encode( array( 'aggiunto' => __( 'Aggiunto al carrello', 'perladetersivi' ) ) ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'perladetersivi_scripts' );

/**
 * Precarica i pesi di Poppins usati nel primo schermo.
 */
function perladetersivi_preload_fonts() {
	foreach ( array( 'poppins-400-latin', 'poppins-600-latin' ) as $perladetersivi_font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/fonts/' . $perladetersivi_font . '.woff2' )
		);
	}
}
add_action( 'wp_head', 'perladetersivi_preload_fonts', 1 );

/**
 * Editor classico ovunque.
 */
add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );

/**
 * Niente stili Gutenberg / global-styles sul front end.
 */
function perladetersivi_dequeue_block_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'core-block-supports' );
	wp_dequeue_style( 'wc-blocks-style' );
}
add_action( 'wp_enqueue_scripts', 'perladetersivi_dequeue_block_styles', 100 );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
add_filter( 'should_load_separate_core_block_assets', '__return_false' );

/**
 * Niente emoji di WordPress.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Admin bar spenta sul front end (sposta header fixed e pin).
 */
add_filter( 'show_admin_bar', '__return_false' );

/**
 * Classi di Tailwind Typography nell'editor classico.
 *
 * @param array $settings Impostazioni di TinyMCE.
 * @return array
 */
function perladetersivi_tinymce_add_class( $settings ) {
	$settings['body_class'] = PERLADETERSIVI_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'perladetersivi_tinymce_add_class' );

/**
 * Favicon del tema finché non c'è un'icona del sito in Impostazioni.
 */
function perladetersivi_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" sizes="256x256" href="%s">' . "\n", esc_url( perladetersivi_media_url( 'favicon.png' ) ) );
	printf( '<link rel="icon" type="image/png" sizes="32x32" href="%s">' . "\n", esc_url( perladetersivi_media_url( 'favicon-32.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( perladetersivi_media_url( 'apple-touch-icon.png' ) ) );
}
add_action( 'wp_head', 'perladetersivi_favicon', 2 );

/**
 * Preloader: una volta per sessione. Deve girare prima del primo paint.
 */
function perladetersivi_preloader_script() {
	echo "<script>(function(d){try{if(sessionStorage.getItem('perla-intro')){d.classList.add('no-preloader');return;}}catch(e){}d.classList.add('is-loading');})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'perladetersivi_preloader_script', 0 );

/**
 * Immagine da campo ACF / impostazione globale, con fallback su assets/media/.
 * Senza src e con campo vuoto stampa un segnaposto con le stesse classi.
 *
 * @param array $args {
 *     @type string $src     File in assets/media/.
 *     @type string $field   Campo ACF della pagina corrente.
 *     @type string $setting Campo delle impostazioni globali.
 *     @type mixed  $url     Valore già letto (URL, ID o array ACF).
 *     @type string $alt     Testo alternativo (se vuoto: alt della media library).
 *     @type string $class   Classi.
 *     @type array  $attrs   Attributi in più (es. fetchpriority).
 *     @type string $loading lazy | eager.
 * }
 */
function perladetersivi_img( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'src'     => '',
			'field'   => '',
			'setting' => '',
			'url'     => '',
			'alt'     => '',
			'class'   => '',
			'attrs'   => array(),
			'loading' => 'lazy',
		)
	);

	$value = $args['url'];
	if ( ! $value && $args['field'] ) {
		$value = perladetersivi_field( $args['field'], '' );
	} elseif ( ! $value && $args['setting'] ) {
		$value = perladetersivi_setting( $args['setting'], '' );
	}

	$attrs = array(
		'src'      => '',
		'alt'      => $args['alt'],
		'width'    => '',
		'height'   => '',
		'class'    => $args['class'],
		'loading'  => $args['loading'],
		'decoding' => 'async',
	);

	if ( $value ) {
		$id = is_numeric( $value ) ? (int) $value : ( is_array( $value ) ? (int) ( $value['ID'] ?? 0 ) : attachment_url_to_postid( $value ) );

		$attrs['src'] = is_array( $value ) ? ( $value['url'] ?? '' ) : ( is_numeric( $value ) ? wp_get_attachment_image_url( $id, 'full' ) : $value );
		if ( $id ) {
			$meta            = wp_get_attachment_metadata( $id );
			$attrs['width']  = $meta['width'] ?? '';
			$attrs['height'] = $meta['height'] ?? '';
			if ( '' === $attrs['alt'] ) {
				$attrs['alt'] = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			}
		}
	} elseif ( $args['src'] ) {
		$attrs['src'] = perladetersivi_media_url( $args['src'] );
		$path         = get_template_directory() . '/assets/media/' . $args['src'];
		$size         = file_exists( $path ) ? wp_getimagesize( $path ) : false;
		if ( $size ) {
			$attrs['width']  = $size[0];
			$attrs['height'] = $size[1];
		}
	} else {
		printf( '<div class="bg-checkerboard %s" aria-hidden="true"></div>', esc_attr( $args['class'] ) );
		return;
	}

	$html = '';
	foreach ( array_merge( $attrs, (array) $args['attrs'] ) as $key => $val ) {
		if ( '' === $val && 'alt' !== $key ) {
			continue;
		}
		$val   = 'src' === $key ? esc_url( $val ) : esc_attr( $val );
		$html .= ' ' . esc_attr( $key ) . '="' . $val . '"';
	}

	echo '<img' . $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

require get_template_directory() . '/inc/acf-helpers.php';
require get_template_directory() . '/inc/acf-fields.php';
require get_template_directory() . '/inc/contenuti.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/forms.php';
require get_template_directory() . '/inc/richieste.php';
require get_template_directory() . '/inc/scuola.php';

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
	require get_template_directory() . '/inc/spedizioni.php';
}

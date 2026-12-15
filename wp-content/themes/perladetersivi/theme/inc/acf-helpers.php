<?php
/**
 * Helper ACF a prova di assenza plugin: con ACF spento o campo vuoto
 * ritornano il fallback.
 *
 * @package perladetersivi
 */

/**
 * Valore RAW di un campo ACF o fallback.
 *
 * @param string    $name     Nome del campo.
 * @param mixed     $fallback Valore se il campo è vuoto o ACF non c'è.
 * @param int|false $post_id  Post da cui leggere (default: corrente).
 * @return mixed
 */
function perladetersivi_field( $name, $fallback = '', $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}

	$value = get_field( $name, $post_id );

	if ( null === $value || false === $value || '' === $value || array() === $value ) {
		return $fallback;
	}

	return $value;
}

/**
 * Stampa un campo ACF (o il fallback), escapato.
 *
 * @param string    $name       Nome del campo.
 * @param string    $fallback   Testo se il campo è vuoto.
 * @param bool      $allow_html true: wp_kses_post, false: esc_html.
 * @param int|false $post_id    Post da cui leggere.
 */
function perladetersivi_the_field( $name, $fallback = '', $allow_html = false, $post_id = false ) {
	$value = (string) perladetersivi_field( $name, $fallback, $post_id );
	echo $allow_html ? wp_kses_post( $value ) : esc_html( $value );
}

/**
 * ID della pagina "impostazioni-globali" nella lingua corrente.
 *
 * @return int 0 se la pagina non esiste.
 */
function perladetersivi_settings_id() {
	static $id = null;

	if ( null === $id ) {
		$page = get_page_by_path( 'impostazioni-globali' );
		$id   = $page ? (int) apply_filters( 'wpml_object_id', $page->ID, 'page', true ) : 0;
	}

	return $id;
}

/**
 * Impostazione globale (pagina "impostazioni-globali") o fallback. RAW: va escapata.
 *
 * @param string $name     Nome del campo.
 * @param mixed  $fallback Valore se il campo è vuoto.
 * @return mixed
 */
function perladetersivi_setting( $name, $fallback = '' ) {
	$id = perladetersivi_settings_id();

	return $id ? perladetersivi_field( $name, $fallback, $id ) : $fallback;
}

/**
 * La pagina delle impostazioni non si vede dal front end.
 */
function perladetersivi_settings_redirect() {
	$id = perladetersivi_settings_id();

	if ( $id && is_page( $id ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'perladetersivi_settings_redirect' );

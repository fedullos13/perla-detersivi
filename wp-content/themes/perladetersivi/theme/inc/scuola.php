<?php
/**
 * Scuola del Pulito: articoli (/scuola/<slug>/) con Format e Argomento,
 * campi ACF dell'articolo, helper delle card.
 *
 * @package perladetersivi
 */

/**
 * Tipo di contenuto e tassonomie.
 */
function perladetersivi_scuola_register() {
	register_post_type(
		'perla_articolo',
		array(
			'labels'        => array(
				'name'          => __( 'Scuola del Pulito', 'perladetersivi' ),
				'singular_name' => __( 'Articolo', 'perladetersivi' ),
				'add_new_item'  => __( 'Nuovo articolo', 'perladetersivi' ),
				'edit_item'     => __( 'Modifica articolo', 'perladetersivi' ),
				'all_items'     => __( 'Tutti gli articoli', 'perladetersivi' ),
			),
			'public'        => true,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 21,
			'rewrite'       => array(
				'slug'       => 'scuola',
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	$tassonomie = array(
		'perla_format'    => array( __( 'Format', 'perladetersivi' ), 'format' ),
		'perla_argomento' => array( __( 'Argomento', 'perladetersivi' ), 'argomento' ),
	);
	foreach ( $tassonomie as $name => list( $label, $slug ) ) {
		register_taxonomy(
			$name,
			'perla_articolo',
			array(
				'labels'            => array(
					'name'          => $label,
					'singular_name' => $label,
				),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'hierarchical'      => true,
				'rewrite'           => false,
			)
		);
	}
}
add_action( 'init', 'perladetersivi_scuola_register' );

/**
 * Format e argomenti di partenza: tassonomia => slug => nome.
 *
 * @return array
 */
function perladetersivi_scuola_termini() {
	return array(
		'perla_format'    => array(
			'perla-ti-spiega-in-30-secondi' => __( 'Perla ti spiega in 30 secondi', 'perladetersivi' ),
			'miti-da-sfatare'               => __( 'Miti da sfatare', 'perladetersivi' ),
			'respira-il-pulito'             => __( 'Respira il pulito', 'perladetersivi' ),
		),
		'perla_argomento' => array(
			'bucato' => __( 'Bucato', 'perladetersivi' ),
			'casa'   => __( 'Casa', 'perladetersivi' ),
			'cucina' => __( 'Cucina', 'perladetersivi' ),
			'bagno'  => __( 'Bagno', 'perladetersivi' ),
		),
	);
}

/**
 * Colore e icona di un format (card senza immagine, come in home).
 *
 * @param string $slug Format.
 * @return array array( classe di fondo, icona )
 */
function perladetersivi_scuola_stile( $slug ) {
	$stili = array(
		'perla-ti-spiega-in-30-secondi' => array( 'bg-lav', 'play' ),
		'miti-da-sfatare'               => array( 'bg-amm', 'question' ),
		'respira-il-pulito'             => array( 'bg-forest', 'scia' ),
	);
	return $stili[ $slug ] ?? array( 'bg-navy-700', 'scheda' );
}

/**
 * Termini di un articolo in una tassonomia.
 *
 * @param int    $post_id  Articolo.
 * @param string $taxonomy Tassonomia.
 * @return WP_Term[]
 */
function perladetersivi_scuola_termini_di( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return is_array( $terms ) ? $terms : array();
}

/**
 * Riga d'anteprima: campo art_riga, altrimenti il riassunto o l'inizio del testo.
 *
 * @param int $post_id Articolo.
 * @return string
 */
function perladetersivi_scuola_riga( $post_id ) {
	$riga = (string) perladetersivi_field( 'art_riga', '', $post_id );
	if ( '' === $riga ) {
		$riga = wp_trim_words( wp_strip_all_tags( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id ) ), 18, '…' );
	}
	return $riga;
}

/**
 * Articoli della Scuola.
 *
 * @param array $args Argomenti di WP_Query in più.
 * @return WP_Post[]
 */
function perladetersivi_scuola_articoli( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'      => 'perla_articolo',
				'post_status'    => 'publish',
				'posts_per_page' => 60,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			),
			$args
		)
	);
}

/**
 * Tre articoli correlati: stesso format, poi gli altri.
 *
 * @param int $post_id Articolo.
 * @return WP_Post[]
 */
function perladetersivi_scuola_correlati( $post_id ) {
	$format = wp_list_pluck( perladetersivi_scuola_termini_di( $post_id, 'perla_format' ), 'term_id' );
	$stessi = $format ? perladetersivi_scuola_articoli(
		array(
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'perla_format',
					'terms'    => $format,
				),
			),
		)
	) : array();

	if ( count( $stessi ) < 3 ) {
		$stessi = array_merge(
			$stessi,
			perladetersivi_scuola_articoli(
				array(
					'posts_per_page' => 3 - count( $stessi ),
					'post__not_in'   => array_merge( array( $post_id ), wp_list_pluck( $stessi, 'ID' ) ),
				)
			)
		);
	}

	return $stessi;
}

/**
 * Video dell'articolo: file mp4 o link incorporabile (YouTube, TikTok…).
 *
 * @param string $url Campo art_video.
 * @return string HTML o ''.
 */
function perladetersivi_scuola_video( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '/\.mp4(\?.*)?$/i', $url ) ) {
		return '<video class="size-full object-cover" src="' . esc_url( $url ) . '" controls playsinline preload="metadata"></video>';
	}
	$embed = wp_oembed_get( $url );
	return $embed ? $embed : '';
}

/**
 * Campi dell'articolo.
 */
function perladetersivi_register_articolo_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$prodotti = array();
	for ( $n = 1; $n <= 3; $n++ ) {
		$prodotti[] = perladetersivi_acf(
			'art_prodotto_' . $n,
			/* translators: %d: numero */
			sprintf( __( 'Prodotto usato %d', 'perladetersivi' ), $n ),
			'post_object',
			'',
			array(
				'post_type'           => array( 'product' ),
				'return_format'       => 'id',
				'allow_null'          => 1,
				'ui'                  => 1,
				'wpml_cf_preferences' => defined( 'WPML_COPY_CUSTOM_FIELD' ) ? WPML_COPY_CUSTOM_FIELD : 1,
			)
		);
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_articolo',
			'title'    => __( 'Articolo della Scuola', 'perladetersivi' ),
			'fields'   => array_merge(
				array(
					perladetersivi_acf( 'art_riga', __( 'Riga d’anteprima nella card (vuota = inizio del testo)', 'perladetersivi' ) ),
					perladetersivi_acf( 'art_video', __( 'Video verticale: link al file mp4 o a YouTube / TikTok (vuoto = immagine in evidenza)', 'perladetersivi' ), 'url' ),
				),
				$prodotti
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'perla_articolo' ) ) ),
		)
	);
}
add_action( 'acf/init', 'perladetersivi_register_articolo_fields' );

<?php
/**
 * Registro delle richieste in admin: CPT privato, colonne, filtro per modulo, scheda in sola lettura, export CSV.
 *
 * @package perladetersivi
 */

/**
 * CPT privato delle richieste (non creabile a mano).
 */
function perladetersivi_richieste_cpt() {
	register_post_type(
		'perla_richiesta',
		array(
			'labels'          => array(
				'name'          => __( 'Richieste', 'perladetersivi' ),
				'singular_name' => __( 'Richiesta', 'perladetersivi' ),
				'all_items'     => __( 'Tutte le richieste', 'perladetersivi' ),
				'edit_item'     => __( 'Richiesta', 'perladetersivi' ),
				'search_items'  => __( 'Cerca richieste', 'perladetersivi' ),
				'not_found'     => __( 'Nessuna richiesta.', 'perladetersivi' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 26,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'rewrite'         => false,
			'query_var'       => false,
		)
	);
}
add_action( 'init', 'perladetersivi_richieste_cpt' );

/**
 * Registra una richiesta (chiamata dal gestore dei moduli).
 *
 * @param array $richiesta Richiesta (tipo, modulo, valori, data, pagina).
 * @return int ID del post o 0.
 */
function perladetersivi_richiesta_salva( $richiesta ) {
	$valori = $richiesta['valori'];
	$chi    = $valori['nome'] ?? ( $valori['azienda'] ?? ( $valori['email'] ?? '' ) );
	$testo  = array();
	foreach ( perladetersivi_richiesta_righe( $richiesta ) as $label => $valore ) {
		$testo[] = $label . ': ' . $valore;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'perla_richiesta',
			'post_status'  => 'publish',
			'post_title'   => trim( $richiesta['modulo']['titolo'] . ' – ' . $chi, ' –' ),
			'post_content' => implode( "\n", $testo ),
			'post_date'    => wp_date( 'Y-m-d H:i:s', $richiesta['data'] ),
			'meta_input'   => array(
				'_richiesta_modulo' => $richiesta['tipo'],
				'_richiesta_valori' => $valori,
				'_richiesta_email'  => $valori['email'] ?? '',
				'_richiesta_pagina' => $richiesta['pagina'],
			),
		),
		false,
		false
	);

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Colonne dell'elenco.
 *
 * @param array $cols Colonne.
 * @return array
 */
function perladetersivi_richieste_colonne( $cols ) {
	return array(
		'cb'     => $cols['cb'],
		'title'  => __( 'Richiesta', 'perladetersivi' ),
		'modulo' => __( 'Modulo', 'perladetersivi' ),
		'email'  => __( 'Email', 'perladetersivi' ),
		'date'   => __( 'Data', 'perladetersivi' ),
	);
}
add_filter( 'manage_perla_richiesta_posts_columns', 'perladetersivi_richieste_colonne' );

/**
 * Contenuto delle colonne.
 *
 * @param string $col Colonna.
 * @param int    $id  ID.
 */
function perladetersivi_richieste_colonna( $col, $id ) {
	if ( 'modulo' === $col ) {
		$tipo = get_post_meta( $id, '_richiesta_modulo', true );
		echo esc_html( perladetersivi_moduli()[ $tipo ]['titolo'] ?? $tipo );
	} elseif ( 'email' === $col ) {
		$email = get_post_meta( $id, '_richiesta_email', true );
		if ( $email ) {
			echo '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
		}
	}
}
add_action( 'manage_perla_richiesta_posts_custom_column', 'perladetersivi_richieste_colonna', 10, 2 );

/**
 * Filtro per modulo e bottone di export sopra l'elenco.
 *
 * @param string $post_type Tipo di post dell'elenco.
 */
function perladetersivi_richieste_filtro( $post_type ) {
	if ( 'perla_richiesta' !== $post_type ) {
		return;
	}
	$attivo = sanitize_key( wp_unslash( $_GET['modulo'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<select name="modulo"><option value="">' . esc_html__( 'Tutti i moduli', 'perladetersivi' ) . '</option>';
	foreach ( perladetersivi_moduli() as $tipo => $modulo ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $tipo ), selected( $attivo, $tipo, false ), esc_html( $modulo['titolo'] ) );
	}
	echo '</select>';

	$csv = wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'perladetersivi_richieste_csv',
				'modulo' => $attivo,
			),
			admin_url( 'admin-post.php' )
		),
		'perladetersivi_richieste_csv'
	);
	echo '<a class="button" style="margin-left:8px" href="' . esc_url( $csv ) . '">' . esc_html__( 'Esporta CSV', 'perladetersivi' ) . '</a>';
}
add_action( 'restrict_manage_posts', 'perladetersivi_richieste_filtro' );

/**
 * Applica il filtro per modulo all'elenco.
 *
 * @param WP_Query $query Query dell'elenco.
 */
function perladetersivi_richieste_query( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'perla_richiesta' !== $query->get( 'post_type' ) ) {
		return;
	}
	$modulo = sanitize_key( wp_unslash( $_GET['modulo'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $modulo ) {
		$query->set( 'meta_key', '_richiesta_modulo' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$query->set( 'meta_value', $modulo ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	}
}
add_action( 'pre_get_posts', 'perladetersivi_richieste_query' );

/**
 * Niente "Modifica rapida" e azioni di modifica: si legge e basta.
 *
 * @param array   $actions Azioni.
 * @param WP_Post $post    Post.
 * @return array
 */
function perladetersivi_richieste_azioni( $actions, $post ) {
	if ( 'perla_richiesta' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
		if ( isset( $actions['edit'] ) ) {
			$actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html__( 'Leggi', 'perladetersivi' ) . '</a>';
		}
	}
	return $actions;
}
add_filter( 'post_row_actions', 'perladetersivi_richieste_azioni', 10, 2 );

/**
 * Scheda in sola lettura al posto dell'editor.
 */
function perladetersivi_richieste_scheda() {
	remove_meta_box( 'submitdiv', 'perla_richiesta', 'side' );
	remove_meta_box( 'slugdiv', 'perla_richiesta', 'normal' );
	add_meta_box(
		'perladetersivi_richiesta_dati',
		__( 'Dati inviati', 'perladetersivi' ),
		function ( $post ) {
			$tipo   = get_post_meta( $post->ID, '_richiesta_modulo', true );
			$modulo = perladetersivi_moduli()[ $tipo ] ?? array(
				'titolo' => $tipo,
				'campi'  => array(),
			);
			$righe  = perladetersivi_richiesta_righe(
				array(
					'modulo' => $modulo,
					'valori' => (array) get_post_meta( $post->ID, '_richiesta_valori', true ),
				)
			);
			$pagina = get_post_meta( $post->ID, '_richiesta_pagina', true );

			echo '<table class="widefat striped"><tbody>';
			printf( '<tr><th style="width:30%%">%s</th><td>%s</td></tr>', esc_html__( 'Modulo', 'perladetersivi' ), esc_html( $modulo['titolo'] ) );
			printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Ricevuta', 'perladetersivi' ), esc_html( get_the_date( get_option( 'date_format' ) . ' H:i', $post ) ) );
			foreach ( $righe as $label => $valore ) {
				printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $valore ) ) );
			}
			if ( $pagina ) {
				printf( '<tr><th>%s</th><td><a href="%s">%s</a></td></tr>', esc_html__( 'Pagina', 'perladetersivi' ), esc_url( home_url( $pagina ) ), esc_html( $pagina ) );
			}
			echo '</tbody></table>';
		},
		'perla_richiesta',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_perla_richiesta', 'perladetersivi_richieste_scheda' );

/**
 * Titolo non modificabile nella scheda.
 */
function perladetersivi_richieste_titolo_readonly() {
	$screen = get_current_screen();
	if ( $screen && 'perla_richiesta' === $screen->post_type ) {
		echo '<style>#titlediv #title{pointer-events:none;background:transparent;border-color:transparent;box-shadow:none}</style>';
	}
}
add_action( 'admin_head-post.php', 'perladetersivi_richieste_titolo_readonly' );

/**
 * Export CSV (separatore ; e UTF-8 con BOM per Excel), filtrato per modulo.
 */
function perladetersivi_richieste_csv() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( esc_html__( 'Non hai i permessi per esportare le richieste.', 'perladetersivi' ) );
	}
	check_admin_referer( 'perladetersivi_richieste_csv' );

	$modulo = sanitize_key( wp_unslash( $_GET['modulo'] ?? '' ) );
	$moduli = perladetersivi_moduli();
	$args   = array(
		'post_type'      => 'perla_richiesta',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $modulo ) {
		$args['meta_key']   = '_richiesta_modulo'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$args['meta_value'] = $modulo; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	}
	$posts = get_posts( $args );

	$campi = array();
	foreach ( $modulo && isset( $moduli[ $modulo ] ) ? array( $moduli[ $modulo ] ) : $moduli as $m ) {
		foreach ( $m['campi'] as $nome => $campo ) {
			$campi[ $nome ] = $campo['label'];
		}
	}

	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename=richieste-' . ( $modulo ? $modulo . '-' : '' ) . wp_date( 'Y-m-d' ) . '.csv' );

	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
	fputcsv( $out, array_merge( array( __( 'Data', 'perladetersivi' ), __( 'Modulo', 'perladetersivi' ) ), array_values( $campi ) ), ';' );
	foreach ( $posts as $post ) {
		$tipo   = get_post_meta( $post->ID, '_richiesta_modulo', true );
		$valori = (array) get_post_meta( $post->ID, '_richiesta_valori', true );
		$riga   = array( get_the_date( 'Y-m-d H:i', $post ), $moduli[ $tipo ]['titolo'] ?? $tipo );
		foreach ( array_keys( $campi ) as $nome ) {
			$valore = (string) ( $valori[ $nome ] ?? '' );
			$riga[] = preg_match( '/^[=+\-@]/', $valore ) ? "'" . $valore : $valore;
		}
		fputcsv( $out, $riga, ';' );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	exit;
}
add_action( 'admin_post_perladetersivi_richieste_csv', 'perladetersivi_richieste_csv' );

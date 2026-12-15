<?php
/**
 * Scuola del Pulito e La nostra storia (specifiche QCore §6) — una tantum, poi da cancellare.
 *
 * Va caricato nella root di WordPress insieme alla cartella migra-scuola/ (testi e copertine
 * dei 5 articoli «Consigli» del sito attuale) e aperto da admin: anteprima, poi "Applica".
 * Fare prima un backup. Va lanciato dopo aggiorna-catalogo.php (i prodotti usati si cercano per codice).
 * Si può rilanciare: aggiorna, non duplica.
 *
 * Fa: pagine La nostra storia e Scuola del Pulito; format e argomenti; i 5 articoli con lo stesso
 * titolo, testo e data, format «Perla ti spiega in 30 secondi», argomento, copertina e prodotti usati.
 *
 * @package perladetersivi
 */

require __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() ) {
	auth_redirect();
}
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Serve un utente amministratore.' );
}
if ( ! function_exists( 'perladetersivi_scuola_termini' ) || ! post_type_exists( 'perla_articolo' ) ) {
	wp_die( 'Carica prima il tema aggiornato.' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Pagine da creare se mancano: slug => titolo.
 */
function perla_pagine() {
	return array(
		'la-nostra-storia'  => 'La nostra storia',
		'scuola-del-pulito' => 'Scuola del Pulito',
	);
}

/**
 * Articoli da migrare.
 *
 * @return array
 */
function perla_articoli() {
	$json = file_get_contents( __DIR__ . '/migra-scuola/articoli.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return $json ? (array) json_decode( $json, true ) : array();
}

/**
 * ACF o meta.
 *
 * @param string $name    Campo.
 * @param mixed  $value   Valore.
 * @param int    $post_id Post.
 */
function perla_campo( $name, $value, $post_id ) {
	if ( function_exists( 'update_field' ) ) {
		update_field( $name, $value, $post_id );
	} else {
		update_post_meta( $post_id, $name, $value );
	}
}

/**
 * Foto dalla cartella migra-scuola/ (caricata una sola volta).
 *
 * @param string $file File.
 * @param string $alt  Testo alternativo.
 */
function perla_foto( $file, $alt ) {
	$path = __DIR__ . '/migra-scuola/' . $file;
	if ( ! $file || ! file_exists( $path ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_perla_file',
			'meta_value'  => 'scuola/' . $file,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0,
		$alt
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_perla_file', 'scuola/' . $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * Prodotto (o prodotto principale di una variante) dal codice articolo.
 *
 * @param string $sku Codice.
 * @return int
 */
function perla_prodotto( $sku ) {
	$id = function_exists( 'wc_get_product_id_by_sku' ) ? wc_get_product_id_by_sku( $sku ) : 0;
	if ( ! $id ) {
		return 0;
	}
	$parent = wp_get_post_parent_id( $id );
	return $parent ? $parent : $id;
}

$log = array();

if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-scuola' );

	foreach ( perla_pagine() as $slug => $titolo ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $titolo,
					'post_name'   => $slug,
				)
			);
			$log[] = "Pagina {$titolo} creata (/{$slug}/).";
		}
	}

	foreach ( perladetersivi_scuola_termini() as $taxonomy => $termini ) {
		foreach ( $termini as $slug => $nome ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $nome, $taxonomy, array( 'slug' => $slug ) );
				$log[] = "{$nome}: creato.";
			}
		}
	}

	foreach ( perla_articoli() as $n => $a ) {
		$post  = get_page_by_path( $a['slug'], OBJECT, 'perla_articolo' );
		$dati  = array(
			'post_type'    => 'perla_articolo',
			'post_status'  => 'publish',
			'post_title'   => $a['titolo'],
			'post_name'    => $a['slug'],
			'post_content' => $a['testo'],
			'post_date'    => $a['data'],
			'menu_order'   => $n,
		);
		if ( $post ) {
			$dati['ID'] = $post->ID;
		}
		$id = wp_insert_post( wp_slash( $dati ), true );
		if ( is_wp_error( $id ) ) {
			$log[] = $a['titolo'] . ': errore, ' . $id->get_error_message();
			continue;
		}
		wp_set_object_terms( $id, 'perla-ti-spiega-in-30-secondi', 'perla_format' );
		wp_set_object_terms( $id, $a['argomento'], 'perla_argomento' );
		$foto = perla_foto( $a['copertina'], $a['titolo'] );
		if ( $foto ) {
			set_post_thumbnail( $id, $foto );
		}
		$usati = array();
		foreach ( array_values( $a['prodotti'] ) as $i => $sku ) {
			$pid = perla_prodotto( $sku );
			perla_campo( 'art_prodotto_' . ( $i + 1 ), $pid ? $pid : '', $id );
			$usati[] = $pid ? get_the_title( $pid ) : "{$sku} non trovato";
		}
		$log[] = $a['titolo'] . ( $post ? ': aggiornato' : ': creato' ) . ' (/scuola/' . $a['slug'] . '/)' . ( $usati ? ', prodotti usati: ' . implode( ', ', $usati ) : '' ) . '.';
	}

	flush_rewrite_rules( false );
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Scuola del Pulito e La nostra storia</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 60rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		li { margin: .25rem 0; } .ok { color: #1F6B3C; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Scuola del Pulito e La nostra storia</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Quando hai finito, <strong>cancella</strong> <code>migra-scuola.php</code> e la cartella <code>migra-scuola/</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong class="ok">Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
			<p>Apri <a href="<?php echo esc_url( home_url( '/scuola-del-pulito/' ) ); ?>">/scuola-del-pulito/</a>. Se un articolo dà 404, salva una volta Impostazioni &gt; Permalink. Ora cancella lo script.</p>
		</div>
	<?php else : ?>
		<h2>Cosa farà</h2>
		<ul>
			<?php foreach ( perla_pagine() as $slug => $titolo ) : ?>
				<li>Pagina <?php echo esc_html( $titolo ); ?> (/<?php echo esc_html( $slug ); ?>/): <?php echo get_page_by_path( $slug ) ? 'c’è' : 'da creare'; ?>.</li>
			<?php endforeach; ?>
			<li>Format e argomenti: <?php echo esc_html( implode( ', ', array_merge( ...array_values( array_map( 'array_values', perladetersivi_scuola_termini() ) ) ) ) ); ?>.</li>
			<?php foreach ( perla_articoli() as $a ) : ?>
				<li><strong><?php echo esc_html( $a['titolo'] ); ?></strong> → /scuola/<?php echo esc_html( $a['slug'] ); ?>/ (<?php echo get_page_by_path( $a['slug'], OBJECT, 'perla_articolo' ) ? 'c’è, si aggiorna' : 'da creare'; ?>), argomento <?php echo esc_html( $a['argomento'] ); ?><?php echo $a['prodotti'] ? ', prodotti usati: ' . esc_html( implode( ', ', $a['prodotti'] ) ) : ''; ?>.</li>
			<?php endforeach; ?>
		</ul>
		<form method="post">
			<?php wp_nonce_field( 'perla-scuola' ); ?>
			<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

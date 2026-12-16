<?php
/**
 * Porta ai testi nuovi del tema i campi rimasti ai testi vecchi (una tantum, poi da cancellare).
 *
 * Va caricato nella root di WordPress insieme alla cartella migra-testi/ (vecchi.json: i testi
 * di partenza delle versioni precedenti del tema) e aperto da admin: anteprima, poi "Applica".
 * Fare prima un backup. Si può rilanciare.
 *
 * Tocca solo i campi ACF di Home, La nostra storia, Schede ingredienti e Negozio, e le descrizioni
 * delle categorie, quando il valore salvato è uguale a un testo vecchio del tema: quello che
 * qualcuno ha scritto a mano in admin resta com'è.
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
if ( ! function_exists( 'perladetersivi_contenuti_home' ) ) {
	wp_die( 'Attiva il tema perladetersivi prima di lanciare lo script.' );
}

/**
 * Testi vecchi: gruppo => campo => [valori].
 *
 * @return array
 */
function perla_vecchi() {
	$json = file_get_contents( __DIR__ . '/migra-testi/vecchi.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$dati = $json ? json_decode( $json, true ) : null;
	if ( ! is_array( $dati ) ) {
		wp_die( 'Manca migra-testi/vecchi.json accanto allo script.' );
	}
	return $dati;
}

/**
 * Campi di un array di contenuti (stessi nomi di perladetersivi_contenuti_fields()), senza i media.
 *
 * @param string $name  Prefisso.
 * @param mixed  $value Ramo.
 * @param array  $out   Campi (per riferimento).
 */
function perla_appiattisci( $name, $value, &$out ) {
	if ( is_array( $value ) && array_key_exists( '__media', $value ) ) {
		return;
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $child ) {
			perla_appiattisci( $name . '_' . $key, $child, $out );
		}
		return;
	}
	$out[ $name ] = (string) $value;
}

/**
 * Pagine da controllare: gruppo => [etichetta, ID, contenuti].
 *
 * @return array
 */
function perla_pagine() {
	$storia = get_page_by_path( 'la-nostra-storia' );
	$schede = get_page_by_path( 'schede-ingredienti' );
	$pagine = array(
		'home'   => array( 'Home', (int) get_option( 'page_on_front' ), perladetersivi_contenuti_home() ),
		'storia' => array( 'La nostra storia', $storia ? $storia->ID : 0, perladetersivi_contenuti_storia() ),
		'schede' => array( 'Schede ingredienti', $schede ? $schede->ID : 0, perladetersivi_contenuti_schede() ),
	);
	if ( function_exists( 'perladetersivi_contenuti_negozio' ) ) {
		$pagine['negozio'] = array( 'Negozio', (int) get_option( 'woocommerce_shop_page_id' ), perladetersivi_contenuti_negozio() );
	}
	return $pagine;
}

/**
 * Tutte le modifiche possibili: [tipo, id, dove, campo, ora, dopo].
 *
 * @return array
 */
function perla_modifiche() {
	$vecchi = perla_vecchi();
	$out    = array();

	foreach ( perla_pagine() as $gruppo => list( $etichetta, $id, $contenuti ) ) {
		if ( ! $id ) {
			continue;
		}
		$campi = array();
		foreach ( $contenuti as $key => $value ) {
			perla_appiattisci( $gruppo . '_' . $key, $value, $campi );
		}
		foreach ( $campi as $campo => $nuovo ) {
			if ( ! metadata_exists( 'post', $id, $campo ) ) {
				continue;
			}
			$ora = (string) get_post_meta( $id, $campo, true );
			if ( $ora === $nuovo || ! in_array( $ora, $vecchi[ $gruppo ][ $campo ] ?? array(), true ) ) {
				continue;
			}
			$out[] = array( 'post', $id, $etichetta, $campo, $ora, $nuovo );
		}
	}

	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( perladetersivi_categorie_default() as $slug => $dati ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $term ) {
				continue;
			}
			$ora = trim( (string) $term->description );
			if ( $ora === $dati['intro'] || ! in_array( $ora, $vecchi['categorie'][ $slug ] ?? array(), true ) ) {
				continue;
			}
			$out[] = array( 'term', $term->term_id, 'Categoria ' . $term->name, 'descrizione', $ora, $dati['intro'] );
		}
	}

	return $out;
}

/**
 * Applica.
 *
 * @return string[]
 */
function perla_applica() {
	$log = array();
	foreach ( perla_modifiche() as list( $tipo, $id, $dove, $campo, , $nuovo ) ) {
		if ( 'term' === $tipo ) {
			$ok = wp_update_term( $id, 'product_cat', array( 'description' => $nuovo ) );
			$ok = ! is_wp_error( $ok );
		} elseif ( function_exists( 'update_field' ) ) {
			$ok = (bool) update_field( $campo, $nuovo, $id );
		} else {
			$ok = (bool) update_post_meta( $id, $campo, wp_slash( $nuovo ) );
		}
		$log[] = ( $ok ? '' : 'errore: ' ) . "{$dove} · {$campo}";
	}
	return $log;
}

$log = null;
if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-testi' );
	$log = perla_applica();
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Testi nuovi del tema</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 72rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		table { border-collapse: collapse; width: 100%; font-size: 13px; }
		th, td { text-align: left; padding: .4rem .6rem; border-bottom: 1px solid #E8ECF7; vertical-align: top; }
		td:nth-child(3) { color: #4A5378; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Testi nuovi del tema</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Lo script aggiorna solo i campi rimasti a un testo vecchio del tema; quelli scritti a mano non vengono toccati. Quando hai finito, <strong>cancella</strong> <code>migra-testi.php</code> e la cartella <code>migra-testi/</code> dalla root di WordPress.</p>

	<?php if ( null !== $log ) : ?>
		<div class="box">
			<strong>Fatto: <?php echo count( $log ); ?> campi aggiornati.</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
		<p>Ora cancella lo script e controlla <a href="<?php echo esc_url( home_url( '/' ) ); ?>">la home</a>.</p>
	<?php else : ?>
		<?php $perla_modifiche = perla_modifiche(); ?>
		<?php if ( ! $perla_modifiche ) : ?>
			<div class="box">Niente da aggiornare: nessun campo è rimasto a un testo vecchio (i campi mai salvati mostrano già i testi nuovi).</div>
		<?php else : ?>
			<p><?php echo count( $perla_modifiche ); ?> campi da aggiornare:</p>
			<table>
				<tr><th>Dove</th><th>Campo</th><th>Ora</th><th>Dopo</th></tr>
				<?php foreach ( $perla_modifiche as list( , , $dove, $campo, $ora, $nuovo ) ) : ?>
					<tr><td><?php echo esc_html( $dove ); ?></td><td><code><?php echo esc_html( $campo ); ?></code></td><td><?php echo esc_html( wp_strip_all_tags( $ora ) ); ?></td><td><?php echo esc_html( wp_strip_all_tags( $nuovo ) ); ?></td></tr>
				<?php endforeach; ?>
			</table>
			<form method="post" style="margin-top:1rem">
				<?php wp_nonce_field( 'perla-testi' ); ?>
				<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
			</form>
		<?php endif; ?>
	<?php endif; ?>
</main>
</body>
</html>

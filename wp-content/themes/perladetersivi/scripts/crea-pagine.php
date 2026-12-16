<?php
/**
 * Crea le pagine di testo, Contatti e Domande frequenti, imposta privacy, termini ed email del negozio (una tantum, poi da cancellare).
 *
 * Va caricato nella root di WordPress e aperto da admin: mostra l'anteprima, poi "Applica".
 * Fare prima un backup.
 *
 * 1. Pagine di testo (perladetersivi_pagine_testo() del tema), Contatti e Domande frequenti, vuote: finché l'editor
 *    e i campi sono vuoti la pagina mostra i testi del tema. Le pagine che esistono già non vengono toccate.
 * 2. Pagina della privacy di WordPress, pagina dei termini di WooCommerce, fuso orario.
 * 3. Email di WooCommerce: mittente e colori Perla.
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
if ( ! function_exists( 'perladetersivi_pagine_testo' ) ) {
	wp_die( 'Attiva il tema perladetersivi prima di lanciare lo script.' );
}

/**
 * Titoli delle pagine da creare.
 */
function perla_titoli() {
	return array(
		'informativa-privacy'            => 'Informativa privacy',
		'cookie-policy'                  => 'Cookie policy',
		'condizioni-di-vendita'          => 'Condizioni di vendita',
		'recesso'                        => 'Recesso',
		'dichiarazione-di-accessibilita' => 'Dichiarazione di accessibilità',
		'spedizioni-e-consegne'          => 'Spedizioni e consegne',
		'contatti'                       => 'Contatti',
		'domande-frequenti'              => 'Domande frequenti',
	);
}

/**
 * Opzioni da impostare: option => [descrizione, valore].
 */
function perla_opzioni() {
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$opz  = array(
		'wp_page_for_privacy_policy' => array( 'Pagina privacy di WordPress', 'informativa-privacy' ),
		'timezone_string'            => array( 'Fuso orario (ora del recesso e delle richieste)', 'Europe/Rome' ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$opz += array(
			'woocommerce_terms_page_id'               => array( 'Pagina dei termini (WooCommerce)', 'condizioni-di-vendita' ),
			'woocommerce_email_from_name'             => array( 'Email: nome del mittente', 'Perla Detersivi' ),
			'woocommerce_email_from_address'          => array( 'Email: indirizzo del mittente', 'noreply@' . $host ),
			'woocommerce_email_base_color'            => array( 'Email: colore principale', '#1B2C6B' ),
			'woocommerce_email_background_color'      => array( 'Email: sfondo', '#F4F6FC' ),
			'woocommerce_email_body_background_color' => array( 'Email: sfondo del contenuto', '#FFFFFF' ),
			'woocommerce_email_text_color'            => array( 'Email: testo', '#121A3D' ),
			'woocommerce_email_footer_text_color'     => array( 'Email: testo del piè di pagina', '#4A5378' ),
		);
	}
	return $opz;
}

/**
 * Pagina esistente per slug (lingua principale).
 *
 * @param string $slug Slug.
 */
function perla_pagina( $slug ) {
	return get_page_by_path( $slug, OBJECT, 'page' );
}

/**
 * Applica tutto.
 */
function perla_applica() {
	$log = array();

	foreach ( perla_titoli() as $slug => $titolo ) {
		if ( perla_pagina( $slug ) ) {
			$log[] = "Pagina {$titolo}: c’è già, saltata.";
			continue;
		}
		$id    = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $titolo,
				'post_name'    => $slug,
				'post_content' => '',
			),
			true
		);
		$log[] = is_wp_error( $id ) ? "Pagina {$titolo}: errore, " . $id->get_error_message() : "Pagina {$titolo}: creata (/{$slug}/).";
	}

	foreach ( perla_opzioni() as $option => list( $label, $valore ) ) {
		if ( in_array( $option, array( 'wp_page_for_privacy_policy', 'woocommerce_terms_page_id' ), true ) ) {
			$pagina = perla_pagina( $valore );
			if ( ! $pagina ) {
				$log[] = "{$label}: pagina /{$valore}/ non trovata, saltata.";
				continue;
			}
			$valore = $pagina->ID;
		}
		update_option( $option, $valore );
		$log[] = "{$label}: impostata.";
	}

	return $log;
}

$log = array();
if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-pagine' );
	$log = perla_applica();
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Crea le pagine Perla</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 60rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		table { border-collapse: collapse; width: 100%; font-size: 14px; }
		th, td { text-align: left; padding: .35rem .6rem; border-bottom: 1px solid #E8ECF7; vertical-align: top; }
		.ok { color: #1F6B3C; } .skip { color: #4A5378; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Crea le pagine Perla</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Le pagine che esistono già non vengono toccate. Quando hai finito, <strong>cancella</strong> <code>crea-pagine.php</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong>Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li class="<?php echo false !== strpos( $riga, 'saltat' ) ? 'skip' : 'ok'; ?>"><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
		<p>Ora cancella lo script e apri <a href="<?php echo esc_url( home_url( '/recesso/' ) ); ?>">/recesso/</a> per una prova.</p>
	<?php else : ?>
		<table>
			<tr><th>Cosa</th><th>Ora</th><th>Dopo</th></tr>
			<?php foreach ( perla_titoli() as $slug => $titolo ) : ?>
				<tr><td>Pagina <?php echo esc_html( $titolo ); ?></td><td><?php echo perla_pagina( $slug ) ? 'c’è già' : 'manca'; ?></td><td><?php echo perla_pagina( $slug ) ? 'saltata' : 'creata, vuota (testo del tema)'; ?></td></tr>
			<?php endforeach; ?>
			<?php foreach ( perla_opzioni() as $option => list( $label, $valore ) ) : ?>
				<?php
				$ora = get_option( $option );
				if ( in_array( $option, array( 'wp_page_for_privacy_policy', 'woocommerce_terms_page_id' ), true ) ) {
					$ora    = $ora ? '/' . get_post_field( 'post_name', (int) $ora ) . '/' : 'nessuna';
					$valore = '/' . $valore . '/';
				}
				?>
				<tr><td><?php echo esc_html( $label ); ?></td><td><?php echo esc_html( (string) $ora ); ?></td><td><?php echo esc_html( $valore ); ?></td></tr>
			<?php endforeach; ?>
		</table>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-pagine' ); ?>
			<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

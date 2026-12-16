<?php
/**
 * Metadati SEO per Rank Math (una tantum, poi da cancellare).
 *
 * Va caricato nella root di WordPress e aperto da admin: mostra l'anteprima, poi "Applica".
 * Fare prima un backup.
 *
 * Scrive rank_math_title e rank_math_description di home, negozio, pagine di testo, categorie
 * e prodotti, partendo dai testi del sito (intro delle categorie, testo breve dei prodotti).
 * Carrello, pagamento e account: noindex. I campi già compilati non vengono toccati,
 * salvo la casella "Sovrascrivi".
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
if ( ! function_exists( 'perladetersivi_pagine_testo' ) || ! class_exists( 'WooCommerce' ) ) {
	wp_die( 'Servono il tema perladetersivi e WooCommerce attivi.' );
}

const PERLA_SITO = 'Perla Detersivi';

/**
 * Testo pulito e accorciato a parola intera.
 *
 * @param string $testo Testo (anche HTML).
 * @param int    $max   Lunghezza massima.
 */
function perla_corto( $testo, $max = 155 ) {
	$testo = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( html_entity_decode( (string) $testo, ENT_QUOTES, 'UTF-8' ) ) ) );
	if ( mb_strlen( $testo ) <= $max ) {
		return $testo;
	}
	$taglio = mb_substr( $testo, 0, $max - 1 );
	$taglio = preg_replace( '/\s+\S*$/u', '', $taglio );
	return rtrim( $taglio, ' ,;:.' ) . '…';
}

/**
 * Titolo con il nome del sito, se ci sta.
 *
 * @param string $titolo Titolo.
 */
function perla_titolo( $titolo ) {
	$pieno = $titolo . ' | ' . PERLA_SITO;
	return mb_strlen( $pieno ) <= 60 ? $pieno : $titolo;
}

/**
 * Descrizioni delle pagine (di testo, Kit & Novità, Schede ingredienti, Storia, Scuola, Contatti, Domande frequenti).
 */
function perla_descrizioni_testo() {
	return array(
		'informativa-privacy'            => 'Come Perla Detersivi tratta i dati personali di chi visita il sito, acquista online, si iscrive alla newsletter o ci scrive.',
		'cookie-policy'                  => 'Quali cookie usa il sito Perla Detersivi, a cosa servono e come puoi scegliere quali accettare.',
		'condizioni-di-vendita'          => 'Condizioni di vendita del negozio online Perla Detersivi: prezzi, pagamenti, spedizioni, recesso e garanzia.',
		'recesso'                        => 'Hai 14 giorni dalla consegna per recedere dal contratto: come fare, come restituire i prodotti e come ricevi il rimborso.',
		'dichiarazione-di-accessibilita' => 'Dichiarazione di accessibilità del sito Perla Detersivi: stato di conformità, contenuti non accessibili e come segnalarci un problema.',
		'schede-ingredienti'             => 'Le schede ingredienti dei prodotti Perla in PDF: ammorbidenti, candeggine, detersivi lavatrice e altri prodotti.',
		'kit'                            => 'Le novità Perla e i kit a prezzo unico con spedizione fissa: bucato, ammorbidenti concentrati e combo lavatrice + ammorbidente.',
		'la-nostra-storia'               => 'Perla, 75 anni di pulito di madre in figlia: la famiglia, le tappe, lo stabilimento di Giffoni Valle Piana e il metodo.',
		'scuola-del-pulito'              => 'La Scuola del Pulito Perla: guide brevi, tutorial e miti da sfatare per lavare, smacchiare e pulire casa nel modo giusto.',
		'contatti'                       => 'Contatta Perla Detersivi: servizio clienti, ordini e rivenditori, telefono e indirizzo dello stabilimento di Giffoni Valle Piana.',
		'spedizioni-e-consegne'          => 'Spedizioni Perla in tutta Italia: costi in base al peso, ordine minimo, supplementi per le isole e tempi di consegna.',
		'domande-frequenti'              => 'Le domande più frequenti su ordini, pagamenti, spedizioni, resi e uso dei prodotti Perla Detersivi.',
	);
}

/**
 * Tutto ciò che lo script scrive: tipo (post | term), id, etichetta, titolo, descrizione, robots.
 */
function perla_voci() {
	$voci = array();

	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		$voci[] = array( 'post', $home, 'Home', PERLA_SITO . ' | Detersivi e prodotti per la casa dal 1950', 'Detersivi per lavatrice, ammorbidenti, candeggine e prodotti per la casa Perla: il pulito profumato dal 1950. Scopri la collana e acquista online.', null );
	}

	$shop = wc_get_page_id( 'shop' );
	if ( $shop > 0 ) {
		$intro  = perladetersivi_field( 'negozio_hero_intro', perladetersivi_contenuti_negozio()['hero']['intro'], $shop );
		$voci[] = array( 'post', $shop, 'Negozio', perla_titolo( 'Tutti i prodotti' ), perla_corto( $intro ), null );
	}

	foreach ( perla_descrizioni_testo() as $slug => $descrizione ) {
		$pagina = get_page_by_path( $slug );
		if ( $pagina ) {
			$voci[] = array( 'post', $pagina->ID, 'Pagina ' . $pagina->post_title, perla_titolo( $pagina->post_title ), $descrizione, null );
		}
	}

	foreach ( array( 'cart', 'checkout', 'myaccount' ) as $wc ) {
		$id = wc_get_page_id( $wc );
		if ( $id > 0 ) {
			$voci[] = array( 'post', $id, 'Pagina ' . get_the_title( $id ), perla_titolo( get_the_title( $id ) ), '', array( 'noindex', 'nofollow' ) );
		}
	}

	$default = perladetersivi_categorie_default();
	$terms   = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$intro  = $term->description ? $term->description : ( $default[ $term->slug ]['intro'] ?? '' );
		$voci[] = array( 'term', $term->term_id, 'Categoria ' . $term->name, perla_titolo( $term->name . ': prodotti Perla' ), perla_corto( $intro ), null );
	}

	$articoli = get_posts(
		array(
			'post_type'      => 'perla_articolo',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);
	foreach ( $articoli as $post ) {
		$testo  = wp_strip_all_tags( has_excerpt( $post ) ? $post->post_excerpt : $post->post_content );
		$voci[] = array( 'post', $post->ID, 'Articolo ' . $post->post_title, perla_titolo( $post->post_title ), perla_corto( $testo ), null );
	}

	$prodotti = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	foreach ( $prodotti as $post ) {
		$breve = trim( wp_strip_all_tags( $post->post_excerpt ) );
		$cat   = get_the_terms( $post->ID, 'product_cat' );
		$cat   = is_array( $cat ) ? $cat[0] : null;
		if ( '' === $breve && $cat ) {
			$breve = $cat->description ? $cat->description : ( $default[ $cat->slug ]['intro'] ?? '' );
		}
		if ( preg_match( '/^\p{Lu}\p{Ll}/u', $breve ) ) {
			$breve = mb_strtolower( mb_substr( $breve, 0, 1 ) ) . mb_substr( $breve, 1 );
		}
		$descrizione = rtrim( $post->post_title . ': ' . $breve, ' :' );
		if ( mb_strlen( $descrizione ) < 110 ) {
			$descrizione = rtrim( $descrizione, '.' ) . '. Acquistalo online su ' . PERLA_SITO . '.';
		}
		$voci[] = array( 'post', $post->ID, 'Prodotto ' . $post->post_title, perla_titolo( $post->post_title ), perla_corto( $descrizione ), null );
	}

	return $voci;
}

/**
 * Valore attuale di un metadato.
 *
 * @param string $tipo post | term.
 * @param int    $id   ID.
 * @param string $key  Chiave.
 */
function perla_meta( $tipo, $id, $key ) {
	return 'term' === $tipo ? get_term_meta( $id, $key, true ) : get_post_meta( $id, $key, true );
}

/**
 * Applica.
 *
 * @param bool $sovrascrivi Sovrascrive i campi già compilati.
 */
function perla_applica( $sovrascrivi ) {
	$log = array();
	foreach ( perla_voci() as list( $tipo, $id, $label, $titolo, $descrizione, $robots ) ) {
		$set   = 'term' === $tipo ? 'update_term_meta' : 'update_post_meta';
		$fatto = array();
		foreach ( array(
			'rank_math_title'       => $titolo,
			'rank_math_description' => $descrizione,
		) as $key => $valore ) {
			if ( '' === $valore || ( ! $sovrascrivi && '' !== (string) perla_meta( $tipo, $id, $key ) ) ) {
				continue;
			}
			$set( $id, $key, $valore );
			$fatto[] = 'rank_math_title' === $key ? 'titolo' : 'descrizione';
		}
		if ( $robots ) {
			$set( $id, 'rank_math_robots', $robots );
			$fatto[] = 'noindex';
		}
		$log[] = $label . ': ' . ( $fatto ? implode( ', ', $fatto ) : 'già compilato, saltato' ) . '.';
	}
	return $log;
}

$log = array();
if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-metadati' );
	$log = perla_applica( ! empty( $_POST['sovrascrivi'] ) );
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Metadati SEO Perla</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 72rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		table { border-collapse: collapse; width: 100%; font-size: 13px; }
		th, td { text-align: left; padding: .35rem .6rem; border-bottom: 1px solid #E8ECF7; vertical-align: top; }
		.ok { color: #1F6B3C; } .skip { color: #4A5378; } .n { color: #4A5378; white-space: nowrap; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Metadati SEO (Rank Math)</h1>
	<p><strong>Fai un backup prima di applicare.</strong> <?php echo defined( 'RANK_MATH_VERSION' ) ? 'Rank Math è attivo.' : '<strong>Rank Math non è attivo:</strong> i metadati vengono salvati lo stesso e li legge quando lo attivi.'; ?> Quando hai finito, <strong>cancella</strong> <code>metadati.php</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong>Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li class="<?php echo false !== strpos( $riga, 'saltato' ) ? 'skip' : 'ok'; ?>"><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
		<p>Ora cancella lo script.</p>
	<?php else : ?>
		<table>
			<tr><th>Cosa</th><th>Titolo</th><th>Descrizione</th><th>Ora</th></tr>
			<?php foreach ( perla_voci() as list( $tipo, $id, $label, $titolo, $descrizione, $robots ) ) : ?>
				<?php $ora = (string) perla_meta( $tipo, $id, 'rank_math_title' ) . (string) perla_meta( $tipo, $id, 'rank_math_description' ); ?>
				<tr>
					<td><?php echo esc_html( $label ); ?></td>
					<td><?php echo esc_html( $titolo ); ?> <span class="n">(<?php echo (int) mb_strlen( $titolo ); ?>)</span></td>
					<td><?php echo $robots ? '<em>noindex</em>' : esc_html( $descrizione ) . ' <span class="n">(' . (int) mb_strlen( $descrizione ) . ')</span>'; ?></td>
					<td class="n"><?php echo '' === $ora ? 'vuoto' : 'compilato'; ?></td>
				</tr>
			<?php endforeach; ?>
		</table>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-metadati' ); ?>
			<p><label><input type="checkbox" name="sovrascrivi" value="1"> Sovrascrivi anche i campi già compilati</label></p>
			<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

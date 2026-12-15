<?php
/**
 * Carrello, spedizioni e kit (specifiche QCore §2-4) — una tantum, poi da cancellare.
 *
 * Va caricato nella root di WordPress e aperto da admin: mostra l'anteprima, poi "Applica".
 * Fare prima un backup. Va lanciato dopo aggiorna-catalogo.php (i kit leggono codici e pesi
 * dei prodotti). Si può rilanciare: aggiorna, non duplica.
 *
 * Fa: unità di peso kg e calcolo della spedizione; zona Italia con il metodo "Spedizione Perla
 * (a peso)" (gli altri metodi della zona vengono disattivati); categoria Kit e i 3 kit (prezzo,
 * peso = somma dei pezzi, contenuto in codici, spedizione fissa); numero di lavaggi dei prodotti
 * preso dall'etichetta ("37 lavaggi"); pagine Kit & Novità (/kit/) e Schede ingredienti.
 * Tariffe, supplementi, minimo e regole dei kit: Impostazioni globali > Negozio.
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
if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'perladetersivi_kit' ) ) {
	wp_die( 'Attiva WooCommerce e carica prima il tema aggiornato.' );
}

/**
 * I kit: nome, prezzo, spedizione fissa, contenuto [quantità, codice].
 */
function perla_kits() {
	return array(
		array( 'Kit Bucato 3 L', '13.40', '7,00', array( array( 1, '000043' ), array( 1, '000036' ), array( 1, '000012' ), array( 1, '000029' ) ) ),
		array( 'Kit Ammorbidente Concentrato', '12.00', '5,50', array( array( 2, '501106' ), array( 2, '501113' ), array( 2, '501120' ) ) ),
		array( 'Kit Combo', '13.20', '7,00', array( array( 1, '007400' ), array( 1, '800025' ), array( 1, '007523' ), array( 1, '800049' ), array( 1, '007172' ), array( 1, '800018' ) ) ),
	);
}

/**
 * Pagine da creare se mancano: slug => titolo.
 */
function perla_pagine() {
	return array(
		'kit'                => 'Kit & Novità',
		'schede-ingredienti' => 'Schede ingredienti',
	);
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
 * Peso e righe leggibili di un kit.
 *
 * @param array $contenuto Righe [quantità, codice].
 * @return array array( peso, pezzi, righe[], mancanti[] )
 */
function perla_kit_dati( $contenuto ) {
	$out = array( 0.0, 0, array(), array() );
	foreach ( $contenuto as list( $qty, $sku ) ) {
		$id      = wc_get_product_id_by_sku( $sku );
		$product = $id ? wc_get_product( $id ) : null;
		$out[1] += $qty;
		if ( ! $product ) {
			$out[3][] = $sku;
			$out[2][] = "{$qty} × {$sku} (non trovato)";
			continue;
		}
		$out[0]  += (float) $product->get_weight() * $qty;
		$out[2][] = "{$qty} × " . $product->get_name() . " ({$sku})";
	}
	return $out;
}

/**
 * Zona di spedizione con l'Italia, se c'è.
 *
 * @return WC_Shipping_Zone|null
 */
function perla_zona() {
	foreach ( WC_Shipping_Zones::get_zones() as $zona ) {
		foreach ( $zona['zone_locations'] as $luogo ) {
			if ( 'country' === $luogo->type && 'IT' === $luogo->code ) {
				return new WC_Shipping_Zone( $zona['id'] );
			}
		}
	}
	return null;
}

/**
 * Prodotti con "N lavaggi" nell'etichetta e il numero di lavaggi vuoto.
 *
 * @return array id => lavaggi
 */
function perla_lavaggi() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ) ) as $id ) {
		$etichetta = (string) get_post_meta( $id, 'prod_etichetta', true );
		if ( preg_match( '/(\d+)\s*lavaggi/i', $etichetta, $m ) && ! (int) get_post_meta( $id, 'prod_lavaggi', true ) ) {
			$out[ $id ] = (int) $m[1];
		}
	}
	return $out;
}

$log = array();

if ( isset( $_POST['applica'] ) ) {
	check_admin_referer( 'perla-configura' );

	update_option( 'woocommerce_weight_unit', 'kg' );
	update_option( 'woocommerce_calc_shipping', 'yes' );
	$log[] = 'Unità di peso kg, calcolo della spedizione attivo.';

	$zona = perla_zona();
	if ( ! $zona ) {
		$zona = new WC_Shipping_Zone();
		$zona->set_zone_name( 'Italia' );
		$zona->add_location( 'IT', 'country' );
		$zona->save();
		$log[] = 'Zona di spedizione Italia creata.';
	}
	$ha_metodo = false;
	foreach ( $zona->get_shipping_methods() as $metodo ) {
		if ( 'perladetersivi_peso' === $metodo->id ) {
			$ha_metodo = true;
		} elseif ( 'yes' === $metodo->enabled ) {
			$GLOBALS['wpdb']->update( $GLOBALS['wpdb']->prefix . 'woocommerce_shipping_zone_methods', array( 'is_enabled' => 0 ), array( 'instance_id' => $metodo->instance_id ) );
			$log[] = 'Zona ' . $zona->get_zone_name() . ': disattivato il metodo «' . $metodo->get_title() . '».';
		}
	}
	if ( ! $ha_metodo ) {
		$zona->add_shipping_method( 'perladetersivi_peso' );
		$log[] = 'Zona ' . $zona->get_zone_name() . ': aggiunta la Spedizione Perla (a peso).';
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );

	$term = get_term_by( 'slug', 'kit', 'product_cat' );
	if ( ! $term ) {
		$nuovo = wp_insert_term( 'Kit', 'product_cat', array( 'slug' => 'kit', 'description' => 'Prezzo unico e spedizione fissa.' ) );
		$term  = is_wp_error( $nuovo ) ? null : get_term( $nuovo['term_id'], 'product_cat' );
		if ( $term ) {
			update_term_meta( $term->term_id, 'order', 99 );
			$log[] = 'Categoria Kit creata.';
		}
	}

	foreach ( perla_kits() as $n => list( $nome, $prezzo, $spedizione, $contenuto ) ) {
		list( $peso, $pezzi, , $mancanti ) = perla_kit_dati( $contenuto );
		$post    = get_page_by_path( sanitize_title( $nome ), OBJECT, 'product' );
		$product = $post ? wc_get_product( $post->ID ) : new WC_Product_Simple();
		$nuovo   = ! $post;
		$product->set_name( $nome );
		if ( $nuovo ) {
			$product->set_slug( sanitize_title( $nome ) );
			$product->set_status( 'publish' );
		}
		$product->set_regular_price( $prezzo );
		$product->set_sale_price( '' );
		$product->set_weight( wc_format_decimal( $peso, 2 ) );
		$product->set_menu_order( $n );
		$product->set_stock_status( 'instock' );
		$product->set_short_description( sprintf( '%d pezzi · spedizione fissa %s €', $pezzi, $spedizione ) );
		if ( $term ) {
			$product->set_category_ids( array( $term->term_id ) );
		}
		$id = $product->save();
		perla_campo(
			'prod_kit_contenuto',
			implode(
				"\n",
				array_map(
					static function ( $riga ) {
						return $riga[0] . ' × ' . $riga[1];
					},
					$contenuto
				)
			),
			$id
		);
		perla_campo( 'prod_kit_spedizione', $spedizione, $id );
		perla_campo( 'prod_etichetta', 'Kit', $id );
		$log[] = $nome . ( $nuovo ? ': creato' : ': aggiornato' ) . ", {$pezzi} pezzi, " . str_replace( '.', ',', $prezzo ) . " €, spedizione fissa {$spedizione} €, peso " . wc_format_localized_decimal( $peso ) . ' kg.' . ( $mancanti ? ' Codici non trovati: ' . implode( ', ', $mancanti ) . '.' : '' );
	}

	foreach ( perla_lavaggi() as $id => $lavaggi ) {
		perla_campo( 'prod_lavaggi', $lavaggi, $id );
		$log[] = get_the_title( $id ) . ": {$lavaggi} lavaggi.";
	}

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

	flush_rewrite_rules( false );
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
$zona   = perla_zona();
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Configura carrello, spedizioni e kit</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 60rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		li { margin: .25rem 0; } .ok { color: #1F6B3C; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Carrello, spedizioni e kit</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Va lanciato dopo <code>aggiorna-catalogo.php</code>. Quando hai finito, <strong>cancella</strong> <code>configura-negozio.php</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong class="ok">Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
			<p>Tariffe, supplementi, ordine minimo e regole dei kit si cambiano in <strong>Pagine &gt; Impostazioni globali &gt; Negozio</strong>. Ora cancella lo script.</p>
		</div>
	<?php else : ?>
		<h2>Cosa farà</h2>
		<ul>
			<li>Unità di peso: kg (ora: <?php echo esc_html( get_option( 'woocommerce_weight_unit' ) ); ?>), calcolo della spedizione attivo.</li>
			<li>Zona di spedizione Italia: <?php echo $zona ? 'c’è (' . esc_html( $zona->get_zone_name() ) . ')' : 'da creare'; ?>, con la «Spedizione Perla (a peso)»; gli altri metodi della zona vengono disattivati.</li>
			<li>Categoria Kit: <?php echo get_term_by( 'slug', 'kit', 'product_cat' ) ? 'c’è' : 'da creare'; ?>.</li>
			<?php
			foreach ( perla_kits() as list( $nome, $prezzo, $spedizione, $contenuto ) ) :
				list( $peso, $pezzi, $righe ) = perla_kit_dati( $contenuto );
				?>
				<li><strong><?php echo esc_html( $nome ); ?></strong> (<?php echo get_page_by_path( sanitize_title( $nome ), OBJECT, 'product' ) ? 'c’è, si aggiorna' : 'da creare'; ?>): <?php echo esc_html( str_replace( '.', ',', $prezzo ) ); ?> €, spedizione fissa <?php echo esc_html( $spedizione ); ?> €, <?php echo (int) $pezzi; ?> pezzi, peso <?php echo esc_html( wc_format_localized_decimal( $peso ) ); ?> kg — <?php echo esc_html( implode( ', ', $righe ) ); ?></li>
			<?php endforeach; ?>
			<li>Lavaggi dall’etichetta: <?php echo count( perla_lavaggi() ); ?> prodotti.</li>
			<?php foreach ( perla_pagine() as $slug => $titolo ) : ?>
				<li>Pagina <?php echo esc_html( $titolo ); ?> (/<?php echo esc_html( $slug ); ?>/): <?php echo get_page_by_path( $slug ) ? 'c’è' : 'da creare'; ?>.</li>
			<?php endforeach; ?>
		</ul>
		<p>Le foto dei kit non ci sono ancora (mockup di Francesco): finché non le carichi in WooCommerce compare un segnaposto.</p>
		<form method="post">
			<?php wp_nonce_field( 'perla-configura' ); ?>
			<button name="applica" value="1" style="<?php echo esc_attr( $button ); ?>">Applica</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

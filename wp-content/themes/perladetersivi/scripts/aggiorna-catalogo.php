<?php
/**
 * Allinea il catalogo al listino (specifiche QCore §1) — una tantum, poi da cancellare.
 *
 * Va caricato nella root di WordPress insieme alla cartella aggiorna-catalogo/ (foto),
 * aperto da admin: mostra l'anteprima, poi "Applica" (a blocchi). Fare prima un backup.
 * Va lanciato dopo crea-negozio.php.
 *
 * Per ogni riga del listino: nome, codice articolo (SKU), formato, prezzo, peso provvisorio
 * (= litri del formato) e foto nuova. Rinomina i prodotti indicati (anche l'indirizzo),
 * trasforma in prodotti con formati quelli con più righe, crea i prodotti mancanti.
 * Si può rilanciare: aggiorna, non duplica.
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
if ( ! class_exists( 'WooCommerce' ) ) {
	wp_die( 'Attiva WooCommerce prima di lanciare lo script.' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

const PERLA_BLOCCO = 8;

/**
 * Listino: nome, categoria, nome attuale se va rinominato, righe [codice, formato, prezzo, foto].
 * Più righe = prodotto con formati. Prezzo vuoto = non acquistabile ("Presto disponibile online").
 */
function perla_listino() {
	return array(
		array( 'Lavatrice Igienizzante Classico', 'lavatrice', '', array( array( '007110', '1,85 L', '2.30', 'lavatrice-igienizzante-classico' ) ) ),
		array( 'Lavatrice Igienizzante Cenere Attiva', 'lavatrice', '', array( array( '007127', '1,85 L', '2.30', 'lavatrice-igienizzante-cenere-attiva' ) ) ),
		array( 'Lavatrice Igienizzante Marsiglia', 'lavatrice', '', array( array( '007189', '1,85 L', '2.30', 'lavatrice-igienizzante-marsiglia' ) ) ),
		array( 'Lavatrice Igienizzante Lavanda', 'lavatrice', '', array( array( '007134', '1,85 L', '2.30', 'lavatrice-igienizzante-lavanda' ) ) ),
		array( 'Lavatrice Igienizzante Nero Vivo', 'lavatrice', '', array( array( '007196', '1,85 L', '2.30', 'lavatrice-igienizzante-nero-vivo' ) ) ),
		array( 'Lavatrice Igienizzante Muschio Bianco e More', 'lavatrice', '', array( array( '007172', '1,85 L', '2.30', 'lavatrice-igienizzante-muschio-bianco-e-more' ) ) ),
		array( 'Lavatrice Igienizzante Deofresh', 'lavatrice', '', array( array( '007158', '1,85 L', '2.30', 'lavatrice-igienizzante-deofresh' ) ) ),
		array( 'Lavatrice Igienizzante Tropical', 'lavatrice', '', array( array( '007301', '1,85 L', '2.30', 'lavatrice-igienizzante-tropical' ) ) ),
		array( 'Lavatrice Igienizzante Multicolor', 'lavatrice', '', array( array( '007202', '1,85 L', '2.30', 'lavatrice-igienizzante-multicolor' ) ) ),
		array( 'Lavatrice Form Igienizzante', 'lavatrice', '', array( array( '007233', '1,85 L', '2.30', 'lavatrice-form-igienizzante' ) ) ),
		array( 'Lavatrice Sapone Gel', 'lavatrice', '', array( array( '008520', '1,85 L', '2.30', 'lavatrice-sapone-gel' ) ) ),
		array( 'Lavatrice Igienizzante Bianco Latte', 'lavatrice', '', array( array( '007523', '1,85 L', '2.30', 'lavatrice-igienizzante-bianco-latte' ) ) ),
		array( 'Lavatrice Igienizzante Fior di Loto', 'lavatrice', '', array( array( '007400', '1,85 L', '2.30', 'lavatrice-igienizzante-fior-di-loto' ) ) ),
		array( 'Lavatrice Igienizzante Intenso', 'lavatrice', '', array( array( '000012', '3 L', '3.60', 'lavatrice-igienizzante-intenso' ) ) ),
		array( 'Lavatrice Igienizzante Soffice Dolcezza', 'lavatrice', '', array( array( '000043', '3 L', '3.60', 'lavatrice-igienizzante-soffice-dolcezza' ) ) ),
		array( 'Lavatrice Cicli Brevi', 'lavatrice', '', array( array( '200160', '1,7 L', '2.30', '' ) ) ),
		array( 'Lavatrice Incanto Stellato', 'lavatrice', '', array( array( '', '1,85 L', '', '' ) ) ),

		array( 'Ammorbidente Incanto Stellato', 'ammorbidenti', '', array( array( '', '1,85 L', '2.10', '' ) ) ),
		array( 'Ammorbidente Bosco Incantato', 'ammorbidenti', '', array( array( '800018', '1,85 L', '2.10', 'ammorbidente-bosco-incantato' ) ) ),
		array( 'Ammorbidente Magico Fior di Loto', 'ammorbidenti', '', array( array( '800025', '1,85 L', '2.10', 'ammorbidente-magico-fior-di-loto' ) ) ),
		array( 'Ammorbidente Bianco Latte', 'ammorbidenti', '', array( array( '800049', '1,85 L', '2.10', 'ammorbidente-bianco-latte' ) ) ),
		array( 'Ammorbidente Intenso', 'ammorbidenti', '', array( array( '000029', '3 L', '3.10', 'ammorbidente-intenso' ) ) ),
		array( 'Ammorbidente Soffice Dolcezza', 'ammorbidenti', '', array( array( '000036', '3 L', '3.10', 'ammorbidente-soffice-dolcezza' ) ) ),

		array( 'Lady Perla Ammorbidente Polvere di Stelle', 'lady-perla-bucato', '', array( array( '501106', '1 L', '2.00', 'lady-perla-ammorbidente-polvere-di-stelle' ) ) ),
		array( 'Lady Perla Ammorbidente Blu Oceano', 'lady-perla-bucato', '', array( array( '501120', '1 L', '2.00', 'lady-perla-ammorbidente-blu-oceano' ) ) ),
		array( 'Lady Perla Ammorbidente Fresco Polare', 'lady-perla-bucato', '', array( array( '501113', '1 L', '2.00', 'lady-perla-ammorbidente-fresco-polare' ) ) ),
		array( 'Lady Perla Lavatrice', 'lady-perla-bucato', '', array( array( '', '', '', 'lady-perla-lavatrice' ) ) ),

		array( 'Candeggina Delicata', 'candeggine', '', array( array( '001446', '2 L', '1.60', 'candeggina-delicata' ) ) ),
		array( 'Candeggina Delicata Freschezza Alpina', 'candeggine', '', array( array( '001415', '2 L', '1.60', 'candeggina-delicata-freschezza-alpina' ) ) ),
		array( 'Additivo Igienizzante per il bucato', 'candeggine', '', array( array( '001606', '2 L', '2.00', 'additivo-igienizzante-per-il-bucato' ) ) ),
		array(
			'Super Candeggina',
			'candeggine',
			'',
			array(
				array( '000173', '2 L', '1.40', 'super-candeggina-2l' ),
				array( '000159', '3 L', '1.60', 'super-candeggina-3l' ),
			),
		),
		array( 'Super Candeggina Profumata', 'candeggine', '', array( array( '032006', '2 L', '1.40', 'super-candeggina-profumata' ) ) ),
		array( 'Gel Igienizzante con candeggina', 'candeggine', '', array( array( '001989', '0,9 L', '1.10', 'gel-igienizzante-con-candeggina' ) ) ),
		array( 'Candeggina Gel Spray', 'candeggine', '', array( array( '002092', '0,75 L', '1.58', 'candeggina-gel-spray' ) ) ),

		array(
			'Pavimenti Agrumi di Costiera',
			'pavimenti',
			'Pavimenti Agrumi',
			array(
				array( '900015', '1 L', '1.20', 'pavimenti-agrumi-di-costiera-1l' ),
				array( '302017', '3 L', '2.50', 'pavimenti-agrumi-di-costiera-3l' ),
			),
		),
		array(
			'Pavimenti Tramonto Rosso',
			'pavimenti',
			'Pavimenti Tramonto',
			array(
				array( '000005', '1 L', '1.20', 'pavimenti-tramonto-rosso-1l' ),
				array( '302093', '3 L', '2.50', 'pavimenti-tramonto-rosso-3l' ),
			),
		),
		array(
			'Pavimenti Lavanda di Provenza',
			'pavimenti',
			'Pavimenti Lavanda',
			array(
				array( '000456', '1 L', '1.20', 'pavimenti-lavanda-di-provenza-1l' ),
				array( '302031', '3 L', '2.50', 'pavimenti-lavanda-di-provenza-3l' ),
			),
		),
		array( 'Pavimenti Elimina Odori', 'pavimenti', '', array( array( '900206', '1 L', '1.20', 'pavimenti-elimina-odori' ) ) ),
		array( 'Pavimenti Fior di Loto', 'pavimenti', '', array( array( '000425', '1 L', '1.20', 'pavimenti-fior-di-loto' ) ) ),
		array( 'Pavimenti Brezza Marina', 'pavimenti', '', array( array( '000432', '1 L', '1.20', 'pavimenti-brezza-marina' ) ) ),
		array( 'Form Pavimenti Igienizzante', 'pavimenti', '', array( array( '302024', '3 L', '2.50', 'form-pavimenti-igienizzante' ) ) ),
		array( 'Ammoniaca Detergente', 'pavimenti', '', array( array( '007073', '2 L', '1.50', 'ammoniaca-detergente' ) ) ),

		array( 'Detergente Multiuso Spray', 'spray-multiuso', '', array( array( '020621', '0,75 L', '1.40', 'detergente-multiuso-spray' ) ) ),
		array( 'Sapone Multiuso Spray', 'spray-multiuso', '', array( array( '008537', '0,75 L', '1.70', 'sapone-multiuso-spray' ) ) ),
		array( 'Sgrassatore Marsiglia Spray', 'spray-multiuso', '', array( array( '015085', '0,75 L', '1.40', 'sgrassatore-marsiglia-spray' ) ) ),
		array( 'Vetri e Multiuso Spray', 'spray-multiuso', '', array( array( '020980', '0,75 L', '1.40', 'vetri-e-multiuso-spray' ) ) ),
		array( 'Deo+Perla Anticalcare Spray', 'spray-multiuso', '', array( array( '020997', '0,75 L', '1.40', 'deo-perla-anticalcare-spray' ) ) ),

		array( 'Piatti Aceto', 'cura-della-casa', '', array( array( '032211', '1 L', '1.80', 'piatti-aceto' ) ) ),
		array(
			'Piatti Limone',
			'cura-della-casa',
			'',
			array(
				array( '032204', '1 L', '1.80', 'piatti-limone-1l' ),
				array( '302048', '3 L', '2.78', 'piatti-limone-3l' ),
			),
		),
		array( 'WC Gel Disincrostante', 'cura-della-casa', 'WC Gel', array( array( '302079', '0,75 L', '1.40', 'wc-gel-disincrostante' ) ) ),
		array( 'Anticalcare Liquido', 'cura-della-casa', 'Anticalcare', array( array( '810109', '0,75 L', '1.48', 'anticalcare-liquido' ) ) ),
		array( 'Disgorgante Liquido', 'cura-della-casa', 'Disgorgante Gel', array( array( '302062', '1 L', '1.48', 'disgorgante-liquido' ) ) ),
		array( 'Acqua Demineralizzata', 'cura-della-casa', '', array( array( '302055', '3 L', '1.44', 'acqua-demineralizzata' ) ) ),
	);
}

/**
 * Correzioni di testo dalla tabella (§1 e §8): nome => [campo => valore].
 */
function perla_correzioni() {
	return array(
		'Lavatrice Igienizzante Nero Vivo' => array( 'prod_etichetta' => '' ),
		'Lavatrice Igienizzante Tropical'  => array( 'excerpt' => 'Con molecola elimina odori.' ),
	);
}

/**
 * Peso provvisorio in kg = litri del formato.
 *
 * @param string $formato Es. "1,85 L".
 */
function perla_peso( $formato ) {
	return preg_match( '/([\d,.]+)\s*L/i', $formato, $m ) ? str_replace( ',', '.', $m[1] ) : '';
}

/**
 * Prodotto esistente: per nome attuale (o vecchio) e poi per SKU.
 *
 * @param array $riga Riga del listino.
 */
function perla_trova( $riga ) {
	list( $nome, , $vecchio, $righe ) = $riga;
	foreach ( array_filter( array( $nome, $vecchio ) ) as $n ) {
		$post = get_page_by_path( sanitize_title( $n ), OBJECT, 'product' );
		if ( $post ) {
			return $post->ID;
		}
	}
	foreach ( $righe as $r ) {
		$id = $r[0] ? wc_get_product_id_by_sku( $r[0] ) : 0;
		if ( $id ) {
			$p = wc_get_product( $id );
			return $p && $p->get_parent_id() ? $p->get_parent_id() : $id;
		}
	}
	return 0;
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
 * Foto dalla cartella aggiorna-catalogo/ (caricata una sola volta).
 *
 * @param string $file Nome senza estensione.
 * @param string $alt  Testo alternativo.
 */
function perla_foto( $file, $alt ) {
	$file = $file ? $file . '.webp' : '';
	$path = __DIR__ . '/aggiorna-catalogo/' . $file;
	if ( ! $file || ! file_exists( $path ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_perla_file',
			'meta_value'  => 'catalogo/' . $file,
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
	update_post_meta( $id, '_perla_file', 'catalogo/' . $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * SKU senza errori se è già usato da un altro prodotto.
 *
 * @param WC_Product $product Prodotto.
 * @param string     $sku     Codice.
 * @param array      $log     Log.
 */
function perla_sku( $product, $sku, &$log ) {
	try {
		$product->set_sku( $sku );
	} catch ( WC_Data_Exception $e ) {
		$log[] = $product->get_name() . ": codice {$sku} già usato da un altro prodotto, saltato.";
	}
}

/**
 * Applica una riga del listino.
 *
 * @param array $riga Riga.
 * @return array Log.
 */
function perla_applica_riga( $riga ) {
	list( $nome, $cat, , $righe ) = $riga;
	$log  = array();
	$id   = perla_trova( $riga );
	$term = get_term_by( 'slug', $cat, 'product_cat' );
	$tipo = count( $righe ) > 1 ? 'variable' : 'simple';

	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'product',
				'post_status' => 'publish',
				'post_title'  => $nome,
				'post_name'   => sanitize_title( $nome ),
			)
		);
		if ( is_wp_error( $id ) ) {
			return array( "{$nome}: errore, " . $id->get_error_message() );
		}
		if ( $term ) {
			wp_set_object_terms( $id, array( $term->term_id ), 'product_cat' );
		}
		$log[] = "{$nome}: creato.";
	} elseif ( get_the_title( $id ) !== $nome ) {
		$log[] = get_the_title( $id ) . " → {$nome}: rinominato.";
		wp_update_post(
			array(
				'ID'         => $id,
				'post_title' => $nome,
				'post_name'  => sanitize_title( $nome ),
			)
		);
	}

	wp_set_object_terms( $id, $tipo, 'product_type' );
	wc_delete_product_transients( $id );

	if ( 'simple' === $tipo ) {
		list( $sku, $formato, $prezzo, $foto ) = $righe[0];
		$product = new WC_Product_Simple( $id );
		$product->set_name( $nome );
		perla_sku( $product, $sku, $log );
		$product->set_regular_price( $prezzo );
		$product->set_sale_price( '' );
		$product->set_weight( perla_peso( $formato ) );
		$product->set_stock_status( 'instock' );
		$img = perla_foto( $foto, $nome );
		if ( $img ) {
			$product->set_image_id( $img );
		}
		$product->save();
		perla_campo( 'prod_formato', $formato, $id );
		$log[] = "{$nome}: " . implode( ', ', array_filter( array( $sku ? "codice {$sku}" : 'senza codice', $formato, $prezzo ? str_replace( '.', ',', $prezzo ) . ' €' : 'senza prezzo', $img ? 'foto nuova' : '' ) ) ) . '.';
	} else {
		$formati = wp_list_pluck( $righe, 1 );
		$product = new WC_Product_Variable( $id );
		$product->set_name( $nome );
		$product->set_sku( '' );
		$product->set_regular_price( '' );
		$product->set_sale_price( '' );
		$product->set_weight( '' );
		$attr = new WC_Product_Attribute();
		$attr->set_id( 0 );
		$attr->set_name( 'Formato' );
		$attr->set_options( $formati );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$product->set_attributes( array( $attr ) );
		$product->set_default_attributes( array( 'formato' => $formati[0] ) );
		$first = perla_foto( $righe[0][3], $nome . ' ' . $righe[0][1] );
		if ( $first ) {
			$product->set_image_id( $first );
		}
		$product->save();
		perla_campo( 'prod_formato', '', $id );

		$esistenti = array();
		foreach ( $product->get_children() as $child ) {
			$v = wc_get_product( $child );
			if ( $v ) {
				$esistenti[ $v->get_attribute( 'formato' ) ] = $v;
			}
		}
		foreach ( $righe as $n => list( $sku, $formato, $prezzo, $foto ) ) {
			$var = $esistenti[ $formato ] ?? new WC_Product_Variation();
			$var->set_parent_id( $id );
			$var->set_attributes( array( 'formato' => $formato ) );
			$var->set_menu_order( $n );
			perla_sku( $var, $sku, $log );
			$var->set_regular_price( $prezzo );
			$var->set_sale_price( '' );
			$var->set_weight( perla_peso( $formato ) );
			$var->set_stock_status( 'instock' );
			$var->set_status( 'publish' );
			$img = perla_foto( $foto, $nome . ' ' . $formato );
			if ( $img ) {
				$var->set_image_id( $img );
			}
			$var->save();
			$log[] = "{$nome} {$formato}: codice {$sku}, " . str_replace( '.', ',', $prezzo ) . ' €' . ( $img ? ', foto nuova' : '' ) . '.';
		}
		WC_Product_Variable::sync( $id );
	}

	foreach ( perla_correzioni()[ $nome ] ?? array() as $campo => $valore ) {
		if ( 'excerpt' === $campo ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_excerpt' => $valore,
				)
			);
		} else {
			perla_campo( $campo, $valore, $id );
		}
		$log[] = "{$nome}: corretto {$campo}.";
	}

	wc_delete_product_transients( $id );
	return $log;
}

$passo  = isset( $_POST['passo'] ) ? sanitize_key( $_POST['passo'] ) : '';
$da     = isset( $_POST['da'] ) ? max( 0, (int) $_POST['da'] ) : 0;
$righe  = perla_listino();
$totale = count( $righe );
$log    = array();

if ( 'catalogo' === $passo ) {
	check_admin_referer( 'perla-catalogo' );
	wp_raise_memory_limit( 'admin' );
	set_time_limit( 300 );
	foreach ( array_slice( $righe, $da, PERLA_BLOCCO ) as $riga ) {
		$log = array_merge( $log, perla_applica_riga( $riga ) );
	}
	$da += PERLA_BLOCCO;
	if ( $da >= $totale ) {
		flush_rewrite_rules( false );
	}
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Aggiorna il catalogo Perla</title>
	<style>
		body { font: 15px/1.55 system-ui, sans-serif; color: #121A3D; background: #F4F6FC; margin: 0; padding: 2rem; }
		main { max-width: 72rem; margin: auto; background: #fff; border-radius: 1.5rem; padding: 2rem 2.5rem; }
		table { border-collapse: collapse; width: 100%; font-size: 13px; }
		th, td { text-align: left; padding: .35rem .6rem; border-bottom: 1px solid #E8ECF7; vertical-align: top; }
		.ok { color: #1F6B3C; } .skip { color: #4A5378; } code { background: #E8ECF7; padding: 0 .3rem; border-radius: .3rem; }
		.box { background: #F4F6FC; border-radius: 1rem; padding: 1rem 1.25rem; margin: 1.25rem 0; }
	</style>
</head>
<body>
<main>
	<h1>Aggiorna il catalogo Perla (listino)</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Va lanciato dopo <code>crea-negozio.php</code>. Quando hai finito, <strong>cancella</strong> <code>aggiorna-catalogo.php</code> e la cartella <code>aggiorna-catalogo/</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong>Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li class="<?php echo false !== strpos( $riga, 'saltat' ) ? 'skip' : 'ok'; ?>"><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
	<?php endif; ?>

	<?php if ( 'catalogo' === $passo && $da < $totale ) : ?>
		<form method="post">
			<?php wp_nonce_field( 'perla-catalogo' ); ?>
			<input type="hidden" name="passo" value="catalogo"><input type="hidden" name="da" value="<?php echo (int) $da; ?>">
			<p>Prodotti fatti: <?php echo (int) $da; ?> di <?php echo (int) $totale; ?>.</p>
			<button style="<?php echo esc_attr( $button ); ?>">Continua</button>
		</form>
	<?php elseif ( 'catalogo' === $passo ) : ?>
		<p class="ok"><strong>Tutto fatto.</strong> Apri <a href="<?php echo esc_url( home_url( '/negozio/' ) ); ?>">/negozio/</a>. Se un indirizzo dà 404, salva una volta Impostazioni &gt; Permalink. Ora cancella lo script.</p>
	<?php else : ?>
		<table>
			<tr><th>Prodotto</th><th>Categoria</th><th>Codice</th><th>Formato</th><th>Prezzo</th><th>Peso</th><th>Foto</th><th>Ora</th></tr>
			<?php foreach ( $righe as $riga ) : ?>
				<?php
				list( $nome, $cat, $vecchio, $formati ) = $riga;
				$id = perla_trova( $riga );
				$ora = ! $id ? 'da creare' : ( get_the_title( $id ) !== $nome ? 'da rinominare (' . get_the_title( $id ) . ')' : 'c’è' );
				if ( count( $formati ) > 1 ) {
					$ora .= ', con formati';
				}
				foreach ( $formati as $n => list( $sku, $formato, $prezzo, $foto ) ) :
					?>
					<tr>
						<td><?php echo 0 === $n ? esc_html( $nome ) : ''; ?></td>
						<td><?php echo 0 === $n ? esc_html( $cat ) : ''; ?></td>
						<td><?php echo esc_html( $sku ? $sku : '—' ); ?></td>
						<td><?php echo esc_html( $formato ? $formato : '—' ); ?></td>
						<td><?php echo esc_html( $prezzo ? str_replace( '.', ',', $prezzo ) . ' €' : 'Presto disponibile' ); ?></td>
						<td><?php echo esc_html( perla_peso( $formato ) ? str_replace( '.', ',', perla_peso( $formato ) ) . ' kg' : '—' ); ?></td>
						<td><?php echo $foto && file_exists( __DIR__ . '/aggiorna-catalogo/' . $foto . '.webp' ) ? 'nuova' : ( $foto ? '<strong>manca il file</strong>' : 'resta' ); ?></td>
						<td><?php echo 0 === $n ? esc_html( $ora ) : ''; ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endforeach; ?>
		</table>
		<p>Peso provvisorio = litri del formato. Prezzo vuoto = scheda online con «Presto disponibile online». Senza foto nuova resta quella attuale.</p>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-catalogo' ); ?>
			<input type="hidden" name="passo" value="catalogo"><input type="hidden" name="da" value="0">
			<button style="<?php echo esc_attr( $button ); ?>">Applica (<?php echo (int) $totale; ?> prodotti, a blocchi di <?php echo (int) PERLA_BLOCCO; ?>)</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

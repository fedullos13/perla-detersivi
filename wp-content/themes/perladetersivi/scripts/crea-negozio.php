<?php
/**
 * Prepara il negozio (una tantum, poi da cancellare).
 *
 * Va caricato nella root di WordPress insieme alla cartella crea-negozio/ (foto),
 * aperto da admin: mostra l'anteprima, poi "Applica". Fare prima un backup.
 *
 * 1. Impostazioni: negozio online (facoltativo), pagina Home (creata se manca) come homepage statica, valuta e formato prezzi, paese, URL del negozio
 *    (/negozio/{categoria}/{prodotto}/), pagina "Impostazioni globali".
 * 2. Pagine WooCommerce: shop, cart, checkout, my-account → negozio, carrello, pagamento,
 *    mio-account (con gli shortcode classici).
 * 3. Le 7 categorie del mockup, in ordine, con intro e domande delle FAQ.
 * 4. I 51 prodotti del mockup con foto, testo breve, etichetta (a blocchi di 10).
 *
 * Non tocca ciò che esiste già (categorie e prodotti con lo stesso slug vengono saltati).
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

const PERLA_BLOCCO = 10;

/**
 * Categorie: slug => nome. L'intro e le FAQ vengono dal tema (perladetersivi_categorie_default).
 */
function perla_categorie() {
	return array(
		'lavatrice'         => 'Lavatrice',
		'ammorbidenti'      => 'Ammorbidenti',
		'lady-perla-bucato' => 'Lady Perla Bucato',
		'candeggine'        => 'Candeggine',
		'pavimenti'         => 'Pavimenti',
		'spray-multiuso'    => 'Spray multiuso',
		'cura-della-casa'   => 'Cura della casa',
	);
}

/**
 * Prodotti: nome, categoria, foto, etichetta, testo breve, prezzo (vuoto = da fornire), in evidenza.
 */
function perla_prodotti() {
	return array(
		array( 'Lavatrice Igienizzante Classico', 'lavatrice', 'lavatrice-classico.webp', '37 lavaggi', 'Con ammorbidente. Igiene profonda, attivo a freddo.', '', true ),
		array( 'Lavatrice Igienizzante Cenere Attiva', 'lavatrice', 'lavatrice-cenere-attiva.webp', '37 lavaggi', 'Igiene profonda, attivo a freddo.', '', false ),
		array( 'Lavatrice Igienizzante Marsiglia', 'lavatrice', 'lavatrice-marsiglia.webp', '37 lavaggi', 'La forza naturale del sapone.', '', false ),
		array( 'Lavatrice Igienizzante Lavanda', 'lavatrice', 'lavatrice-lavanda.webp', '37 lavaggi', 'Igiene profonda, attivo a freddo.', '', false ),
		array( 'Lavatrice Igienizzante Nero Vivo', 'lavatrice', 'lavatrice-nero-vivo.webp', '37 lavaggi', 'Azione scioglimacchia, attivo a freddo.', '', false ),
		array( 'Lavatrice Igienizzante Muschio Bianco e More', 'lavatrice', 'lavatrice-muschio-bianco-more.webp', '37 lavaggi', 'Con molecola elimina odori.', '', false ),
		array( 'Lavatrice Igienizzante Deofresh', 'lavatrice', 'lavatrice-deofresh.webp', '37 lavaggi', 'Con profumo di aloe vera e molecola elimina odori.', '', false ),
		array( 'Lavatrice Igienizzante Tropical', 'lavatrice', 'lavatrice-tropical.webp', '37 lavaggi', 'Dermatologicamente testato, con molecola elimina odori.', '', true ),
		array( 'Lavatrice Igienizzante Multicolor', 'lavatrice', 'lavatrice-multicolor.webp', '37 lavaggi', 'Protegge i colori, anche per capi neri.', '', false ),
		array( 'Lavatrice Form Igienizzante', 'lavatrice', 'lavatrice-form.webp', '37 lavaggi', 'Con olio di tea tree.', '', false ),
		array( 'Lavatrice Sapone Gel', 'lavatrice', 'lavatrice-sapone-gel.webp', '40 lavaggi', 'Con il potere dell’antico sapone.', '', false ),
		array( 'Lavatrice Igienizzante Bianco Latte', 'lavatrice', 'lavatrice-bianco-latte.webp', '37 lavaggi', 'Azione odor stop, attivo a freddo.', '', false ),
		array( 'Lavatrice Igienizzante Fior di Loto', 'lavatrice', 'lavatrice-fior-di-loto.webp', '37 lavaggi', 'Profumoso. Igiene profonda, attivo a freddo.', '', true ),
		array( 'Lavatrice Igienizzante Intenso', 'lavatrice', 'lavatrice-intenso.webp', '60 lavaggi', 'Formato convenienza. Igiene profonda, attiva a freddo.', '', false ),
		array( 'Lavatrice Igienizzante Soffice Dolcezza', 'lavatrice', 'lavatrice-soffice-dolcezza.webp', '60 lavaggi', 'Formato convenienza. Igiene profonda, attiva a freddo.', '', false ),
		array( 'Ammorbidente Incanto Stellato', 'ammorbidenti', 'amm-incanto-stellato-flacone.webp', 'Edizione limitata', 'Anice e fiori di sambuco.', '2.10', false ),
		array( 'Ammorbidente Bosco Incantato', 'ammorbidenti', 'amm-bosco-incantato.webp', 'Novità', '', '2.10', false ),
		array( 'Ammorbidente Magico Fior di Loto', 'ammorbidenti', 'amm-magico-fior-di-loto.webp', '', '', '2.10', true ),
		array( 'Ammorbidente Bianco Latte', 'ammorbidenti', 'amm-bianco-latte.webp', '', '', '', false ),
		array( 'Ammorbidente Intenso', 'ammorbidenti', 'amm-intenso.webp', '60 lavaggi', 'Morbidezza avvolgente, profumo intenso.', '', false ),
		array( 'Ammorbidente Soffice Dolcezza', 'ammorbidenti', 'amm-soffice-dolcezza.webp', '60 lavaggi', 'Morbidezza avvolgente, profumo intenso.', '', false ),
		array( 'Lady Perla Lavatrice', 'lady-perla-bucato', 'lady-perla-lavatrice.webp', '', '', '', false ),
		array( 'Lady Perla Ammorbidente Blu Oceano', 'lady-perla-bucato', 'lady-perla-blu-oceano.webp', '', '', '', false ),
		array( 'Lady Perla Ammorbidente Polvere di Stelle', 'lady-perla-bucato', 'lady-perla-polvere-di-stelle.webp', '', '', '', false ),
		array( 'Lady Perla Ammorbidente Fresco Polare', 'lady-perla-bucato', 'lady-perla-fresco-polare.webp', '50 lavaggi', 'Concentrato. Il profumo con la scia.', '', false ),
		array( 'Candeggina Delicata', 'candeggine', 'candeggina-delicata.webp', '', '', '', false ),
		array( 'Candeggina Delicata Freschezza Alpina', 'candeggine', 'candeggina-delicata-alpina.webp', '2 L', 'Ossigeno attivo, efficace sulle macchie.', '', false ),
		array( 'Additivo Igienizzante per il bucato', 'candeggine', 'additivo-igienizzante.webp', '2 L', 'Smacchia, elimina i cattivi odori. Attivo già a 30°.', '', false ),
		array( 'Super Candeggina', 'candeggine', 'super-candeggina.webp', '', '', '', false ),
		array( 'Super Candeggina Profumata', 'candeggine', 'super-candeggina-profumata.webp', '2 L', 'Bucato e casa: igienizza, smacchia, sbianca.', '', false ),
		array( 'Gel Igienizzante con candeggina', 'candeggine', 'candeggina-gel.webp', '', '', '', false ),
		array( 'Candeggina Gel Spray', 'candeggine', 'candeggina-gel-spray.webp', '', 'Sgrassa, igienizza, rimuove la muffa.', '', false ),
		array( 'Pavimenti Agrumi', 'pavimenti', 'pavimenti-agrumi.webp', '', '', '', false ),
		array( 'Pavimenti Tramonto', 'pavimenti', 'pavimenti-tramonto.webp', '', '', '', false ),
		array( 'Pavimenti Lavanda', 'pavimenti', 'pavimenti-lavanda.webp', '', '', '', false ),
		array( 'Pavimenti Fior di Loto', 'pavimenti', 'pavimenti-fior-di-loto.webp', 'Con alcol', 'Pulito brillante senza risciacquo.', '', false ),
		array( 'Pavimenti Brezza Marina', 'pavimenti', 'pavimenti-brezza-marina.webp', 'Con alcol', 'Pulito brillante senza risciacquo.', '', false ),
		array( 'Pavimenti Elimina Odori', 'pavimenti', 'pavimenti-elimina-odori.webp', 'Con alcol', 'Per gli amici a 4 zampe, profumo di menta.', '', false ),
		array( 'Form Pavimenti Igienizzante', 'pavimenti', 'pavimenti-form.webp', '3 L', 'Protezione, brillantezza, detergenza.', '', false ),
		array( 'Ammoniaca Detergente', 'pavimenti', 'ammoniaca-detergente.webp', '2 L', 'Pavimenti e superfici, al talco. Senza risciacquo.', '', false ),
		array( 'Detergente Multiuso Spray', 'spray-multiuso', 'spray-detergente-multiuso.webp', '', '', '', false ),
		array( 'Sapone Multiuso Spray', 'spray-multiuso', 'sapone-multiuso-spray.webp', '', 'Sgrassa e smacchia.', '', false ),
		array( 'Sgrassatore Marsiglia Spray', 'spray-multiuso', 'spray-sgrassatore-marsiglia.webp', '', '', '', false ),
		array( 'Vetri e Multiuso Spray', 'spray-multiuso', 'spray-vetri.webp', '', '', '', false ),
		array( 'Deo+Perla Anticalcare Spray', 'spray-multiuso', 'anticalcare-spray.webp', '', 'Detergente igienizzante.', '', false ),
		array( 'Piatti Aceto', 'cura-della-casa', 'piatti-aceto.webp', '1 L', 'Brillante e sgrassante.', '', false ),
		array( 'Piatti Limone', 'cura-della-casa', 'piatti-limone.webp', '', '', '', false ),
		array( 'WC Gel', 'cura-della-casa', 'wc-gel.webp', '', '', '', false ),
		array( 'Anticalcare', 'cura-della-casa', 'anticalcare.webp', '', '', '', false ),
		array( 'Disgorgante Gel', 'cura-della-casa', 'disgorgante-gel.webp', '', 'Dissolve gli ingorghi più ostinati.', '', false ),
		array( 'Acqua Demineralizzata', 'cura-della-casa', 'acqua-demineralizzata.webp', '3 L', 'Ideale per ferri da stiro.', '', false ),
	);
}

/**
 * Dati in più per alcuni prodotti (dal mockup): campi ACF della scheda e altro.
 */
function perla_extra() {
	return array(
		'Ammorbidente Incanto Stellato'       => array(
			'acf'         => array(
				'prod_tipo'        => 'Ammorbidente',
				'prod_sottotitolo' => 'Anice e fiori di sambuco · Linea Infusioni',
				'prod_formato'     => '1,850 L',
				'prod_lavaggi'     => '37',
				'prod_fragranza'   => 'Anice e fiori di sambuco',
				'prod_punto_1'     => 'Profumo che dura',
				'prod_punto_2'     => 'Morbidezza che avvolge',
				'prod_punto_3'     => '2in1 perle attive',
				'prod_desc_titolo' => 'Lasciati avvolgere dalla magia del Natale',
				'prod_uso'         => 'Versa l’ammorbidente nell’apposita vaschetta della lavatrice.',
			),
			'descrizione' => "<p>Lasciati avvolgere dalla magia del Natale con Incanto Stellato, l’ammorbidente Limited Edition che regala ai tuoi capi una straordinaria morbidezza e una profumazione avvolgente e raffinata.</p>\n<p>Una fragranza speciale che veste il bucato di eleganza, trasformando ogni lavaggio in un momento di magia natalizia.</p>",
			'peso'        => '1.85',
			'galleria'    => array( 'amm-incanto-stellato-busta.webp' ),
			'immagine'    => array( 'prod_desc_immagine' => 'fatina-incanto-stellato.webp' ),
		),
		'Ammorbidente Bosco Incantato'        => array( 'acf' => array( 'prod_bollino' => 'Novità' ) ),
		'Lavatrice Igienizzante Classico'     => array( 'acf' => array( 'prod_bollino' => 'Best seller' ) ),
		'Lavatrice Igienizzante Fior di Loto' => array( 'acf' => array( 'prod_bollino' => 'Profumo che dura' ) ),
		'Ammorbidente Magico Fior di Loto'    => array( 'acf' => array( 'prod_bollino' => 'Più amato' ) ),
	);
}

/**
 * Pagine di WooCommerce da rinominare: opzione => slug, titolo, contenuto.
 */
function perla_pagine() {
	return array(
		'woocommerce_shop_page_id'      => array( 'negozio', 'Negozio', '' ),
		'woocommerce_cart_page_id'      => array( 'carrello', 'Carrello', '[woocommerce_cart]' ),
		'woocommerce_checkout_page_id'  => array( 'pagamento', 'Pagamento', '[woocommerce_checkout]' ),
		'woocommerce_myaccount_page_id' => array( 'mio-account', 'Il mio account', '[woocommerce_my_account]' ),
	);
}

/**
 * Scrive un campo ACF (o il meta, senza ACF).
 *
 * @param string $name    Campo.
 * @param mixed  $value   Valore.
 * @param mixed  $post_id Post o "product_cat_N".
 */
function perla_campo( $name, $value, $post_id ) {
	if ( function_exists( 'update_field' ) ) {
		update_field( $name, $value, $post_id );
	} elseif ( is_numeric( $post_id ) ) {
		update_post_meta( $post_id, $name, $value );
	} else {
		update_term_meta( (int) str_replace( 'product_cat_', '', $post_id ), $name, $value );
	}
}

/**
 * Carica una foto della cartella crea-negozio/ nella libreria (una volta sola).
 *
 * @param string $file Nome del file.
 * @param string $alt  Testo alternativo.
 * @return int ID dell'allegato (0 se manca).
 */
function perla_foto( $file, $alt ) {
	$path = __DIR__ . '/crea-negozio/' . $file;
	if ( ! $file || ! file_exists( $path ) ) {
		return 0;
	}

	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_perla_file',
			'meta_value'  => $file,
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
	update_post_meta( $id, '_perla_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );

	return (int) $id;
}

/**
 * Passo 1: impostazioni, pagine, categorie.
 *
 * @return string[] Cosa è stato fatto.
 */
function perla_applica_base( $online ) {
	$log = array();

	if ( $online ) {
		update_option( 'woocommerce_coming_soon', 'no' );
		$log[] = 'Negozio visibile a tutti (niente "Coming soon").';
	}

	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		$home = get_post(
			wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => 'Home',
					'post_name'   => 'home',
				)
			)
		);
		$log[] = 'Pagina Home: creata.';
	}
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
		$log[] = 'Homepage statica: Home.';
	}

	if ( ! get_page_by_path( 'impostazioni-globali' ) ) {
		wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Impostazioni globali',
				'post_name'   => 'impostazioni-globali',
			)
		);
		$log[] = 'Creata la pagina Impostazioni globali.';
	}

	update_option( 'woocommerce_currency', 'EUR' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_decimal_sep', ',' );
	update_option( 'woocommerce_price_thousand_sep', '.' );
	update_option( 'woocommerce_price_num_decimals', 2 );
	update_option( 'woocommerce_default_country', 'IT' );
	update_option( 'woocommerce_weight_unit', 'kg' );
	$log[] = 'Valuta euro, prezzi "2,10 €", paese Italia.';

	foreach ( perla_pagine() as $option => list( $slug, $title, $content ) ) {
		$id = (int) get_option( $option );
		if ( $id && get_post( $id ) ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_name'    => $slug,
					'post_title'   => $title,
					'post_content' => $content,
				)
			);
			$log[] = "Pagina {$title}: /{$slug}/.";
		}
	}

	$permalinks                     = (array) get_option( 'woocommerce_permalinks', array() );
	$permalinks['product_base']     = '/negozio/%product_cat%/';
	$permalinks['category_base']    = 'negozio';
	$permalinks['use_verbose_page_rules'] = false;
	update_option( 'woocommerce_permalinks', $permalinks );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	delete_option( 'rewrite_rules' );
	$log[] = 'URL: /negozio/{categoria}/{prodotto}/.';

	$defaults = function_exists( 'perladetersivi_categorie_default' ) ? perladetersivi_categorie_default() : array();
	$n        = 0;
	foreach ( perla_categorie() as $slug => $name ) {
		++$n;
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term ) {
			$log[] = "Categoria {$name}: c'era già, saltata.";
			continue;
		}
		$new = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'description' => $defaults[ $slug ]['intro'] ?? '' ) );
		if ( is_wp_error( $new ) ) {
			$log[] = "Categoria {$name}: errore (" . $new->get_error_message() . ').';
			continue;
		}
		update_term_meta( $new['term_id'], 'order', $n );
		$faq = $defaults[ $slug ]['faq'] ?? array();
		if ( ! empty( $faq['titolo'] ) ) {
			perla_campo( 'cat_faq_titolo', $faq['titolo'], 'product_cat_' . $new['term_id'] );
		}
		foreach ( $faq['domande'] ?? array() as $i => $domanda ) {
			perla_campo( "cat_faq_{$i}_domanda", $domanda, 'product_cat_' . $new['term_id'] );
		}
		$log[] = "Categoria {$name}: creata.";
	}

	return $log;
}

/**
 * Passo 2: un blocco di prodotti.
 *
 * @param int    $da    Indice del primo prodotto.
 * @param string $prova Prezzo di prova per i prodotti senza prezzo ('' = nessuno).
 * @return string[] Cosa è stato fatto.
 */
function perla_applica_prodotti( $da, $prova ) {
	$log    = array();
	$extra  = perla_extra();
	$blocco = array_slice( perla_prodotti(), $da, PERLA_BLOCCO, true );

	foreach ( $blocco as $i => list( $nome, $cat, $foto, $etichetta, $breve, $prezzo, $evidenza ) ) {
		$slug = sanitize_title( $nome );
		if ( get_page_by_path( $slug, OBJECT, 'product' ) ) {
			$log[] = "{$nome}: c'era già, saltato.";
			continue;
		}
		$term = get_term_by( 'slug', $cat, 'product_cat' );
		$more = $extra[ $nome ] ?? array();

		$product = new WC_Product_Simple();
		$product->set_name( $nome );
		$product->set_slug( $slug );
		$product->set_status( 'publish' );
		$product->set_short_description( $breve );
		$product->set_description( $more['descrizione'] ?? '' );
		$product->set_menu_order( $i );
		$product->set_featured( $evidenza );
		$product->set_stock_status( 'instock' );
		if ( $term ) {
			$product->set_category_ids( array( $term->term_id ) );
		}
		$prezzo = '' !== $prezzo ? $prezzo : $prova;
		if ( '' !== $prezzo ) {
			$product->set_regular_price( $prezzo );
		}
		if ( ! empty( $more['peso'] ) ) {
			$product->set_weight( $more['peso'] );
		}
		$product->set_image_id( perla_foto( $foto, $nome ) );
		if ( ! empty( $more['galleria'] ) ) {
			$product->set_gallery_image_ids( array_filter( array_map( static fn( $f ) => perla_foto( $f, $nome ), $more['galleria'] ) ) );
		}
		$id = $product->save();

		if ( $etichetta ) {
			perla_campo( 'prod_etichetta', $etichetta, $id );
		}
		foreach ( $more['acf'] ?? array() as $field => $value ) {
			perla_campo( $field, $value, $id );
		}
		foreach ( $more['immagine'] ?? array() as $field => $file ) {
			perla_campo( $field, perla_foto( $file, $nome ), $id );
		}
		$log[] = "{$nome}: creato" . ( '' === $prezzo ? ' (senza prezzo: non acquistabile)' : " ({$prezzo} €)" ) . '.';
	}

	return $log;
}

$passo  = isset( $_POST['passo'] ) ? sanitize_key( $_POST['passo'] ) : '';
$da     = isset( $_POST['da'] ) ? max( 0, (int) $_POST['da'] ) : 0;
$prova  = isset( $_POST['prova'] ) ? str_replace( ',', '.', preg_replace( '/[^0-9,.]/', '', wp_unslash( $_POST['prova'] ) ) ) : '';
$totale = count( perla_prodotti() );
$log    = array();

if ( $passo ) {
	check_admin_referer( 'perla-negozio' );
	if ( 'base' === $passo ) {
		$log = perla_applica_base( ! empty( $_POST['online'] ) );
	} elseif ( 'prodotti' === $passo ) {
		wp_raise_memory_limit( 'admin' );
		set_time_limit( 300 );
		$log = perla_applica_prodotti( $da, $prova );
		$da += PERLA_BLOCCO;
	}
}

$button = 'display:inline-block;padding:.7rem 1.4rem;border:0;border-radius:99px;background:#1B2C6B;color:#fff;font:600 15px system-ui;cursor:pointer';
?>
<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Prepara il negozio Perla</title>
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
	<h1>Prepara il negozio Perla</h1>
	<p><strong>Fai un backup prima di applicare.</strong> Lo script non tocca categorie e prodotti che esistono già. Quando hai finito, <strong>cancella</strong> <code>crea-negozio.php</code> e la cartella <code>crea-negozio/</code> dalla root di WordPress.</p>

	<?php if ( $log ) : ?>
		<div class="box">
			<strong>Fatto:</strong>
			<ul><?php foreach ( $log as $riga ) : ?><li class="<?php echo false !== strpos( $riga, 'saltat' ) ? 'skip' : 'ok'; ?>"><?php echo esc_html( $riga ); ?></li><?php endforeach; ?></ul>
		</div>
	<?php endif; ?>

	<?php if ( 'prodotti' === $passo && $da < $totale ) : ?>
		<form method="post">
			<?php wp_nonce_field( 'perla-negozio' ); ?>
			<input type="hidden" name="passo" value="prodotti"><input type="hidden" name="da" value="<?php echo (int) $da; ?>"><input type="hidden" name="prova" value="<?php echo esc_attr( $prova ); ?>">
			<p>Prodotti fatti: <?php echo (int) $da; ?> di <?php echo (int) $totale; ?>.</p>
			<button style="<?php echo esc_attr( $button ); ?>">Continua</button>
		</form>
	<?php elseif ( 'prodotti' === $passo ) : ?>
		<p class="ok"><strong>Tutto fatto.</strong> Apri <a href="<?php echo esc_url( home_url( '/negozio/' ) ); ?>">/negozio/</a>. Se un indirizzo dà 404, salva una volta Impostazioni &gt; Permalink. Ora cancella lo script.</p>
	<?php else : ?>
		<h2>1. Impostazioni, pagine e categorie</h2>
		<table>
			<tr><th>Cosa</th><th>Ora</th><th>Dopo</th></tr>
			<tr><td>Homepage</td><td><?php echo esc_html( 'page' === get_option( 'show_on_front' ) ? get_the_title( (int) get_option( 'page_on_front' ) ) : 'ultimi articoli' ); ?></td><td>Home (statica)</td></tr>
			<tr><td>Valuta e prezzi</td><td><?php echo esc_html( get_option( 'woocommerce_currency' ) . ', ' . get_option( 'woocommerce_currency_pos' ) ); ?></td><td>EUR, "2,10 €"</td></tr>
			<?php foreach ( perla_pagine() as $option => list( $slug, $title ) ) : ?>
				<?php $pagina = get_post( (int) get_option( $option ) ); ?>
				<tr><td>Pagina <?php echo esc_html( $title ); ?></td><td><?php echo $pagina ? '/' . esc_html( $pagina->post_name ) . '/' : 'manca'; ?></td><td>/<?php echo esc_html( $slug ); ?>/</td></tr>
			<?php endforeach; ?>
			<tr><td>URL dei prodotti</td><td><?php echo esc_html( get_option( 'woocommerce_permalinks' )['product_base'] ?? '/product/' ); ?></td><td>/negozio/%product_cat%/</td></tr>
			<?php foreach ( perla_categorie() as $slug => $name ) : ?>
				<tr><td>Categoria <?php echo esc_html( $name ); ?></td><td><?php echo get_term_by( 'slug', $slug, 'product_cat' ) ? 'c’è già' : 'manca'; ?></td><td><?php echo get_term_by( 'slug', $slug, 'product_cat' ) ? 'saltata' : 'creata'; ?></td></tr>
			<?php endforeach; ?>
		</table>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-negozio' ); ?>
			<input type="hidden" name="passo" value="base">
			<p><label><input type="checkbox" name="online" value="1"<?php checked( 'yes' === get_option( 'woocommerce_coming_soon' ) ); ?>> Togli il "Coming soon" di WooCommerce (negozio visibile a tutti). Ora: <?php echo 'yes' === get_option( 'woocommerce_coming_soon' ) ? 'nascosto' : 'visibile'; ?>. Sullo stage lascialo vuoto se il cliente lo vuole ancora nascosto.</label></p>
			<button style="<?php echo esc_attr( $button ); ?>">Applica il passo 1</button>
		</form>

		<h2 style="margin-top:2.5rem">2. Prodotti (<?php echo (int) $totale; ?>, a blocchi di <?php echo (int) PERLA_BLOCCO; ?>)</h2>
		<p>Fallo dopo il passo 1 (servono le categorie). Prezzi: solo i 3 ammorbidenti con il prezzo nel mockup (2,10 €); gli altri restano senza prezzo, quindi <strong>non acquistabili</strong>, finché il cliente non li manda.</p>
		<table>
			<tr><th>Prodotto</th><th>Categoria</th><th>Etichetta</th><th>Prezzo</th><th>Stato</th></tr>
			<?php foreach ( perla_prodotti() as list( $nome, $cat, , $etichetta, , $prezzo, $evidenza ) ) : ?>
				<tr><td><?php echo esc_html( $nome ); ?><?php echo $evidenza ? ' ★' : ''; ?></td><td><?php echo esc_html( $cat ); ?></td><td><?php echo esc_html( $etichetta ); ?></td><td><?php echo esc_html( $prezzo ? str_replace( '.', ',', $prezzo ) . ' €' : '—' ); ?></td><td><?php echo get_page_by_path( sanitize_title( $nome ), OBJECT, 'product' ) ? 'c’è già' : 'da creare'; ?></td></tr>
			<?php endforeach; ?>
		</table>
		<p>★ = in evidenza (sezione "I più amati" in home).</p>
		<form method="post" style="margin-top:1rem">
			<?php wp_nonce_field( 'perla-negozio' ); ?>
			<input type="hidden" name="passo" value="prodotti"><input type="hidden" name="da" value="0">
			<div class="box">
				<label><strong>Prezzo di prova</strong> per i prodotti senza prezzo (solo in locale, per provare carrello e pagamento; vuoto = nessuno):
				<input name="prova" inputmode="decimal" placeholder="es. 1,00" style="width:6rem"></label>
			</div>
			<button style="<?php echo esc_attr( $button ); ?>">Applica il passo 2</button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>

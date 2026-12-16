<?php
/**
 * Pagine descritte da un array: lo stesso array dà i testi di partenza ai
 * template (perladetersivi_contenuto) e registra i campi ACF con gli stessi
 * default. Nome del campo = percorso nell'array ({prefix}_hero_1_titolo).
 *
 * Foglie: stringa = testo; perladetersivi_media( 'file' ) = immagine
 * (fallback in assets/media/). Una stringa vuota è un segnaposto da fornire.
 *
 * @package perladetersivi
 */

/**
 * Foglia immagine.
 *
 * @param string $file File in assets/media/ ('' = nessun fallback).
 * @return array
 */
function perladetersivi_media( $file = '' ) {
	return array( '__media' => $file );
}

/**
 * Valori di una pagina: campi ACF della pagina corrente o default.
 * Le immagini diventano array( 'src', 'field' ) da passare a perladetersivi_img().
 *
 * @param string $prefix  Prefisso dei campi (es. home).
 * @param array  $config  Array dei contenuti.
 * @param mixed  $post_id Dove leggere i campi (false = post corrente; es. product_cat_12).
 * @return array
 */
function perladetersivi_contenuto( $prefix, $config, $post_id = false ) {
	$out = array();

	foreach ( $config as $key => $value ) {
		$name = $prefix . '_' . $key;

		if ( is_array( $value ) && array_key_exists( '__media', $value ) ) {
			$out[ $key ] = array(
				'src'   => $value['__media'],
				'field' => $name,
				'url'   => false === $post_id ? '' : perladetersivi_field( $name, '', $post_id ),
			);
		} elseif ( is_array( $value ) ) {
			$out[ $key ] = perladetersivi_contenuto( $name, $value, $post_id );
		} else {
			$out[ $key ] = (string) perladetersivi_field( $name, $value, $post_id );
		}
	}

	return $out;
}

/**
 * URL di un'immagine di perladetersivi_contenuto() (per <source srcset>).
 *
 * @param array $media array( 'src', 'field' ).
 * @return string '' se non c'è.
 */
function perladetersivi_media_src( $media ) {
	$value = perladetersivi_field( $media['field'], '' );

	if ( is_numeric( $value ) ) {
		return (string) wp_get_attachment_image_url( (int) $value, 'full' );
	}
	if ( is_array( $value ) ) {
		return (string) ( $value['url'] ?? '' );
	}
	if ( $value ) {
		return (string) $value;
	}

	return $media['src'] ? perladetersivi_media_url( $media['src'] ) : '';
}

/**
 * Stampa un testo (HTML ammesso) o, se vuoto, il segnaposto del mockup.
 *
 * @param string $value       Testo.
 * @param string $placeholder Segnaposto, es. [PREZZO].
 * @param string $class       Classi in più per il segnaposto.
 */
function perladetersivi_tbd( $value, $placeholder, $class = '' ) {
	if ( '' !== trim( (string) $value ) ) {
		echo wp_kses_post( $value );
		return;
	}
	echo '<span class="tbd ' . esc_attr( $class ) . '">' . esc_html( $placeholder ) . '</span>';
}

/**
 * Campi ACF di un array di contenuti: un tab per chiave di primo livello,
 * le immagini in un tab "Immagini e video".
 *
 * @param string $prefix Prefisso.
 * @param array  $config Array dei contenuti.
 * @return array
 */
function perladetersivi_contenuti_fields( $prefix, $config ) {
	$fields = array();
	$media  = array();

	foreach ( $config as $key => $value ) {
		$fields[] = perladetersivi_acf_tab( $prefix . '_' . $key, ucfirst( str_replace( '_', ' ', (string) $key ) ) );
		perladetersivi_contenuti_walk( $prefix . '_' . $key, $value, $fields, $media );
	}

	if ( $media ) {
		$fields[] = perladetersivi_acf_tab( $prefix . '_media', __( 'Immagini e video', 'perladetersivi' ) );
		$fields   = array_merge( $fields, $media );
	}

	return $fields;
}

/**
 * Ricorsione di perladetersivi_contenuti_fields().
 *
 * @param string $name   Nome del campo / prefisso.
 * @param mixed  $value  Foglia o ramo.
 * @param array  $fields Campi di testo (per riferimento).
 * @param array  $media  Campi media (per riferimento).
 */
function perladetersivi_contenuti_walk( $name, $value, &$fields, &$media ) {
	$label = ucfirst( str_replace( '_', ' ', preg_replace( '/^[a-z]+_/', '', $name ) ) );

	if ( is_array( $value ) && array_key_exists( '__media', $value ) ) {
		$media[] = perladetersivi_acf_media( $name, $label );
		return;
	}

	if ( is_array( $value ) ) {
		foreach ( $value as $key => $child ) {
			perladetersivi_contenuti_walk( $name . '_' . $key, $child, $fields, $media );
		}
		return;
	}

	$long     = mb_strlen( $value ) > 90 || preg_match( '/_(testo|paragrafo|risposta|intro)$/', $name );
	$fields[] = perladetersivi_acf( $name, $label, $long ? 'textarea' : 'text', $value );
}

/**
 * Homepage.
 *
 * @return array
 */
function perladetersivi_contenuti_home() {
	$slide_vuota = array(
		'etichetta'       => '',
		'titolo_1'        => '',
		'titolo_2'        => '',
		'testo'           => '',
		'cta_label'       => '',
		'cta_link'        => '',
		'cta2_label'      => '',
		'cta2_link'       => '',
		'punto_1'         => '',
		'punto_2'         => '',
		'punto_3'         => '',
		'immagine_alt'    => '',
		'immagine'        => perladetersivi_media(),
		'immagine_mobile' => perladetersivi_media(),
	);

	return array(
		'hero'        => array(
			1 => array(
				'etichetta'       => __( 'Edizione limitata', 'perladetersivi' ),
				'titolo_1'        => __( 'Incanto', 'perladetersivi' ),
				'titolo_2'        => __( 'Stellato', 'perladetersivi' ),
				'testo'           => __( 'L’ammorbidente 2in1 delle feste: entri in casa e la scia ti accoglie. Profumo che dura, bucato morbido, 37 lavaggi.', 'perladetersivi' ),
				'cta_label'       => __( 'Scopri Incanto Stellato', 'perladetersivi' ),
				'cta_link'        => '/negozio/ammorbidenti/ammorbidente-incanto-stellato/',
				'cta2_label'      => __( 'Tutte le novità', 'perladetersivi' ),
				'cta2_link'       => '/kit/',
				'punto_1'         => __( 'Profumo persistente', 'perladetersivi' ),
				'punto_2'         => __( 'Fragranza anice e fiori di sambuco', 'perladetersivi' ),
				'punto_3'         => __( '37 lavaggi', 'perladetersivi' ),
				'immagine_alt'    => __( 'Detersivo e ammorbidente Perla Incanto Stellato in un salotto natalizio, con la fatina e un cesto di asciugamani', 'perladetersivi' ),
				'immagine'        => perladetersivi_media( 'banner-incanto-stellato.webp' ),
				'immagine_mobile' => perladetersivi_media( 'banner-incanto-stellato-1200.webp' ),
			),
			2 => $slide_vuota,
			3 => $slide_vuota,
		),
		'categorie'   => array(
			'titolo'       => __( 'Scegli il tuo pulito', 'perladetersivi' ),
			'testo'        => __( 'Ogni categoria ha la sua perla: un colore, una scia, un gesto quotidiano.', 'perladetersivi' ),
			'link_label'   => __( 'Tutti i prodotti →', 'perladetersivi' ),
			'link'         => '/negozio/',
			'card_cta'     => __( 'Vedi i prodotti', 'perladetersivi' ),
			'tutti_titolo' => __( 'Tutti i<br>prodotti', 'perladetersivi' ),
			'tutti_cta'    => __( 'Scopri la gamma', 'perladetersivi' ),
		),
		'perla'       => array(
			'sopratitolo'  => __( 'Ciao, sono Perla', 'perladetersivi' ),
			'titolo'       => __( 'La tua alleata del pulito', 'perladetersivi' ),
			1              => array(
				'titolo' => __( 'Pulito tra le fibre', 'perladetersivi' ),
				'testo'  => __( 'Arrivo dove lo sporco si nasconde, tra le fibre dei tessuti, e ti restituisco capi puliti, pronti da indossare.', 'perladetersivi' ),
			),
			2              => array(
				'titolo' => __( 'Un profumo che resta', 'perladetersivi' ),
				'testo'  => __( 'Il mio profumo si libera piano, lavaggio dopo lavaggio: lo ritrovi sui capi anche giorni dopo il bucato.', 'perladetersivi' ),
			),
			3              => array(
				'titolo' => __( 'Morbidezza che rispetta', 'perladetersivi' ),
				'testo'  => __( 'Morbidi sulla pelle, senza appesantire: mi prendo cura dell’elasticità dei tessuti a ogni lavaggio.', 'perladetersivi' ),
			),
			4              => array(
				'titolo' => __( 'In famiglia dal 1950', 'perladetersivi' ),
				'testo'  => __( 'Sono nata in una famiglia per prendermi cura delle famiglie. E la fiducia, lo so, si rinnova a ogni bucato.', 'perladetersivi' ),
			),
			'immagine_alt' => __( 'Perla, la mascotte, con le braccia aperte', 'perladetersivi' ),
			'immagine'     => perladetersivi_media( 'mascotte-perla-braccia-aperte.webp' ),
		),
		'kit'         => array(
			'fumetto'               => __( 'Il bucato puzza dopo il lavaggio?', 'perladetersivi' ),
			'etichetta'             => __( 'I <b>kit</b> Perla', 'perladetersivi' ),
			'titolo'                => __( 'Addio odori: il bucato respira', 'perladetersivi' ),
			'testo'                 => __( 'Tre prodotti pensati insieme per un solo problema: gli odori che restano nei capi. Il sistema 4P lavora a ogni lavaggio.', 'perladetersivi' ),
			1                       => array(
				'nome'     => __( 'Detersivo Lavatrice Igienizzante', 'perladetersivi' ),
				'alt'      => __( 'Perla Lavatrice Igienizzante Classico', 'perladetersivi' ),
				'immagine' => perladetersivi_media( 'lavatrice-classico-flacone.webp' ),
			),
			2                       => array(
				'nome'     => __( 'Ammorbidente', 'perladetersivi' ),
				'alt'      => __( 'Ammorbidente Perla Magico Fior di Loto', 'perladetersivi' ),
				'immagine' => perladetersivi_media( 'amm-magico-fior-di-loto.webp' ),
			),
			3                       => array(
				'nome'     => __( 'Additivo Igienizzante', 'perladetersivi' ),
				'alt'      => __( 'Additivo Igienizzante Perla', 'perladetersivi' ),
				'immagine' => perladetersivi_media( 'additivo-igienizzante.webp' ),
			),
			'p_1'                   => __( 'Pulito fra le fibre', 'perladetersivi' ),
			'p_2'                   => __( 'Profumo persistente', 'perladetersivi' ),
			'p_3'                   => __( 'Più morbidezza', 'perladetersivi' ),
			'p_4'                   => __( 'Protezione antiodore', 'perladetersivi' ),
			'singolo_label'         => __( 'Acquisto singolo', 'perladetersivi' ),
			'singolo_prezzo'        => '',
			'abbonamento_label'     => __( 'Abbonamento', 'perladetersivi' ),
			'abbonamento_frequenza' => '',
			'abbonamento_prezzo'    => '',
			'abbonamento_nota'      => __( 'stop quando vuoi', 'perladetersivi' ),
			'cta_label'             => __( 'Aggiungi al carrello', 'perladetersivi' ),
			'prodotto'              => '',
		),
		'kits'        => array(
			'etichetta' => __( 'I <b>kit</b> Perla', 'perladetersivi' ),
			'titolo'    => __( 'I kit Perla', 'perladetersivi' ),
			'testo'     => __( 'Prezzo unico e spedizione fissa.', 'perladetersivi' ),
			'cta_label' => __( 'Tutti i kit e le novità', 'perladetersivi' ),
			'cta_link'  => '/kit/',
		),
		'tempo'       => array(
			'titolo' => __( 'Più efficace il prodotto, <span>meno tempo</span> a pulire.', 'perladetersivi' ),
			'testo'  => __( 'Il tempo che non passi a rilavare, ripassare o strofinare è tempo che torna a te. Formule concentrate, dosi chiare, un lavaggio e via.', 'perladetersivi' ),
			1        => array(
				'titolo' => __( 'Una dose, quella giusta', 'perladetersivi' ),
				'testo'  => __( 'Il tappo dosatore ti dice quanto usare: niente sprechi, niente residui da risciacquare due volte.', 'perladetersivi' ),
			),
			2        => array(
				'titolo' => __( 'Efficace anche a basse temperature', 'perladetersivi' ),
				'testo'  => __( 'Programmi più corti e meno energia, senza rinunciare al risultato sui capi di tutti i giorni.', 'perladetersivi' ),
			),
			3        => array(
				'titolo' => __( 'Il profumo resta, tu passi oltre', 'perladetersivi' ),
				'testo'  => __( 'Esci dal lavaggio e il bucato è pronto: morbido, profumato, senza il bisogno di ripassare.', 'perladetersivi' ),
			),
		),
		'respira'     => array(
			'titolo_1'  => __( 'Respira', 'perladetersivi' ),
			'titolo_2'  => __( 'il pulito', 'perladetersivi' ),
			'sticker'   => __( 'La nostra promessa', 'perladetersivi' ),
			'testo'     => __( 'Un pulito che non solo si sente: si respira. Il profumo di casa in cui si respira bene — persistente, ma trasparente.', 'perladetersivi' ),
			'box_1'     => array(
				'prefisso' => __( 'Respira =', 'perladetersivi' ),
				'titolo'   => __( 'senti la scia che dura', 'perladetersivi' ),
				'testo'    => __( 'Le micro-perle di profumo si annidano fra le fibre e rilasciano la fragranza poco a poco. È la Perla attiva: il motore della scia.', 'perladetersivi' ),
			),
			'box_2'     => array(
				'prefisso' => __( 'Respira =', 'perladetersivi' ),
				'titolo'   => __( 'respiri tranquillo', 'perladetersivi' ),
				'testo'    => __( 'Un profumo che dura non deve farti starnutire. Per questo ti diciamo cosa c’è dentro, con allergeni dichiarati e il dosaggio giusto.', 'perladetersivi' ),
			),
			1           => array(
				'titolo' => __( 'Cosa c’è dentro', 'perladetersivi' ),
				'testo'  => __( 'Schede ingredienti pubbliche per ogni prodotto.', 'perladetersivi' ),
			),
			2           => array(
				'titolo' => __( 'Allergeni dichiarati', 'perladetersivi' ),
				'testo'  => __( 'In etichetta, chiari e leggibili.', 'perladetersivi' ),
			),
			3           => array(
				'titolo' => __( 'Dosaggio misurato', 'perladetersivi' ),
				'testo'  => __( 'Profumo che dura, nella quantità giusta.', 'perladetersivi' ),
			),
			'cta_label' => __( 'Leggi le schede ingredienti', 'perladetersivi' ),
			'cta_link'  => '/schede-ingredienti/',
			'immagine'  => perladetersivi_media( 'fibre.webp' ),
		),
		'piu_amati'   => array(
			'titolo'     => __( 'I più amati', 'perladetersivi' ),
			'link_label' => __( 'Vedi tutti i prodotti →', 'perladetersivi' ),
			'link'       => '/negozio/',
		),
		'scuola'      => array(
			'fumetto'      => __( 'Ciao, sono Perla', 'perladetersivi' ),
			'titolo'       => __( 'La Scuola del Pulito Perla', 'perladetersivi' ),
			'testo'        => __( 'Non vendiamo solo detersivi: ti insegniamo a usarli. Guide brevi, tutorial e miti da sfatare, per un pulito consapevole.', 'perladetersivi' ),
			1              => array(
				'sopratitolo' => __( 'Perla ti spiega in 30 secondi', 'perladetersivi' ),
				'titolo'      => __( 'Quanto detersivo serve davvero?', 'perladetersivi' ),
				'testo'       => __( 'Come si legge il dosaggio e perché “di più” non lava meglio.', 'perladetersivi' ),
				'link'        => '/scuola-del-pulito/',
			),
			2              => array(
				'sopratitolo' => __( 'Miti da sfatare', 'perladetersivi' ),
				'titolo'      => __( 'Più schiuma = più pulito?', 'perladetersivi' ),
				'testo'       => __( 'No. Ti spieghiamo cosa fa davvero la schiuma in lavatrice.', 'perladetersivi' ),
				'link'        => '/scuola-del-pulito/',
			),
			3              => array(
				'sopratitolo' => __( 'Respira il pulito', 'perladetersivi' ),
				'titolo'      => __( 'Profumo forte = bucato sano?', 'perladetersivi' ),
				'testo'       => __( 'Dietro le quinte della chimica del pulito, senza paura.', 'perladetersivi' ),
				'link'        => '/scuola-del-pulito/',
			),
			'community'    => array(
				'titolo'      => __( 'Diventa una Fatina del Pulito', 'perladetersivi' ),
				'testo'       => __( 'Chi si prende cura della casa ogni giorno ha una piccola magia. Entra nella tribù: consigli pratici, anteprime dei lanci e le domande delle altre fatine.', 'perladetersivi' ),
				'placeholder' => __( 'La tua email', 'perladetersivi' ),
				'cta'         => __( 'Iscriviti', 'perladetersivi' ),
				'privacy'     => __( 'Ho letto l’<a href="/informativa-privacy/">informativa privacy</a> e acconsento all’invio di comunicazioni.', 'perladetersivi' ),
				'hashtag'     => __( '#fatinedelpulito su Instagram e TikTok', 'perladetersivi' ),
			),
			'immagine_alt' => __( 'Perla, la mascotte', 'perladetersivi' ),
			'immagine'     => perladetersivi_media( 'mascotte-perla.webp' ),
		),
		'storia'      => array(
			'numero'      => '75',
			'titolo'      => __( '75 anni di pulito, <span>di madre in figlia</span>', 'perladetersivi' ),
			'sopratitolo' => __( 'L’eredità di famiglia', 'perladetersivi' ),
			'testo'       => __( 'Perla nasce in una famiglia e vive nelle famiglie. Da padre e madre ai figli, dai figli di Carmela ai loro figli: il pulito come un sapere che si tramanda, come una ricetta o un gesto.', 'perladetersivi' ),
			'cta_label'   => __( 'Leggi la nostra storia', 'perladetersivi' ),
			'cta_link'    => '/la-nostra-storia/',
			1             => array(
				'anno'   => '1950',
				'titolo' => __( 'Le origini', 'perladetersivi' ),
				'testo'  => __( 'Una famiglia con la pelle sensibile cerca un pulito efficace ma non aggressivo.', 'perladetersivi' ),
			),
			2             => array(
				'anno'   => __( 'Anni ’80', 'perladetersivi' ),
				'titolo' => __( 'Di generazione in generazione', 'perladetersivi' ),
				'testo'  => __( 'Il sapere del pulito passa dai genitori ai figli, e ai figli dei figli.', 'perladetersivi' ),
			),
			3             => array(
				'anno'   => '2007',
				'titolo' => __( 'Nasce R&B Progress', 'perladetersivi' ),
				'testo'  => __( 'La produzione a Giffoni Valle Piana, nel cuore della Campania.', 'perladetersivi' ),
			),
			4             => array(
				'anno'   => __( 'Oggi', 'perladetersivi' ),
				'titolo' => __( '75 anni e una nuova scia', 'perladetersivi' ),
				'testo'  => __( 'Respira il pulito: il profumo di casa in cui si respira bene.', 'perladetersivi' ),
			),
		),
		'abbonamento' => array(
			'titolo'    => __( 'Ricevilo a casa', 'perladetersivi' ),
			'frequenza' => '',
			'testo'     => '',
			1           => __( 'Scegli i prodotti o un kit', 'perladetersivi' ),
			2           => __( 'Scegli ogni quanto riceverli', 'perladetersivi' ),
			3           => __( 'Ricevi a casa, stop quando vuoi', 'perladetersivi' ),
			'cta_label' => __( 'Attiva l’abbonamento', 'perladetersivi' ),
			'cta_link'  => '#kit',
		),
		'b2b'         => array(
			'titolo'      => __( 'Perla per la tua attività', 'perladetersivi' ),
			'testo'       => '',
			'email_label' => __( 'Ordini e rivenditori', 'perladetersivi' ),
			'email'       => 'ordini@rbprogress.it',
			'tel_label'   => __( 'Telefono', 'perladetersivi' ),
			'tel'         => '089 982 8000',
			'tel_link'    => 'tel:+390899828000',
			'sede_label'  => __( 'Stabilimento', 'perladetersivi' ),
			'sede'        => 'Zona ind.le S. Maria a Vico, 84095 Giffoni Valle Piana (SA)',
		),
	);
}

/**
 * Campi della home (pagina impostata come homepage).
 */
function perladetersivi_register_home_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'            => 'group_home',
			'title'          => __( 'Homepage', 'perladetersivi' ),
			'fields'         => perladetersivi_contenuti_fields( 'home', perladetersivi_contenuti_home() ),
			'location'       => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
			'hide_on_screen' => array( 'the_content' ),
		)
	);
}
add_action( 'acf/init', 'perladetersivi_register_home_fields' );

/**
 * Testo SEO e FAQ di un catalogo (negozio o categoria). Domande vuote = non stampate.
 *
 * @param string $faq_titolo Titolo delle FAQ.
 * @param array  $domande    Domande, da 1.
 * @return array
 */
function perladetersivi_contenuti_catalogo( $faq_titolo = '', $domande = array() ) {
	$faq = array( 'titolo' => $faq_titolo );
	for ( $n = 1; $n <= 5; $n++ ) {
		$faq[ $n ] = array(
			'domanda'  => $domande[ $n ] ?? '',
			'risposta' => '',
		);
	}

	return array(
		'seo' => array(
			'titolo'      => '',
			'testo'       => '',
			'sottotitolo' => '',
			'paragrafo'   => '',
		),
		'faq' => $faq,
	);
}

/**
 * Negozio (pagina "Tutti i prodotti").
 *
 * @return array
 */
function perladetersivi_contenuti_negozio() {
	return array_merge(
		array(
			'hero' => array(
				'titolo' => __( 'Tutti i prodotti', 'perladetersivi' ),
				'intro'  => __( 'Tutto il pulito Perla in un unico posto: bucato, ammorbidenti, candeggine, pavimenti e cura della casa. Prodotti italiani, dal 1950.', 'perladetersivi' ),
			),
		),
		perladetersivi_contenuti_catalogo(
			__( 'Domande frequenti sui prodotti Perla', 'perladetersivi' ),
			array(
				1 => __( 'Dove posso acquistare i prodotti Perla?', 'perladetersivi' ),
				2 => __( 'Come scelgo il prodotto giusto per il mio bucato?', 'perladetersivi' ),
				3 => __( 'Dove trovo le schede degli ingredienti?', 'perladetersivi' ),
			)
		)
	);
}

/**
 * Testi di una categoria prodotto: campi della categoria, con i default del mockup se lo slug coincide.
 *
 * @param WP_Term $term Categoria.
 * @return array
 */
function perladetersivi_contenuti_categoria( $term ) {
	$default = perladetersivi_categorie_default()[ $term->slug ] ?? array();
	$faq     = $default['faq'] ?? array();

	return perladetersivi_contenuto(
		'cat',
		perladetersivi_contenuti_catalogo( $faq['titolo'] ?? '', $faq['domande'] ?? array() ),
		'product_cat_' . $term->term_id
	);
}

/**
 * Campi del negozio sulla pagina shop di WooCommerce.
 */
function perladetersivi_register_negozio_fields() {
	$shop = (int) get_option( 'woocommerce_shop_page_id' );

	if ( ! function_exists( 'acf_add_local_field_group' ) || ! $shop ) {
		return;
	}

	$location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $shop ) ) );
	foreach ( (array) apply_filters( 'wpml_element_translations', array(), apply_filters( 'wpml_element_trid', null, $shop, 'post_page' ), 'post_page' ) as $translation ) {
		if ( isset( $translation->element_id ) && (int) $translation->element_id !== $shop ) {
			$location[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $translation->element_id ) );
		}
	}

	acf_add_local_field_group(
		array(
			'key'            => 'group_negozio',
			'title'          => __( 'Negozio', 'perladetersivi' ),
			'fields'         => perladetersivi_contenuti_fields( 'negozio', perladetersivi_contenuti_negozio() ),
			'location'       => $location,
			'hide_on_screen' => array( 'the_content' ),
		)
	);
}
add_action( 'acf/init', 'perladetersivi_register_negozio_fields' );

/**
 * Pagina Kit & Novità.
 *
 * @return array
 */
function perladetersivi_contenuti_kit() {
	return array(
		'testata' => array(
			'titolo' => __( 'Kit & Novità', 'perladetersivi' ),
		),
		'novita'  => array(
			'etichetta'    => __( 'Novità', 'perladetersivi' ),
			'titolo'       => __( 'Incanto Stellato', 'perladetersivi' ),
			'testo'        => __( 'L’ammorbidente 2in1 delle feste: entri in casa e la scia ti accoglie. Profumo che dura, bucato morbido, 37 lavaggi.', 'perladetersivi' ),
			'cta_1_label'  => __( 'Scopri l’ammorbidente', 'perladetersivi' ),
			'cta_1_link'   => '/negozio/ammorbidenti/ammorbidente-incanto-stellato/',
			'cta_2_label'  => __( 'Scopri il detersivo lavatrice', 'perladetersivi' ),
			'cta_2_link'   => '/negozio/lavatrice/lavatrice-incanto-stellato/',
			'immagine_alt' => __( 'Detersivo e ammorbidente Perla Incanto Stellato in un salotto natalizio, con la fatina e un cesto di asciugamani', 'perladetersivi' ),
			'immagine'     => perladetersivi_media( 'banner-incanto-stellato-1200.webp' ),
		),
		'kit'     => array(
			'titolo' => __( 'I kit Perla', 'perladetersivi' ),
			'testo'  => __( 'Prezzo unico e spedizione fissa.', 'perladetersivi' ),
		),
	);
}

/**
 * Pagina Schede ingredienti.
 *
 * @return array
 */
function perladetersivi_contenuti_schede() {
	return array(
		'testata' => array(
			'titolo' => __( 'Schede ingredienti', 'perladetersivi' ),
			'intro'  => '',
		),
	);
}

/**
 * Pagina La nostra storia. Testi e foto di partenza, da sostituire con quelli di Ilaria.
 *
 * @return array
 */
function perladetersivi_contenuti_storia() {
	$home = perladetersivi_contenuti_home();

	return array(
		'apertura'     => array(
			'titolo'       => __( '75 anni di pulito, <span>di madre in figlia</span>', 'perladetersivi' ),
			'sottotitolo'  => __( 'Una famiglia, uno stabilimento nel cuore della Campania e un’idea semplice: un pulito che si prende cura di chi lo usa.', 'perladetersivi' ),
			'immagine_alt' => __( 'La famiglia e lo stabilimento Perla', 'perladetersivi' ),
			'immagine'     => perladetersivi_media( 'segnaposto-orizzontale.webp' ),
		),
		'racconto'     => array(
			'titolo'         => __( 'Tutto è cominciato in casa', 'perladetersivi' ),
			'colonna_1'      => __( 'Perla nasce da un’esigenza di famiglia: una pelle sensibile che non sopportava i detersivi troppo aggressivi. Da lì la ricerca di un pulito diverso, deciso con lo sporco e gentile con chi indossa i capi ogni giorno.', 'perladetersivi' ),
			'colonna_2'      => __( 'Quel sapere non è rimasto chiuso in un cassetto. È passato dai genitori ai figli e dai figli ai nipoti, come una ricetta di casa: le dosi giuste, i profumi che restano, l’attenzione ai tessuti. Ogni formula Perla nasce ancora così.', 'perladetersivi' ),
			'immagine_1_alt' => __( 'Foto d’archivio della famiglia', 'perladetersivi' ),
			'immagine_1'     => perladetersivi_media( 'segnaposto.webp' ),
			'immagine_2_alt' => __( 'Foto d’archivio', 'perladetersivi' ),
			'immagine_2'     => perladetersivi_media( 'segnaposto.webp' ),
		),
		'timeline'     => array( 'titolo' => __( 'Le tappe', 'perladetersivi' ) )
			+ array_intersect_key( $home['storia'], array_flip( array( 1, 2, 3, 4 ) ) ),
		'stabilimento' => array(
			'titolo'       => __( 'Lo stabilimento', 'perladetersivi' ),
			'testo'        => __( 'A Giffoni Valle Piana, in provincia di Salerno, studiamo e produciamo ogni formula Perla. Dalla scelta delle materie prime al controllo di ogni lotto seguiamo tutto da vicino, per portare nelle case prodotti di cui rispondiamo in prima persona.', 'perladetersivi' ),
			'immagine_alt' => __( 'Lo stabilimento di Giffoni Valle Piana', 'perladetersivi' ),
			'immagine'     => perladetersivi_media( 'segnaposto.webp' ),
			1              => array(
				'numero'    => '75',
				'etichetta' => __( 'anni di esperienza', 'perladetersivi' ),
			),
			2              => array(
				'numero'    => '50+',
				'etichetta' => __( 'prodotti per la casa', 'perladetersivi' ),
			),
			3              => array(
				'numero'    => '7',
				'etichetta' => __( 'linee di prodotto', 'perladetersivi' ),
			),
		),
		'metodo'       => array(
			'titolo' => __( 'Il metodo', 'perladetersivi' ),
			1        => array(
				'titolo' => __( 'Cura', 'perladetersivi' ),
				'testo'  => __( 'Formule pensate per la pelle e per i tessuti: puliscono a fondo senza aggredire, lavaggio dopo lavaggio.', 'perladetersivi' ),
			),
			2        => array(
				'titolo' => __( 'Efficacia', 'perladetersivi' ),
				'testo'  => __( 'Ogni prodotto è provato sullo sporco di tutti i giorni, alle dosi che trovi in etichetta.', 'perladetersivi' ),
			),
			3        => array(
				'titolo' => __( 'Sicurezza', 'perladetersivi' ),
				'testo'  => __( 'Schede ingredienti sempre consultabili e istruzioni chiare su ogni flacone.', 'perladetersivi' ),
			),
		),
		'perla'        => $home['perla'],
		'chiusura'     => array(
			'titolo'      => __( 'Porta Perla a casa tua', 'perladetersivi' ),
			'cta_1_label' => __( 'Scopri i prodotti', 'perladetersivi' ),
			'cta_1_link'  => '/negozio/',
			'cta_2_label' => __( 'Scuola del Pulito', 'perladetersivi' ),
			'cta_2_link'  => '/scuola-del-pulito/',
		),
	);
}

/**
 * Pagina Scuola del Pulito. La community usa i testi della home.
 *
 * @return array
 */
function perladetersivi_contenuti_scuola() {
	$home = perladetersivi_contenuti_home();

	return array(
		'apertura' => array(
			'fumetto'      => $home['scuola']['fumetto'],
			'titolo'       => $home['scuola']['titolo'],
			'intro'        => $home['scuola']['testo'],
			'immagine_alt' => $home['scuola']['immagine_alt'],
			'immagine'     => $home['scuola']['immagine'],
		),
		'griglia'  => array(
			'format_label'    => __( 'Format', 'perladetersivi' ),
			'argomento_label' => __( 'Argomento', 'perladetersivi' ),
			'tutti_label'     => __( 'Tutti', 'perladetersivi' ),
			'vuoto'           => __( 'Nessun articolo per questa combinazione: prova a togliere un filtro.', 'perladetersivi' ),
		),
	);
}

/**
 * Pagina Contatti. Email, telefono e indirizzo vengono dalle impostazioni globali.
 *
 * @return array
 */
function perladetersivi_contenuti_contatti() {
	return array(
		'testata'  => array(
			'titolo' => __( 'Contatti', 'perladetersivi' ),
			'sotto'  => __( 'Ti rispondiamo entro 2 giorni lavorativi', 'perladetersivi' ),
		),
		'recapiti' => array(
			'titolo'       => __( 'Siamo qui per te', 'perladetersivi' ),
			'testo'        => __( 'Una domanda su un prodotto, un ordine da controllare o un consiglio per il bucato? Scrivici o chiamaci: ti risponde il servizio clienti Perla.', 'perladetersivi' ),
			'email_label'  => __( 'Servizio clienti', 'perladetersivi' ),
			'ordini_label' => __( 'Ordini e rivenditori', 'perladetersivi' ),
			'tel_label'    => __( 'Telefono', 'perladetersivi' ),
			'orari_label'  => __( 'Orari', 'perladetersivi' ),
			'orari'        => __( 'Dal lunedì al venerdì, 9:00–13:00 e 14:00–18:00', 'perladetersivi' ),
			'sede_label'   => __( 'Stabilimento', 'perladetersivi' ),
			'mappa_label'  => __( 'Apri in Google Maps', 'perladetersivi' ),
		),
		'modulo'   => array(
			'titolo' => __( 'Scrivici', 'perladetersivi' ),
			'intro'  => __( 'Compila il modulo: più dettagli ci dai, più precisa sarà la risposta.', 'perladetersivi' ),
		),
		'b2b'      => array(
			'titolo'    => __( 'Hai un’attività?', 'perladetersivi' ),
			'testo'     => __( 'Negozi, hotel, ristoranti e imprese di pulizia: scopri le condizioni dedicate ai professionisti.', 'perladetersivi' ),
			'cta_label' => __( 'Richiedi le condizioni B2B', 'perladetersivi' ),
			'cta_link'  => '/#b2b',
		),
	);
}

/**
 * Pagina Domande frequenti: tre gruppi da quattro domande (una domanda vuota non viene stampata).
 *
 * @return array
 */
function perladetersivi_contenuti_faq() {
	$regole = function_exists( 'perladetersivi_negozio_regole' ) ? perladetersivi_negozio_regole() : array();
	$minimo = (int) ( $regole['minimo'] ?? 6 );
	$peso   = number_format_i18n( (float) ( $regole['peso_max'] ?? 30 ) );

	return array(
		'testata'    => array(
			'titolo' => __( 'Domande frequenti', 'perladetersivi' ),
			'sotto'  => __( 'Le risposte alle domande che ci fate più spesso', 'perladetersivi' ),
		),
		'ordini'     => array(
			'titolo' => __( 'Ordini e pagamenti', 'perladetersivi' ),
			1        => array(
				'domanda'  => __( 'Devo registrarmi per ordinare?', 'perladetersivi' ),
				'risposta' => __( 'No, puoi ordinare anche come ospite. Con un account ritrovi indirizzi e ordini passati e fai prima la volta successiva.', 'perladetersivi' ),
			),
			2        => array(
				'domanda'  => __( 'Come posso pagare?', 'perladetersivi' ),
				'risposta' => __( 'Con carta di credito o di debito, Apple Pay, Google Pay e PayPal. Il pagamento è protetto e non conserviamo i dati della tua carta.', 'perladetersivi' ),
			),
			3        => array(
				'domanda'  => __( 'C’è un ordine minimo?', 'perladetersivi' ),
				/* translators: %d: numero minimo di pezzi */
				'risposta' => sprintf( __( 'Sì: ogni ordine deve contenere almeno %d pezzi, anche diversi tra loro. Un kit basta da solo.', 'perladetersivi' ), $minimo ),
			),
			4        => array(
				'domanda'  => __( 'Posso modificare o annullare un ordine?', 'perladetersivi' ),
				'risposta' => __( 'Se il pacco non è ancora partito sì: scrivici il prima possibile dalla pagina <a href="/contatti/">Contatti</a> indicando il numero d’ordine.', 'perladetersivi' ),
			),
		),
		'spedizioni' => array(
			'titolo' => __( 'Spedizioni e resi', 'perladetersivi' ),
			1        => array(
				'domanda'  => __( 'Quanto costa la spedizione?', 'perladetersivi' ),
				'risposta' => __( 'Dipende dal peso dell’ordine: trovi tutte le tariffe nella pagina <a href="/spedizioni-e-consegne/">Spedizioni e consegne</a> e il costo esatto nel carrello, prima di pagare.', 'perladetersivi' ),
			),
			2        => array(
				'domanda'  => __( 'Quanto tempo ci mette il mio ordine?', 'perladetersivi' ),
				'risposta' => __( 'Prepariamo il pacco entro 1-2 giorni lavorativi e il corriere consegna di solito in 2-4 giorni lavorativi. Quando il pacco parte ti mandiamo un’email.', 'perladetersivi' ),
			),
			3        => array(
				'domanda'  => __( 'Devo ordinare grandi quantità: come faccio?', 'perladetersivi' ),
				/* translators: %s: peso massimo in kg */
				'risposta' => sprintf( __( 'Online un ordine può pesare al massimo %s kg. Per quantità più grandi, o se hai un’attività, scrivici dal <a href="/#b2b">modulo per le aziende</a>.', 'perladetersivi' ), $peso ),
			),
			4        => array(
				'domanda'  => __( 'Posso restituire un prodotto?', 'perladetersivi' ),
				'risposta' => __( 'Hai 14 giorni dalla consegna per recedere dall’acquisto, con il modulo della pagina <a href="/recesso/">Recesso</a>. Per motivi di igiene i flaconi aperti non si possono restituire, ma i prodotti difettosi o arrivati danneggiati li sostituiamo sempre.', 'perladetersivi' ),
			),
		),
		'prodotti'   => array(
			'titolo' => __( 'Prodotti e uso', 'perladetersivi' ),
			1        => array(
				'domanda'  => __( 'Dove trovo gli ingredienti dei prodotti?', 'perladetersivi' ),
				'risposta' => __( 'Nella pagina <a href="/schede-ingredienti/">Schede ingredienti</a> e nella scheda di ogni prodotto, alla voce «Ingredienti e sicurezza».', 'perladetersivi' ),
			),
			2        => array(
				'domanda'  => __( 'Quanto detersivo devo usare?', 'perladetersivi' ),
				'risposta' => __( 'Segui il dosaggio in etichetta, che cambia con la durezza dell’acqua e con quanto sono sporchi i capi: di più non lava meglio. Trovi consigli pratici nella <a href="/scuola-del-pulito/">Scuola del Pulito</a>.', 'perladetersivi' ),
			),
			3        => array(
				'domanda'  => __( 'I prodotti Perla vanno bene per la pelle sensibile?', 'perladetersivi' ),
				'risposta' => __( 'Le nostre formule nascono per pulire a fondo senza aggredire. Se hai allergie o una pelle molto sensibile controlla sempre la scheda ingredienti del prodotto.', 'perladetersivi' ),
			),
			4        => array(
				'domanda'  => __( 'Dove si producono i prodotti Perla?', 'perladetersivi' ),
				'risposta' => __( 'Nel nostro stabilimento di Giffoni Valle Piana, in provincia di Salerno. Leggi <a href="/la-nostra-storia/">la nostra storia</a>.', 'perladetersivi' ),
			),
		),
		'aiuto'      => array(
			'titolo'    => __( 'Non hai trovato la risposta?', 'perladetersivi' ),
			'testo'     => __( 'Scrivici: ti rispondiamo entro 2 giorni lavorativi.', 'perladetersivi' ),
			'cta_label' => __( 'Contattaci', 'perladetersivi' ),
			'cta_link'  => '/contatti/',
		),
	);
}

/**
 * Registra i campi di una pagina interna (e delle sue traduzioni WPML) scelta per slug.
 *
 * @param string $slug   Slug della pagina.
 * @param string $prefix Prefisso dei campi.
 * @param array  $config Array dei contenuti.
 * @param string $title  Titolo del gruppo.
 */
function perladetersivi_register_pagina_fields( $slug, $prefix, $config, $title ) {
	$page = get_page_by_path( $slug );

	if ( ! function_exists( 'acf_add_local_field_group' ) || ! $page ) {
		return;
	}

	$location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $page->ID ) ) );
	foreach ( (array) apply_filters( 'wpml_get_element_translations', array(), apply_filters( 'wpml_element_trid', null, $page->ID, 'post_page' ), 'post_page' ) as $translation ) {
		if ( isset( $translation->element_id ) && (int) $translation->element_id !== $page->ID ) {
			$location[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $translation->element_id ) );
		}
	}

	acf_add_local_field_group(
		array(
			'key'            => 'group_' . $prefix,
			'title'          => $title,
			'fields'         => perladetersivi_contenuti_fields( $prefix, $config ),
			'location'       => $location,
			'hide_on_screen' => array( 'the_content' ),
		)
	);
}

/**
 * Campi delle pagine interne descritte da un array.
 */
function perladetersivi_register_pagine_fields() {
	perladetersivi_register_pagina_fields( 'kit', 'kit', perladetersivi_contenuti_kit(), __( 'Kit & Novità', 'perladetersivi' ) );
	perladetersivi_register_pagina_fields( 'schede-ingredienti', 'schede', perladetersivi_contenuti_schede(), __( 'Schede ingredienti', 'perladetersivi' ) );
	perladetersivi_register_pagina_fields( 'la-nostra-storia', 'storia', perladetersivi_contenuti_storia(), __( 'La nostra storia', 'perladetersivi' ) );
	perladetersivi_register_pagina_fields( 'scuola-del-pulito', 'scuola', perladetersivi_contenuti_scuola(), __( 'Scuola del Pulito', 'perladetersivi' ) );
	perladetersivi_register_pagina_fields( 'contatti', 'contatti', perladetersivi_contenuti_contatti(), __( 'Contatti', 'perladetersivi' ) );
	perladetersivi_register_pagina_fields( 'domande-frequenti', 'faq', perladetersivi_contenuti_faq(), __( 'Domande frequenti', 'perladetersivi' ) );
}
add_action( 'acf/init', 'perladetersivi_register_pagine_fields' );

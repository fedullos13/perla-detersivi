<?php
/**
 * Field group ACF registrati via codice.
 *
 * @package perladetersivi
 */

/**
 * Campo testo/link (WPML: translate).
 *
 * @param string $name    Nome del campo.
 * @param string $label   Etichetta.
 * @param string $type    Tipo ACF.
 * @param string $default Valore di partenza (= fallback del template).
 * @param array  $extra   Altre chiavi ACF.
 * @return array
 */
function perladetersivi_acf( $name, $label, $type = 'text', $default = '', $extra = array() ) {
	$field = array(
		'key'           => 'field_' . $name,
		'name'          => $name,
		'label'         => $label,
		'type'          => $type,
		'default_value' => $default,
		'wpml_cf_preferences' => defined( 'WPML_TRANSLATE_CUSTOM_FIELD' ) ? WPML_TRANSLATE_CUSTOM_FIELD : 2,
	);

	if ( 'textarea' === $type ) {
		$field['new_lines'] = 'br';
		$field['rows']      = 3;
	}

	return array_merge( $field, $extra );
}

/**
 * Campo media (WPML: copy). Ritorna l'URL.
 *
 * @param string $name  Nome del campo.
 * @param string $label Etichetta.
 * @param string $type  image | file.
 * @return array
 */
function perladetersivi_acf_media( $name, $label, $type = 'image' ) {
	$field = array(
		'key'                 => 'field_' . $name,
		'name'                => $name,
		'label'               => $label,
		'type'                => $type,
		'return_format'       => 'url',
		'wpml_cf_preferences' => defined( 'WPML_COPY_CUSTOM_FIELD' ) ? WPML_COPY_CUSTOM_FIELD : 1,
	);

	if ( 'image' === $type ) {
		$field['preview_size'] = 'medium';
	} elseif ( 'pdf' === $type ) {
		$field['type']       = 'file';
		$field['mime_types'] = 'pdf';
	} else {
		$field['mime_types'] = 'mp4';
	}

	return $field;
}

/**
 * Tab.
 *
 * @param string $slug  Chiave.
 * @param string $label Etichetta.
 * @return array
 */
function perladetersivi_acf_tab( $slug, $label ) {
	return array(
		'key'       => 'field_tab_' . $slug,
		'label'     => $label,
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Quattro video verticali della community (vuoti = i video del tema), con anteprima e titolo.
 *
 * @return array
 */
function perladetersivi_globali_ugc() {
	$fields = array();
	for ( $n = 1; $n <= 4; $n++ ) {
		/* translators: %d: numero */
		$fields[ 'globale_ugc_' . $n . '_video' ] = array( sprintf( __( 'Video %d (mp4 verticale 9:16, max ~3 MB)', 'perladetersivi' ), $n ), 'file', '' );
		/* translators: %d: numero */
		$fields[ 'globale_ugc_' . $n . '_poster' ] = array( sprintf( __( 'Video %d: immagine di anteprima', 'perladetersivi' ), $n ), 'image', '' );
		/* translators: %d: numero */
		$fields[ 'globale_ugc_' . $n . '_titolo' ] = array( sprintf( __( 'Video %d: titolo (per chi usa lo screen reader)', 'perladetersivi' ), $n ), 'text', '' );
	}
	return $fields;
}

/**
 * Impostazioni globali: tab => campi (nome => [etichetta, tipo, default]).
 * I default sono anche i fallback dei template.
 *
 * @return array
 */
function perladetersivi_globali() {
	return array(
		'header'  => array(
			'label'  => __( 'Header', 'perladetersivi' ),
			'fields' => array(
				'globale_spedizione_testo'  => array( __( 'Barra spedizione: testo', 'perladetersivi' ), 'text', __( 'Spedizione gratuita sopra', 'perladetersivi' ) ),
				'globale_spedizione_soglia' => array( __( 'Barra spedizione: soglia (es. 39 €; vuota = barra nascosta)', 'perladetersivi' ), 'text', '' ),
				'globale_header_cta_label'  => array( __( 'Bottone: testo', 'perladetersivi' ), 'text', __( 'Shop', 'perladetersivi' ) ),
				'globale_header_cta_link'   => array( __( 'Bottone: link', 'perladetersivi' ), 'text', '/negozio/' ),
			),
		),
		'negozio' => array(
			'label'  => __( 'Negozio', 'perladetersivi' ),
			'fields' => array(
				'globale_ordine_minimo'         => array( __( 'Ordine minimo (pezzi)', 'perladetersivi' ), 'number', '6' ),
				'globale_peso_massimo'          => array( __( 'Peso massimo di un ordine (kg)', 'perladetersivi' ), 'number', '30' ),
				'globale_spedizione_tariffe'    => array( __( 'Spedizione a peso: una fascia per riga, «fino a kg = prezzo €» (sotto la prima fascia vale la prima)', 'perladetersivi' ), 'textarea', "10 = 5,50\n20 = 7,00\n30 = 9,40", array( 'new_lines' => '' ) ),
				'globale_supplemento_isole'     => array( __( 'Supplemento isole (€)', 'perladetersivi' ), 'text', '3,20' ),
				'globale_cap_isole'             => array( __( 'CAP delle isole: inizi del CAP o intervalli, separati da virgola (es. 07, 08, 09, 90-98)', 'perladetersivi' ), 'textarea', '07, 08, 09, 90-98', array( 'new_lines' => '' ) ),
				'globale_supplemento_disagiati' => array( __( 'Supplemento CAP disagiati (€)', 'perladetersivi' ), 'text', '10,89' ),
				'globale_cap_disagiati'         => array( __( 'CAP disagiati: elenco completo, separati da virgola o a capo (vince sulle isole)', 'perladetersivi' ), 'textarea', '', array( 'new_lines' => '' ) ),
				'globale_ordini_email'          => array( __( 'Email per gli ordini oltre il peso massimo', 'perladetersivi' ), 'text', 'ordini@rbprogress.it' ),
				'globale_kit_spedizione_fissa'  => array( __( 'Kit: un solo kit e nient’altro nel carrello paga la spedizione fissa del kit (altrimenti si calcola a peso)', 'perladetersivi' ), 'select', 'si', array( 'choices' => array( 'si' => __( 'Sì', 'perladetersivi' ), 'no' => __( 'No', 'perladetersivi' ) ) ) ),
				'globale_kit_minimo'            => array( __( 'Kit: un kit nel carrello basta per l’ordine minimo', 'perladetersivi' ), 'select', 'si', array( 'choices' => array( 'si' => __( 'Sì', 'perladetersivi' ), 'no' => __( 'No', 'perladetersivi' ) ) ) ),
				'globale_abbonamento_attivo'    => array( __( 'Abbonamento («Ricevilo a casa») visibile', 'perladetersivi' ), 'select', 'no', array( 'choices' => array( 'si' => __( 'Sì', 'perladetersivi' ), 'no' => __( 'No', 'perladetersivi' ) ) ) ),
			),
		),
		'community' => array(
			'label'  => __( 'Community (#fatinedelpulito)', 'perladetersivi' ),
			'fields' => perladetersivi_globali_ugc(),
		),
		'footer'  => array(
			'label'  => __( 'Footer', 'perladetersivi' ),
			'fields' => array(
				'globale_footer_azienda'       => array( __( 'Ragione sociale', 'perladetersivi' ), 'text', 'R&B Progress S.r.l.' ),
				'globale_footer_indirizzo'     => array( __( 'Indirizzo', 'perladetersivi' ), 'textarea', "Zona ind.le S. Maria a Vico\n84095 Giffoni Valle Piana (SA)" ),
				'globale_footer_telefono'      => array( __( 'Telefono (testo)', 'perladetersivi' ), 'text', 'Tel 089 982 8000' ),
				'globale_footer_telefono_link' => array( __( 'Telefono (link)', 'perladetersivi' ), 'text', 'tel:+390899828000' ),
				'globale_footer_email'         => array( __( 'Email', 'perladetersivi' ), 'text', 'info@rbprogress.it' ),
				'globale_footer_piva'          => array( __( 'Partita IVA', 'perladetersivi' ), 'text', 'P.IVA 04177040658' ),
				'globale_footer_copyright'     => array( __( 'Copyright (dopo © e anno)', 'perladetersivi' ), 'text', __( 'Perla Detersivi · Proprietà di R&B Progress S.r.l.', 'perladetersivi' ) ),
			),
		),
		'social'  => array(
			'label'  => __( 'Social', 'perladetersivi' ),
			'fields' => array(
				'globale_social_facebook'  => array( 'Facebook', 'text', 'https://www.facebook.com/perladetersivi' ),
				'globale_social_instagram' => array( 'Instagram', 'text', 'https://www.instagram.com/perladetersivi/' ),
				'globale_social_whatsapp'  => array( 'WhatsApp', 'text', '#' ),
				'globale_social_tiktok'    => array( 'TikTok', 'text', '#' ),
				'globale_social_youtube'   => array( 'YouTube', 'text', '#' ),
			),
		),
		'legali'  => array(
			'label'  => __( 'Note legali', 'perladetersivi' ),
			'fields' => array(
				'globale_legali_privacy_label' => array( __( 'Privacy: testo', 'perladetersivi' ), 'text', __( 'Privacy Policy', 'perladetersivi' ) ),
				'globale_legali_privacy_link'  => array( __( 'Privacy: link', 'perladetersivi' ), 'text', '/informativa-privacy/' ),
				'globale_legali_cookie_label'  => array( __( 'Cookie: testo', 'perladetersivi' ), 'text', __( 'Cookie Policy', 'perladetersivi' ) ),
				'globale_legali_cookie_link'   => array( __( 'Cookie: link', 'perladetersivi' ), 'text', '/cookie-policy/' ),
				'globale_legali_condizioni_label'    => array( __( 'Condizioni di vendita: testo', 'perladetersivi' ), 'text', __( 'Condizioni di vendita', 'perladetersivi' ) ),
				'globale_legali_condizioni_link'     => array( __( 'Condizioni di vendita: link', 'perladetersivi' ), 'text', '/condizioni-di-vendita/' ),
				'globale_legali_recesso_label'       => array( __( 'Recesso: testo', 'perladetersivi' ), 'text', __( 'Recedi dal contratto', 'perladetersivi' ) ),
				'globale_legali_recesso_link'        => array( __( 'Recesso: link', 'perladetersivi' ), 'text', '/recesso/' ),
				'globale_legali_accessibilita_label' => array( __( 'Accessibilità: testo', 'perladetersivi' ), 'text', __( 'Accessibilità', 'perladetersivi' ) ),
				'globale_legali_accessibilita_link'  => array( __( 'Accessibilità: link', 'perladetersivi' ), 'text', '/dichiarazione-di-accessibilita/' ),
				'globale_legali_consenso'      => array( __( 'Bottone preferenze cookie', 'perladetersivi' ), 'text', __( 'Preferenze cookie', 'perladetersivi' ) ),
				'globale_legali_credits_label' => array( __( 'Credits: testo', 'perladetersivi' ), 'text', 'by Qcore Agency' ),
				'globale_legali_credits_link'  => array( __( 'Credits: link', 'perladetersivi' ), 'text', 'https://www.qcore.it' ),
			),
		),
		'logo'    => array(
			'label'  => __( 'Logo', 'perladetersivi' ),
			'fields' => array(
				'globale_logo'        => array( __( 'Logo (header e menu)', 'perladetersivi' ), 'image', '' ),
				'globale_logo_pieno'  => array( __( 'Logo pieno (footer e preloader)', 'perladetersivi' ), 'image', '' ),
			),
		),
	);
}

/**
 * Impostazione globale con il suo default.
 *
 * @param string $name Nome del campo.
 * @return string RAW: va escapata. Le textarea escono con <br />.
 */
function perladetersivi_globale( $name ) {
	static $defaults = null;

	if ( null === $defaults ) {
		$defaults = array();
		foreach ( perladetersivi_globali() as $tab ) {
			foreach ( $tab['fields'] as $field_name => $field ) {
				$defaults[ $field_name ] = 'textarea' === $field[1] && ! isset( $field[3]['new_lines'] ) ? nl2br( $field[2] ) : $field[2];
			}
		}
	}

	return (string) perladetersivi_setting( $name, $defaults[ $name ] ?? '' );
}

/**
 * Registra i field group.
 */
function perladetersivi_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$settings_id = perladetersivi_settings_id();

	if ( $settings_id ) {
		$fields = array();
		foreach ( perladetersivi_globali() as $slug => $tab ) {
			$fields[] = perladetersivi_acf_tab( 'globale_' . $slug, $tab['label'] );
			foreach ( $tab['fields'] as $name => $field ) {
				$fields[] = in_array( $field[1], array( 'image', 'file' ), true )
					? perladetersivi_acf_media( $name, $field[0], $field[1] )
					: perladetersivi_acf( $name, $field[0], $field[1], $field[2], $field[3] ?? array() );
			}
		}

		$location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $settings_id ) ) );
		foreach ( (array) apply_filters( 'wpml_get_element_translations', array(), apply_filters( 'wpml_element_trid', null, $settings_id, 'post_page' ), 'post_page' ) as $translation ) {
			if ( ! empty( $translation->element_id ) && (int) $translation->element_id !== $settings_id ) {
				$location[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $translation->element_id ) );
			}
		}

		acf_add_local_field_group(
			array(
				'key'            => 'group_globale',
				'title'          => __( 'Impostazioni globali', 'perladetersivi' ),
				'fields'         => $fields,
				'location'       => $location,
				'hide_on_screen' => array( 'the_content' ),
			)
		);
	}
}
add_action( 'acf/init', 'perladetersivi_register_fields' );

/**
 * Campi della categoria prodotto: etichetta della card in home, colori delle etichette, 3 pack.
 */
function perladetersivi_register_category_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_categoria',
			'title'    => __( 'Categoria Perla', 'perladetersivi' ),
			'fields'   => array_merge(
				array(
				perladetersivi_acf_tab( 'cat_card', __( 'Card e colori', 'perladetersivi' ) ),
				perladetersivi_acf( 'cat_etichetta', __( 'Etichetta della card in home (es. Spray <b>multiuso</b>)', 'perladetersivi' ) ),
				perladetersivi_acf( 'cat_colore', __( 'Colore del testo delle etichette (es. #2D5BD6)', 'perladetersivi' ) ),
				perladetersivi_acf( 'cat_tinta', __( 'Colore di fondo delle etichette (es. #E2EAFC)', 'perladetersivi' ) ),
				perladetersivi_acf_media( 'cat_pack_1', __( 'Pack 1 (sinistra)', 'perladetersivi' ) ),
				perladetersivi_acf_media( 'cat_pack_2', __( 'Pack 2 (centro, più grande)', 'perladetersivi' ) ),
				perladetersivi_acf_media( 'cat_pack_3', __( 'Pack 3 (destra)', 'perladetersivi' ) ),
				),
				perladetersivi_contenuti_fields( 'cat', perladetersivi_contenuti_catalogo() )
			),
			'location' => array( array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'product_cat' ) ) ),
		)
	);
}
add_action( 'acf/init', 'perladetersivi_register_category_fields' );

/**
 * Campi del prodotto: testi e dati della pagina prodotto che WooCommerce non ha.
 */
function perladetersivi_register_product_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_prodotto',
			'title'    => __( 'Scheda Perla', 'perladetersivi' ),
			'fields'   => array(
				perladetersivi_acf_tab( 'prod_testata', __( 'Testata', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_etichetta', __( 'Etichetta (card e sopratitolo, es. 37 lavaggi, Novità)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_bollino', __( 'Bollino nelle card grandi (I più amati, Scopri anche: es. Best seller)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_tipo', __( 'Tipo, prima riga piccola del titolo (es. Ammorbidente): si toglie dall\'inizio del nome', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_sottotitolo', __( 'Sottotitolo (es. Anice e fiori di sambuco · Linea Infusioni)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_formato', __( 'Formato (es. 1,850 L)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_lavaggi', __( 'Lavaggi (numero)', 'perladetersivi' ), 'number' ),
				perladetersivi_acf( 'prod_fragranza', __( 'Fragranza', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_punto_1', __( 'Punto di forza 1 (icona scia)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_punto_2', __( 'Punto di forza 2 (icona morbidezza)', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_punto_3', __( 'Punto di forza 3 (icona perle)', 'perladetersivi' ) ),
				perladetersivi_acf_tab( 'prod_racconto', __( 'Descrizione', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_desc_titolo', __( 'Titolo della descrizione (il testo è la descrizione del prodotto)', 'perladetersivi' ) ),
				perladetersivi_acf_media( 'prod_desc_immagine', __( 'Immagine accanto alla descrizione (es. la fatina)', 'perladetersivi' ) ),
				perladetersivi_acf_tab( 'prod_dettagli', __( 'Come si usa e scheda', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_uso', __( 'Come si usa', 'perladetersivi' ), 'textarea' ),
				perladetersivi_acf( 'prod_dosaggio', __( 'Dosaggio (acqua dolce / media / dura)', 'perladetersivi' ), 'textarea' ),
				perladetersivi_acf_media( 'prod_scheda', __( 'Scheda composizione (PDF)', 'perladetersivi' ), 'pdf' ),
				perladetersivi_acf_tab( 'prod_kit', __( 'Kit', 'perladetersivi' ) ),
				perladetersivi_acf( 'prod_kit_contenuto', __( 'Contenuto del kit: un prodotto per riga, «quantità × codice articolo» (es. 2 × 501106). Vuoto = non è un kit', 'perladetersivi' ), 'textarea', '', array( 'new_lines' => '' ) ),
				perladetersivi_acf( 'prod_kit_spedizione', __( 'Spedizione fissa del kit (€, es. 7,00)', 'perladetersivi' ) ),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		)
	);
}
add_action( 'acf/init', 'perladetersivi_register_product_fields' );

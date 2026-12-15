<?php
/**
 * Carrello e spedizioni: spedizione a peso, supplementi isole / CAP disagiati,
 * ordine minimo, peso massimo, kit a prezzo e spedizione fissi.
 * Tutti i valori sono in Impostazioni globali > Negozio.
 *
 * @package perladetersivi
 */

/**
 * Numero da un testo con la virgola decimale ("5,50 €" → 5.5).
 *
 * @param string $value Testo.
 * @return float
 */
function perladetersivi_numero( $value ) {
	return (float) str_replace( ',', '.', preg_replace( '/[^\d,.]/', '', (string) $value ) );
}

/**
 * Elenco da un testo separato da virgole, punti e virgola o a capo.
 *
 * @param string $value Testo.
 * @return string[]
 */
function perladetersivi_elenco( $value ) {
	return array_values( array_filter( preg_split( '/[\s,;]+/', wp_strip_all_tags( (string) $value ) ) ) );
}

/**
 * Regole del negozio lette da Impostazioni globali > Negozio.
 *
 * @return array
 */
function perladetersivi_negozio_regole() {
	static $regole = null;

	if ( null === $regole ) {
		$tariffe = array();
		foreach ( preg_split( '/\R|<br\s*\/?>/i', perladetersivi_globale( 'globale_spedizione_tariffe' ) ) as $riga ) {
			if ( preg_match( '/([\d.,]+)\s*(?:kg)?\s*[=:]\s*([\d.,]+)/i', $riga, $m ) ) {
				$tariffe[] = array( perladetersivi_numero( $m[1] ), perladetersivi_numero( $m[2] ) );
			}
		}
		usort(
			$tariffe,
			static function ( $a, $b ) {
				return $a[0] <=> $b[0];
			}
		);

		$regole = array(
			'minimo'        => max( 0, (int) perladetersivi_globale( 'globale_ordine_minimo' ) ),
			'peso_max'      => perladetersivi_numero( perladetersivi_globale( 'globale_peso_massimo' ) ),
			'tariffe'       => $tariffe,
			'isole'         => perladetersivi_numero( perladetersivi_globale( 'globale_supplemento_isole' ) ),
			'cap_isole'     => perladetersivi_elenco( perladetersivi_globale( 'globale_cap_isole' ) ),
			'disagiati'     => perladetersivi_numero( perladetersivi_globale( 'globale_supplemento_disagiati' ) ),
			'cap_disagiati' => perladetersivi_elenco( perladetersivi_globale( 'globale_cap_disagiati' ) ),
			'email'         => sanitize_email( perladetersivi_globale( 'globale_ordini_email' ) ),
			'kit_fissa'     => 'no' !== perladetersivi_globale( 'globale_kit_spedizione_fissa' ),
			'kit_minimo'    => 'no' !== perladetersivi_globale( 'globale_kit_minimo' ),
		);
	}

	return $regole;
}

/**
 * Contenuto di un kit (campo prod_kit_contenuto: "quantità × codice" per riga).
 *
 * @param WC_Product|int $product Prodotto.
 * @return array Righe array( qty, sku, product, nome ); vuoto se non è un kit.
 */
function perladetersivi_kit( $product ) {
	$product = $product instanceof WC_Product ? $product : wc_get_product( $product );
	if ( ! $product ) {
		return array();
	}

	$id  = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$out = array();
	foreach ( preg_split( '/\R|<br\s*\/?>/i', (string) perladetersivi_field( 'prod_kit_contenuto', '', $id ) ) as $riga ) {
		if ( ! preg_match( '/^\s*(\d+)\s*(?:×|x|\*)?\s*([\w-]+)/iu', $riga, $m ) ) {
			continue;
		}
		$pid   = wc_get_product_id_by_sku( $m[2] );
		$item  = $pid ? wc_get_product( $pid ) : null;
		$out[] = array(
			'qty'     => (int) $m[1],
			'sku'     => $m[2],
			'product' => $item,
			'nome'    => $item ? $item->get_name() : $m[2],
		);
	}

	return $out;
}

/**
 * Pezzi di un kit.
 *
 * @param array $kit Righe di perladetersivi_kit().
 * @return int
 */
function perladetersivi_kit_pezzi( $kit ) {
	return (int) array_sum( wp_list_pluck( $kit, 'qty' ) );
}

/**
 * Spedizione fissa di un kit.
 *
 * @param WC_Product $product Kit.
 * @return float|null Null se il campo è vuoto.
 */
function perladetersivi_kit_spedizione( $product ) {
	$value = (string) perladetersivi_field( 'prod_kit_spedizione', '', $product->get_id() );
	return '' === trim( $value ) ? null : perladetersivi_numero( $value );
}

/**
 * Pezzi, peso e kit di un elenco di righe del carrello.
 *
 * @param array $items Righe (WC()->cart->get_cart() o il contenuto di un pacco).
 * @return array array( pezzi, peso, kit, solo_kit )
 */
function perladetersivi_carrello_stato( $items ) {
	$stato = array(
		'pezzi'    => 0,
		'peso'     => 0.0,
		'kit'      => 0,
		'solo_kit' => null,
	);
	$righe = 0;

	foreach ( $items as $item ) {
		$product = $item['data'] ?? null;
		if ( ! $product || $item['quantity'] <= 0 ) {
			continue;
		}
		$kit = perladetersivi_kit( $product );
		++$righe;
		$stato['pezzi'] += $item['quantity'] * ( $kit ? max( 1, perladetersivi_kit_pezzi( $kit ) ) : 1 );
		$stato['peso']  += (float) wc_get_weight( (float) $product->get_weight(), 'kg' ) * $item['quantity'];
		if ( $kit ) {
			$stato['kit']     += $item['quantity'];
			$stato['solo_kit'] = $product;
		}
	}

	if ( 1 !== $righe || 1 !== $stato['kit'] ) {
		$stato['solo_kit'] = null;
	}

	return $stato;
}

/**
 * Motivo per cui il carrello non può andare alla cassa (HTML), o ''.
 *
 * @return string
 */
function perladetersivi_carrello_blocco() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return '';
	}

	$regole = perladetersivi_negozio_regole();
	$stato  = perladetersivi_carrello_stato( WC()->cart->get_cart() );

	if ( $regole['peso_max'] > 0 && $stato['peso'] > $regole['peso_max'] + 0.0001 ) {
		$email = $regole['email'] ? '<a href="mailto:' . esc_attr( $regole['email'] ) . '">' . esc_html( $regole['email'] ) . '</a>' : '';
		return sprintf(
			/* translators: 1: chili, 2: email */
			__( 'Il tuo ordine supera i %1$s kg spedibili in un’unica consegna. Dividilo in più ordini oppure scrivici a %2$s.', 'perladetersivi' ),
			esc_html( wc_format_localized_decimal( $regole['peso_max'] ) ),
			$email
		);
	}

	if ( $regole['minimo'] && $stato['pezzi'] < $regole['minimo'] && ! ( $regole['kit_minimo'] && $stato['kit'] ) ) {
		$mancano = $regole['minimo'] - $stato['pezzi'];
		return esc_html(
			sprintf(
				/* translators: 1: pezzi minimi, 2: pezzi mancanti */
				_n( 'L’ordine minimo è di %1$d pezzi. Ne manca %2$d.', 'L’ordine minimo è di %1$d pezzi. Ne mancano %2$d.', $mancano, 'perladetersivi' ),
				$regole['minimo'],
				$mancano
			)
		);
	}

	return '';
}

/**
 * Pagina carrello: con il carrello bloccato, messaggio e "Vai alla cassa" disattivato.
 */
function perladetersivi_carrello_cassa() {
	$blocco = perladetersivi_carrello_blocco();
	if ( ! $blocco ) {
		return;
	}
	remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
	echo '<p class="cart-block" role="status">' . wp_kses_post( $blocco ) . '</p>';
	echo '<span class="checkout-button button alt" aria-disabled="true">' . esc_html__( 'Vai alla cassa', 'perladetersivi' ) . '</span>';
}
add_action( 'woocommerce_proceed_to_checkout', 'perladetersivi_carrello_cassa', 1 );

/**
 * Pagamento: il carrello bloccato non passa (anche con un link diretto alla cassa).
 */
function perladetersivi_carrello_controllo() {
	if ( is_cart() ) {
		return;
	}
	$blocco = perladetersivi_carrello_blocco();
	if ( $blocco ) {
		wc_add_notice( $blocco, 'error' );
	}
}
add_action( 'woocommerce_check_cart_items', 'perladetersivi_carrello_controllo' );

/**
 * Costo della spedizione di un pacco: fisso se c'è un solo kit e nient'altro, altrimenti a peso.
 *
 * @param array $package Pacco di WooCommerce.
 * @return float|null Null = non spedibile (oltre il peso massimo).
 */
function perladetersivi_spedizione_costo( $package ) {
	$regole = perladetersivi_negozio_regole();
	$stato  = perladetersivi_carrello_stato( $package['contents'] ?? array() );

	if ( $regole['kit_fissa'] && $stato['solo_kit'] ) {
		$fissa = perladetersivi_kit_spedizione( $stato['solo_kit'] );
		if ( null !== $fissa ) {
			return $fissa;
		}
	}

	if ( $regole['peso_max'] > 0 && $stato['peso'] > $regole['peso_max'] + 0.0001 ) {
		return null;
	}

	foreach ( $regole['tariffe'] as $tariffa ) {
		if ( $stato['peso'] <= $tariffa[0] + 0.0001 ) {
			return $tariffa[1];
		}
	}

	return null;
}

/**
 * Metodo di spedizione "Perla": da aggiungere alla zona Italia.
 */
function perladetersivi_spedizione_init() {
	if ( class_exists( 'Perladetersivi_Spedizione' ) ) {
		return;
	}

	/**
	 * Spedizione a peso con le regole di Impostazioni globali > Negozio.
	 */
	class Perladetersivi_Spedizione extends WC_Shipping_Method {
		/**
		 * Costruttore.
		 *
		 * @param int $instance_id Istanza nella zona.
		 */
		public function __construct( $instance_id = 0 ) {
			$this->id                   = 'perladetersivi_peso';
			$this->instance_id          = absint( $instance_id );
			$this->method_title         = __( 'Spedizione Perla (a peso)', 'perladetersivi' );
			$this->method_description   = __( 'Tariffe a peso, spedizione fissa dei kit e peso massimo: Impostazioni globali > Negozio.', 'perladetersivi' );
			$this->supports             = array( 'shipping-zones', 'instance-settings' );
			$this->instance_form_fields = array(
				'title' => array(
					'title'   => __( 'Nome mostrato al cliente', 'perladetersivi' ),
					'type'    => 'text',
					'default' => __( 'Corriere', 'perladetersivi' ),
				),
			);
			$this->title                = $this->get_option( 'title' );
		}

		/**
		 * Tariffa del pacco.
		 *
		 * @param array $package Pacco.
		 */
		public function calculate_shipping( $package = array() ) {
			$costo = perladetersivi_spedizione_costo( $package );
			if ( null === $costo ) {
				return;
			}
			$this->add_rate(
				array(
					'id'      => $this->get_rate_id(),
					'label'   => $this->title,
					'cost'    => $costo,
					'taxes'   => false,
					'package' => $package,
				)
			);
		}
	}
}
add_action( 'woocommerce_shipping_init', 'perladetersivi_spedizione_init' );

/**
 * Registra il metodo di spedizione.
 *
 * @param array $methods Metodi.
 * @return array
 */
function perladetersivi_spedizione_metodo( $methods ) {
	$methods['perladetersivi_peso'] = 'Perladetersivi_Spedizione';
	return $methods;
}
add_filter( 'woocommerce_shipping_methods', 'perladetersivi_spedizione_metodo' );

/**
 * Il CAP è in un elenco di inizi ("07") o intervalli di inizi ("90-98")?
 *
 * @param string   $cap    CAP.
 * @param string[] $elenco Voci.
 * @return bool
 */
function perladetersivi_cap_in( $cap, $elenco ) {
	foreach ( $elenco as $voce ) {
		if ( preg_match( '/^(\d+)-(\d+)$/', $voce, $m ) ) {
			$inizio = substr( $cap, 0, strlen( $m[1] ) );
			if ( (int) $inizio >= (int) $m[1] && (int) $inizio <= (int) $m[2] ) {
				return true;
			}
		} elseif ( '' !== $voce && 0 === strpos( $cap, $voce ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Supplemento isole o CAP disagiati (solo il secondo se il CAP è in entrambi), come riga a parte.
 *
 * @param WC_Cart $cart Carrello.
 */
function perladetersivi_supplemento( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! $cart->needs_shipping() || ! WC()->customer ) {
		return;
	}
	if ( 'IT' !== WC()->customer->get_shipping_country() ) {
		return;
	}
	$cap = preg_replace( '/\D/', '', (string) WC()->customer->get_shipping_postcode() );
	if ( 5 !== strlen( $cap ) ) {
		return;
	}

	$regole = perladetersivi_negozio_regole();
	if ( $regole['disagiati'] > 0 && in_array( $cap, $regole['cap_disagiati'], true ) ) {
		$cart->add_fee( __( 'Supplemento CAP disagiati', 'perladetersivi' ), $regole['disagiati'], false );
	} elseif ( $regole['isole'] > 0 && perladetersivi_cap_in( $cap, $regole['cap_isole'] ) ) {
		$cart->add_fee( __( 'Supplemento isole', 'perladetersivi' ), $regole['isole'], false );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'perladetersivi_supplemento' );

/**
 * Righe dell'ordine: il kit scomposto nei singoli codici, il formato dei prodotti semplici.
 * Il codice articolo è lo SKU della riga.
 *
 * @param WC_Order_Item_Product $item   Riga.
 * @param string                $key    Chiave nel carrello.
 * @param array                 $values Riga del carrello.
 */
function perladetersivi_ordine_riga( $item, $key, $values ) {
	$product = $values['data'] ?? null;
	if ( ! $product ) {
		return;
	}

	$kit = perladetersivi_kit( $product );
	if ( $kit ) {
		$righe = array();
		foreach ( $kit as $riga ) {
			$righe[] = sprintf( '%d × %s (%s)', $riga['qty'], $riga['nome'], $riga['sku'] );
		}
		$item->add_meta_data( __( 'Contenuto del kit', 'perladetersivi' ), implode( ', ', $righe ) );
		return;
	}

	if ( ! $product->is_type( 'variation' ) ) {
		$formato = (string) perladetersivi_field( 'prod_formato', '', $product->get_id() );
		if ( '' !== $formato ) {
			$item->add_meta_data( __( 'Formato', 'perladetersivi' ), $formato );
		}
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'perladetersivi_ordine_riga', 10, 3 );

/**
 * Kit in vendita: prodotti della categoria "kit", nell'ordine del menu.
 *
 * @return WC_Product[]
 */
function perladetersivi_kits() {
	return wc_get_products(
		array(
			'status'   => 'publish',
			'category' => array( 'kit' ),
			'orderby'  => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'limit'    => 12,
		)
	);
}

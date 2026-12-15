<?php
/**
 * Integrazione WooCommerce (caricato solo con WooCommerce attivo).
 *
 * @package perladetersivi
 */

/**
 * Supporto del tema.
 */
function perladetersivi_woocommerce_setup() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'perladetersivi_woocommerce_setup' );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Pannello carrello in tutte le pagine: servono i frammenti e l'aggiunta via AJAX.
 * Gli stili dei blocchi WooCommerce non servono (carrello e pagamento sono classici).
 */
function perladetersivi_woocommerce_scripts() {
	wp_enqueue_script( 'wc-cart-fragments' );
	wp_enqueue_script( 'wc-add-to-cart' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'wc-blocks-vendors-style' );
}
add_action( 'wp_enqueue_scripts', 'perladetersivi_woocommerce_scripts', 20 );

/**
 * Pagine del negozio: shop, categorie, prodotto, carrello, pagamento, account.
 *
 * @return bool
 */
function perladetersivi_is_negozio() {
	return is_woocommerce() || is_cart() || is_checkout() || is_account_page();
}

/**
 * Classe del body per la dissolvenza d'entrata delle pagine del negozio (fuori da Barba).
 *
 * @param array $classes Classi.
 * @return array
 */
function perladetersivi_negozio_body_class( $classes ) {
	if ( perladetersivi_is_negozio() ) {
		$classes[] = 'is-negozio';
	}
	return $classes;
}
add_filter( 'body_class', 'perladetersivi_negozio_body_class' );

/**
 * Tutti i prodotti in una pagina, come nel mockup (la paginazione resta oltre i 60).
 *
 * @return int
 */
function perladetersivi_products_per_page() {
	return 60;
}
add_filter( 'loop_shop_per_page', 'perladetersivi_products_per_page' );

/**
 * Base delle categorie e dei prodotti uguale ("negozio"): /negozio/{categoria}/{prodotto}/
 * corrisponde anche alla regola delle categorie annidate. Se l'ultimo pezzo non è una
 * categoria ma un prodotto, la richiesta diventa quella del prodotto.
 *
 * @param array $vars Variabili della richiesta.
 * @return array
 */
function perladetersivi_negozio_request( $vars ) {
	if ( empty( $vars['product_cat'] ) || false === strpos( $vars['product_cat'], '/' ) ) {
		return $vars;
	}

	$parts = explode( '/', trim( $vars['product_cat'], '/' ) );
	$last  = array_pop( $parts );

	if ( get_term_by( 'slug', $last, 'product_cat' ) || ! get_page_by_path( $last, OBJECT, 'product' ) ) {
		return $vars;
	}

	return array(
		'product'   => $last,
		'post_type' => 'product',
		'name'      => $last,
	);
}
add_filter( 'request', 'perladetersivi_negozio_request' );

/**
 * WooCommerce toglie le regole delle categorie che iniziano con la base dei prodotti
 * (wc_fix_rewrite_rules): qui tornano in cima, con le pagine del negozio prima.
 *
 * @param array $rules Regole di riscrittura.
 * @return array
 */
function perladetersivi_negozio_rules( $rules ) {
	$base = trim( wc_get_permalink_structure()['category_rewrite_slug'] ?? '', '/' );
	if ( ! $base ) {
		return $rules;
	}
	$base = preg_quote( $base, '#' );

	return array_merge(
		array(
			$base . '/page/?([0-9]{1,})/?$'          => 'index.php?post_type=product&paged=$matches[1]',
			$base . '/(.+?)/page/?([0-9]{1,})/?$'    => 'index.php?product_cat=$matches[1]&paged=$matches[2]',
			$base . '/(.+?)/?$'                      => 'index.php?product_cat=$matches[1]',
		),
		$rules
	);
}
add_filter( 'rewrite_rules_array', 'perladetersivi_negozio_rules', 20 );

/**
 * Rigenera le regole una volta quando cambiano quelle del tema (niente "Salva permalink" a mano).
 */
function perladetersivi_negozio_flush() {
	$version = 'negozio-2';
	if ( get_option( 'perladetersivi_rewrite' ) !== $version ) {
		flush_rewrite_rules( false );
		update_option( 'perladetersivi_rewrite', $version );
	}
}
add_action( 'init', 'perladetersivi_negozio_flush', 99 );

/**
 * Frammenti: conteggio nell'header, numero nel titolo e contenuto del pannello.
 *
 * @param array $fragments Frammenti di WooCommerce.
 * @return array
 */
function perladetersivi_cart_fragments( $fragments ) {
	ob_start();
	perladetersivi_cart_count_badge();
	$fragments['span[data-cart-count]'] = ob_get_clean();

	ob_start();
	perladetersivi_cart_n();
	$fragments['span[data-cart-n]'] = ob_get_clean();

	ob_start();
	get_template_part( 'template-parts/components/cart-body' );
	$fragments['div[data-cart-body]'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'perladetersivi_cart_fragments' );

/**
 * Quantità dal pannello carrello (+ / − / Rimuovi): risponde con i frammenti aggiornati.
 */
function perladetersivi_cart_qty() {
	check_ajax_referer( 'perladetersivi-cart', 'nonce' );

	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? max( 0, min( 99, (int) $_POST['qty'] ) ) : 0;

	if ( $key && WC()->cart->get_cart_item( $key ) ) {
		WC()->cart->set_quantity( $key, $qty );
	}

	WC_AJAX::get_refreshed_fragments();
}
add_action( 'wc_ajax_perladetersivi_cart_qty', 'perladetersivi_cart_qty' );

/**
 * Pagamento in due colonne: dati del cliente | riepilogo dell'ordine.
 */
function perladetersivi_checkout_open_customer() {
	echo '<div class="checkout-grid"><div class="checkout-col">';
}
add_action( 'woocommerce_checkout_before_customer_details', 'perladetersivi_checkout_open_customer', 1 );

/**
 * Chiude la colonna dei dati e apre quella del riepilogo.
 */
function perladetersivi_checkout_open_review() {
	echo '</div><div class="checkout-col checkout-review">';
}
add_action( 'woocommerce_checkout_after_customer_details', 'perladetersivi_checkout_open_review', 99 );

/**
 * Chiude le colonne.
 */
function perladetersivi_checkout_close() {
	echo '</div></div>';
}
add_action( 'woocommerce_checkout_after_order_review', 'perladetersivi_checkout_close', 99 );

/**
 * Casella dei termini: la pagina "Condizioni di vendita".
 *
 * @param int $id Pagina scelta in WooCommerce.
 * @return int
 */
function perladetersivi_terms_page( $id ) {
	$page = get_page_by_path( 'condizioni-di-vendita' );
	return $page ? (int) apply_filters( 'wpml_object_id', $page->ID, 'page', true ) : $id;
}
add_filter( 'woocommerce_terms_and_conditions_page_id', 'perladetersivi_terms_page' );

/**
 * Correlati: solo prodotti disponibili.
 *
 * @param int[] $ids Prodotti correlati.
 * @return int[]
 */
function perladetersivi_related_in_stock( $ids ) {
	return array_values(
		array_filter(
			$ids,
			static function ( $id ) {
				$product = wc_get_product( $id );
				return $product && $product->is_in_stock() && $product->is_visible();
			}
		)
	);
}
add_filter( 'woocommerce_related_products', 'perladetersivi_related_in_stock' );

/**
 * Colori dell'etichetta di una categoria (--c / --t): campi della categoria o default del mockup.
 *
 * @param WP_Term|null $term Categoria.
 * @return string Stile in linea.
 */
function perladetersivi_cat_style( $term ) {
	if ( ! $term ) {
		return '';
	}
	$default = perladetersivi_categorie_default()[ $term->slug ] ?? array();
	$colore  = perladetersivi_field( 'cat_colore', $default['colore'] ?? 'var(--color-navy-800)', 'product_cat_' . $term->term_id );
	$tinta   = perladetersivi_field( 'cat_tinta', $default['tinta'] ?? 'var(--color-navy-100)', 'product_cat_' . $term->term_id );

	return '--c:' . $colore . ';--t:' . $tinta;
}

/**
 * Categoria principale di un prodotto (la prima, saltando quella predefinita).
 *
 * @param int $product_id Prodotto.
 * @return WP_Term|null
 */
function perladetersivi_product_cat( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	$default = (int) get_option( 'default_product_cat' );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id !== $default ) {
			return $term;
		}
	}
	return $terms[0];
}

/**
 * Prezzo del prodotto: con più formati quello del più piccolo preceduto da "da";
 * senza prezzo "Presto disponibile online".
 *
 * @param WC_Product $product Prodotto.
 */
function perladetersivi_the_price( $product ) {
	if ( $product->is_type( 'variable' ) ) {
		$min = $product->get_variation_price( 'min', true );
		if ( '' !== $min && null !== $min ) {
			$prefix = $min !== $product->get_variation_price( 'max', true ) ? __( 'da', 'perladetersivi' ) . ' ' : '';
			echo esc_html( $prefix ) . wp_kses_post( wc_price( $min ) );
			return;
		}
	} elseif ( '' !== $product->get_price() ) {
		echo wp_kses_post( $product->get_price_html() );
		return;
	}
	echo '<span class="text-[0.85em] font-semibold text-ink-soft">' . esc_html__( 'Presto disponibile online', 'perladetersivi' ) . '</span>';
}

/**
 * Si può aggiungere al carrello dalla card (prodotto semplice, acquistabile, disponibile)?
 *
 * @param WC_Product $product Prodotto.
 * @return bool
 */
function perladetersivi_can_quick_add( $product ) {
	return $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
}

/**
 * Argomenti di template-parts/components/prodotto-card per un prodotto WooCommerce.
 *
 * @param WC_Product $product Prodotto.
 * @param bool       $cat     Mostrare la categoria.
 * @return array
 */
function perladetersivi_card_args( $product, $cat = true ) {
	$term = $cat ? perladetersivi_product_cat( $product->get_id() ) : null;

	return array(
		'nome'    => $product->get_name(),
		'link'    => $product->get_permalink(),
		'cat'     => $term ? $term->name : '',
		'img'     => array(
			'url' => $product->get_image_id() ? $product->get_image_id() : '',
			'alt' => $product->get_name(),
		),
		'sticker' => perladetersivi_field( 'prod_bollino', '', $product->get_id() ),
		'product' => $product,
	);
}

/**
 * Link alla funzione di recesso per un ordine.
 *
 * @param WC_Order|int $order Ordine.
 * @return string
 */
function perladetersivi_recesso_url( $order ) {
	$order = wc_get_order( $order );
	return add_query_arg( 'ordine', $order ? $order->get_order_number() : '', perladetersivi_url( '/recesso/' ) ) . '#richiesta';
}

/**
 * "Recedi dal contratto qui" negli ordini dell'account (ordini pagati, non annullati né rimborsati).
 *
 * @param array    $actions Azioni dell'ordine.
 * @param WC_Order $order   Ordine.
 * @return array
 */
function perladetersivi_recesso_azione( $actions, $order ) {
	if ( $order->is_paid() && ! $order->has_status( array( 'cancelled', 'refunded', 'failed' ) ) ) {
		$actions['recesso'] = array(
			'url'  => perladetersivi_recesso_url( $order ),
			'name' => __( 'Recedi dal contratto qui', 'perladetersivi' ),
		);
	}
	return $actions;
}
add_filter( 'woocommerce_my_account_my_orders_actions', 'perladetersivi_recesso_azione', 10, 2 );

/**
 * Email d'ordine al cliente: recesso e collegamento alle condizioni di vendita.
 *
 * @param WC_Order $order         Ordine.
 * @param bool     $sent_to_admin Email all'amministratore.
 * @param bool     $plain_text    Versione solo testo.
 */
function perladetersivi_email_recesso( $order, $sent_to_admin, $plain_text ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order || ! $order->is_paid() ) {
		return;
	}
	$recesso    = perladetersivi_recesso_url( $order );
	$condizioni = perladetersivi_url( '/condizioni-di-vendita/' );
	$testo      = __( 'Hai 14 giorni dalla consegna per recedere dal contratto, senza dare spiegazioni.', 'perladetersivi' );

	if ( $plain_text ) {
		echo "\n" . esc_html( $testo ) . "\n";
		echo esc_html__( 'Recedi dal contratto qui', 'perladetersivi' ) . ': ' . esc_url_raw( $recesso ) . "\n";
		echo esc_html__( 'Condizioni di vendita', 'perladetersivi' ) . ': ' . esc_url_raw( $condizioni ) . "\n\n";
		return;
	}
	?>
	<p style="margin:24px 0 0;font-size:14px;line-height:1.6;color:#4A5378;">
		<?php echo esc_html( $testo ); ?>
		<a href="<?php echo esc_url( $recesso ); ?>" style="color:#1B2C6B;font-weight:600;"><?php esc_html_e( 'Recedi dal contratto qui', 'perladetersivi' ); ?></a>
		· <a href="<?php echo esc_url( $condizioni ); ?>" style="color:#1B2C6B;"><?php esc_html_e( 'Condizioni di vendita', 'perladetersivi' ); ?></a>
	</p>
	<?php
}
add_action( 'woocommerce_email_customer_details', 'perladetersivi_email_recesso', 30, 3 );

/**
 * Logo delle email di WooCommerce, se non impostato da WooCommerce > Email (i colori li imposta scripts/crea-pagine.php).
 *
 * @param string $value Valore salvato.
 * @return string
 */
function perladetersivi_email_logo( $value ) {
	return $value ? $value : perladetersivi_media_url( 'logo-perla-email.png' );
}
add_filter( 'option_woocommerce_email_header_image', 'perladetersivi_email_logo' );
add_filter( 'default_option_woocommerce_email_header_image', 'perladetersivi_email_logo' );

/**
 * Stili aggiuntivi delle email di WooCommerce (font, bottoni, angoli).
 *
 * @param string $css CSS delle email.
 * @return string
 */
function perladetersivi_email_stili( $css ) {
	return $css . "
		body, table, td, th, p, a, h1, h2, h3 { font-family: 'Poppins', 'Segoe UI', Helvetica, Arial, sans-serif !important; }
		#template_container { border-radius: 24px !important; overflow: hidden; box-shadow: none !important; border: 0 !important; }
		#template_header { border-radius: 24px 24px 0 0 !important; }
		#template_header_image img { width: 80px !important; height: auto !important; }
		h1 { font-weight: 600 !important; }
		h2 { color: #1B2C6B !important; font-weight: 600 !important; }
		a { color: #1B2C6B; }
		.td { border-color: #E8ECF7 !important; }
		.button, a.button { background: #EB5C9C !important; border-radius: 999px !important; color: #fff !important; }
	";
}
add_filter( 'woocommerce_email_styles', 'perladetersivi_email_stili' );

/**
 * Piè di pagina delle email di WooCommerce con i recapiti dell'azienda, se non impostato.
 *
 * @param string $text Testo del piè di pagina.
 * @return string
 */
function perladetersivi_email_footer( $text ) {
	if ( $text && false === strpos( $text, '{site_title}' ) ) {
		return $text;
	}
	$a = perladetersivi_azienda();
	return $a['nome'] . ' · ' . $a['indirizzo'] . ' · P.IVA ' . $a['piva'] . "\n" . $a['email'] . ' · ' . $a['telefono'];
}
add_filter( 'woocommerce_email_footer_text', 'perladetersivi_email_footer', 5 );

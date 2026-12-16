<?php
/**
 * Moduli di richiesta: tipi e campi, gestore unico (admin-post.php), email.
 *
 * Campo: label, type (text, email, tel, date, textarea, select, checkbox, file),
 * required, options (select), pattern, autocomplete, width (full | half).
 *
 * @package perladetersivi
 */

/**
 * Tipi di modulo.
 *
 * @return array
 */
function perladetersivi_moduli() {
	$privacy = array(
		'label'    => __( 'Consenso privacy', 'perladetersivi' ),
		'type'     => 'checkbox',
		'required' => true,
		'privacy'  => true,
	);

	return array(
		'b2b'        => array(
			'titolo'       => __( 'Richiesta B2B', 'perladetersivi' ),
			'oggetto'      => __( 'Nuova richiesta B2B dal sito', 'perladetersivi' ),
			'destinatario' => 'ordini@rbprogress.it',
			'ok'           => __( 'Richiesta inviata: ti ricontattiamo entro 2 giorni lavorativi.', 'perladetersivi' ),
			'campi'        => array(
				'azienda' => array(
					'label'    => __( 'Ragione sociale', 'perladetersivi' ),
					'required' => true,
				),
				'piva'    => array(
					'label'    => __( 'Partita IVA', 'perladetersivi' ),
					'required' => true,
					'pattern'  => '[0-9]{11}',
				),
				'nome'    => array(
					'label'    => __( 'Nome e cognome', 'perladetersivi' ),
					'required' => true,
				),
				'tipo'    => array(
					'label'    => __( 'Tipo di attività', 'perladetersivi' ),
					'type'     => 'select',
					'required' => true,
					'options'  => array(
						__( 'Rivenditore / negozio', 'perladetersivi' ),
						__( 'Grande distribuzione', 'perladetersivi' ),
						__( 'Horeca', 'perladetersivi' ),
						__( 'Impresa di pulizie', 'perladetersivi' ),
						__( 'Altro', 'perladetersivi' ),
					),
				),
				'email'   => array(
					'label'    => __( 'Email', 'perladetersivi' ),
					'type'     => 'email',
					'required' => true,
				),
				'tel'     => array(
					'label' => __( 'Telefono', 'perladetersivi' ),
					'type'  => 'tel',
				),
				'msg'     => array(
					'label' => __( 'Messaggio', 'perladetersivi' ),
					'type'  => 'textarea',
				),
				'privacy' => $privacy,
			),
		),
		'contatti'   => array(
			'titolo'  => __( 'Richiesta di contatto', 'perladetersivi' ),
			'oggetto' => __( 'Nuovo messaggio dalla pagina Contatti', 'perladetersivi' ),
			'invio'   => __( 'Invia il messaggio', 'perladetersivi' ),
			'ok'      => __( 'Messaggio inviato: ti rispondiamo entro 2 giorni lavorativi.', 'perladetersivi' ),
			'campi'   => array(
				'nome'      => array(
					'label'        => __( 'Nome e cognome', 'perladetersivi' ),
					'required'     => true,
					'autocomplete' => 'name',
				),
				'email'     => array(
					'label'        => __( 'Email', 'perladetersivi' ),
					'type'         => 'email',
					'required'     => true,
					'autocomplete' => 'email',
				),
				'tel'       => array(
					'label'        => __( 'Telefono', 'perladetersivi' ),
					'type'         => 'tel',
					'autocomplete' => 'tel',
				),
				'argomento' => array(
					'label'    => __( 'Di cosa vuoi parlarci?', 'perladetersivi' ),
					'type'     => 'select',
					'required' => true,
					'options'  => array(
						__( 'Un prodotto', 'perladetersivi' ),
						__( 'Un ordine', 'perladetersivi' ),
						__( 'Rivenditori e aziende', 'perladetersivi' ),
						__( 'Altro', 'perladetersivi' ),
					),
				),
				'ordine'    => array(
					'label' => __( 'Numero d’ordine', 'perladetersivi' ),
					'query' => 'ordine',
					'width' => 'full',
				),
				'msg'       => array(
					'label'    => __( 'Messaggio', 'perladetersivi' ),
					'type'     => 'textarea',
					'required' => true,
				),
				'privacy'   => $privacy,
			),
		),
		'newsletter' => array(
			'titolo' => __( 'Iscrizione newsletter', 'perladetersivi' ),
			'invia'  => false,
			'ok'     => __( 'Benvenuta tra le Fatine del Pulito! Controlla la tua email.', 'perladetersivi' ),
			'campi'  => array(
				'email'   => array(
					'label'    => __( 'Email', 'perladetersivi' ),
					'type'     => 'email',
					'required' => true,
				),
				'privacy' => $privacy,
			),
		),
		'recesso'    => array(
			'titolo'   => __( 'Recesso dal contratto', 'perladetersivi' ),
			'oggetto'  => __( 'Recesso dal contratto', 'perladetersivi' ),
			'intestazione' => __( 'Recedi dal contratto qui', 'perladetersivi' ),
			'conferma' => true,
			'invio'    => __( 'Conferma il recesso', 'perladetersivi' ),
			'ok'       => __( 'Recesso inviato. Ti abbiamo mandato per email la conferma di ricezione con data e ora.', 'perladetersivi' ),
			'campi'    => array(
				'nome'      => array(
					'label'        => __( 'Nome e cognome', 'perladetersivi' ),
					'required'     => true,
					'autocomplete' => 'name',
				),
				'email'     => array(
					'label'        => __( 'Email (riceverai qui la conferma)', 'perladetersivi' ),
					'type'         => 'email',
					'required'     => true,
					'autocomplete' => 'email',
				),
				'ordine'    => array(
					'label'    => __( 'Numero d’ordine', 'perladetersivi' ),
					'required' => true,
					'query'    => 'ordine',
				),
				'ricezione' => array(
					'label' => __( 'Data di ricezione della merce', 'perladetersivi' ),
					'type'  => 'date',
				),
				'prodotti'  => array(
					'label' => __( 'Prodotti per cui recedi (vuoto: tutto l’ordine)', 'perladetersivi' ),
					'type'  => 'textarea',
					'width' => 'full',
				),
				'privacy'   => $privacy,
			),
		),
	);
}

/**
 * Esito dell'ultimo invio di un modulo (ritorno senza JavaScript): ok | errore | ''.
 *
 * @param string $tipo Tipo di modulo.
 * @return string
 */
function perladetersivi_form_esito( $tipo ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $_GET['richiesta'], $_GET['modulo'] ) || sanitize_key( $_GET['modulo'] ) !== $tipo ) {
		return '';
	}
	return 'ok' === $_GET['richiesta'] ? 'ok' : 'errore';
	// phpcs:enable
}

/**
 * Messaggio dell'esito per l'elemento di stato del modulo (ritorno senza JavaScript).
 *
 * @param string $tipo Tipo di modulo.
 */
function perladetersivi_form_messaggio( $tipo ) {
	$esito = perladetersivi_form_esito( $tipo );
	if ( 'ok' === $esito ) {
		echo esc_html( perladetersivi_moduli()[ $tipo ]['ok'] ?? '' );
	} elseif ( 'errore' === $esito ) {
		esc_html_e( 'Invio non riuscito: controlla i campi e riprova.', 'perladetersivi' );
	}
}

/**
 * Attributi del <form> e campi nascosti per un tipo di modulo.
 *
 * @param string $tipo Tipo di modulo.
 * @return string Attributi (action, method, enctype, data-richiesta).
 */
function perladetersivi_form_attrs( $tipo ) {
	$modulo    = perladetersivi_moduli()[ $tipo ] ?? array();
	$multipart = in_array( 'file', array_column( $modulo['campi'] ?? array(), 'type' ), true );

	return sprintf(
		'action="%s" method="post"%s data-richiesta="%s" data-msg-ok="%s" data-msg-error="%s" data-msg-send="%s"',
		esc_url( admin_url( 'admin-post.php' ) ),
		$multipart ? ' enctype="multipart/form-data"' : '',
		esc_attr( $tipo ),
		esc_attr( $modulo['ok'] ?? '' ),
		esc_attr__( 'Invio non riuscito: riprova tra poco o scrivici via email.', 'perladetersivi' ),
		esc_attr__( 'Invio in corso…', 'perladetersivi' )
	);
}

/**
 * Campi nascosti comuni (azione, tipo, nonce, pagina di ritorno, campo trappola).
 *
 * @param string $tipo Tipo di modulo.
 */
function perladetersivi_form_hidden( $tipo ) {
	$ritorno = remove_query_arg( array( 'richiesta', 'modulo' ), wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	?>
	<input type="hidden" name="action" value="perladetersivi_richiesta">
	<input type="hidden" name="modulo" value="<?php echo esc_attr( $tipo ); ?>">
	<input type="hidden" name="ritorno" value="<?php echo esc_attr( $ritorno ); ?>">
	<?php wp_nonce_field( 'perladetersivi_richiesta_' . $tipo, '_perladetersivi_nonce', false ); ?>
	<div class="absolute -left-[9999px]" aria-hidden="true">
		<label><?php esc_html_e( 'Lascia vuoto questo campo', 'perladetersivi' ); ?> <input type="text" name="sito_web" tabindex="-1" autocomplete="off"></label>
	</div>
	<?php
}

/**
 * Gestore unico dei moduli: valida, registra, invia l'email, risponde (JSON con ajax=1, altrimenti redirect).
 */
function perladetersivi_richiesta_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce verificato sotto, dopo aver letto il tipo.
	$tipo   = sanitize_key( wp_unslash( $_POST['modulo'] ?? '' ) );
	$ajax   = ! empty( $_POST['ajax'] );
	$moduli = perladetersivi_moduli();

	$rispondi = function ( $ok, $errori = array() ) use ( $ajax, $tipo ) {
		if ( $ajax ) {
			wp_send_json(
				array(
					'ok'     => $ok,
					'errors' => $errori,
				),
				$ok ? 200 : 400
			);
		}
		$ritorno = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['ritorno'] ?? '' ) ), home_url( '/' ) );
		$ritorno = add_query_arg(
			array(
				'richiesta' => $ok ? 'ok' : 'errore',
				'modulo'    => $tipo,
			),
			$ritorno
		);
		wp_safe_redirect( $ritorno . '#richiesta-' . $tipo );
		exit;
	};

	if ( ! isset( $moduli[ $tipo ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_perladetersivi_nonce'] ?? '' ) ), 'perladetersivi_richiesta_' . $tipo ) ) {
		$rispondi( false, array( '_form' => 'nonce' ) );
	}

	if ( ! empty( $_POST['sito_web'] ) ) {
		$rispondi( true );
	}

	$modulo = $moduli[ $tipo ];
	$valori = array();
	$errori = array();

	foreach ( $modulo['campi'] as $nome => $campo ) {
		$type = $campo['type'] ?? 'text';
		if ( 'file' === $type ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $nome ] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( is_array( $raw ) ) {
			$raw = '';
		}

		switch ( $type ) {
			case 'email':
				$valore = sanitize_email( $raw );
				if ( '' !== trim( $raw ) && ! is_email( $valore ) ) {
					$errori[ $nome ] = 'email';
				}
				break;
			case 'textarea':
				$valore = sanitize_textarea_field( $raw );
				break;
			case 'checkbox':
				$valore = '' !== $raw ? __( 'Sì', 'perladetersivi' ) : '';
				break;
			case 'date':
				$valore = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
				break;
			default:
				$valore = sanitize_text_field( $raw );
		}

		if ( 'select' === $type && '' !== $valore && ! in_array( $valore, $campo['options'], true ) ) {
			$errori[ $nome ] = 'option';
		}
		if ( ! empty( $campo['pattern'] ) && '' !== $valore && ! preg_match( '/^(?:' . $campo['pattern'] . ')$/', $valore ) ) {
			$errori[ $nome ] = 'pattern';
		}
		if ( ! empty( $campo['required'] ) && '' === $valore ) {
			$errori[ $nome ] = 'required';
		}

		$valori[ $nome ] = $valore;
	}
	// phpcs:enable

	if ( $errori ) {
		$rispondi( false, $errori );
	}

	$richiesta = array(
		'tipo'   => $tipo,
		'modulo' => $modulo,
		'valori' => $valori,
		'data'   => time(),
		'pagina' => wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['ritorno'] ?? '' ) ), '' ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
	);

	$id = function_exists( 'perladetersivi_richiesta_salva' ) ? perladetersivi_richiesta_salva( $richiesta ) : 0;

	if ( false !== ( $modulo['invia'] ?? true ) ) {
		$inviata = perladetersivi_richiesta_email( $richiesta );
		if ( ! $inviata && ! $id ) {
			$rispondi( false, array( '_form' => 'mail' ) );
		}
		if ( ! empty( $modulo['conferma'] ) && ! empty( $valori['email'] ) ) {
			perladetersivi_richiesta_email( $richiesta, $valori['email'] );
		}
	}

	do_action( 'perladetersivi_richiesta_inviata', $richiesta, $id );

	$rispondi( true );
}
add_action( 'admin_post_perladetersivi_richiesta', 'perladetersivi_richiesta_handle' );
add_action( 'admin_post_nopriv_perladetersivi_richiesta', 'perladetersivi_richiesta_handle' );

/**
 * Destinatario delle richieste: campo `richiesta_email` della pagina, poi `destinatario` del tipo,
 * poi l'email dei recapiti nelle impostazioni globali (mai l'email dell'admin WP).
 *
 * @param array $richiesta Richiesta.
 * @return string
 */
function perladetersivi_richiesta_destinatario( $richiesta ) {
	$pagina = $richiesta['pagina'] ? url_to_postid( $richiesta['pagina'] ) : 0;
	$email  = $pagina ? perladetersivi_field( 'richiesta_email', '', $pagina ) : '';
	if ( ! is_email( $email ) ) {
		$email = $richiesta['modulo']['destinatario'] ?? '';
	}
	if ( ! is_email( $email ) ) {
		$email = perladetersivi_globale( 'globale_footer_email' );
	}
	return $email;
}

/**
 * Email della richiesta: all'azienda (Reply-To chi ha scritto) o, con $cliente, la conferma a chi ha scritto.
 *
 * @param array  $richiesta Richiesta.
 * @param string $cliente   Email del cliente per la conferma di ricezione.
 * @return bool
 */
function perladetersivi_richiesta_email( $richiesta, $cliente = '' ) {
	$azienda = perladetersivi_azienda();
	$host    = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$from    = 'noreply@' . $host;
	$nome    = 'Perla Detersivi';
	$valori  = $richiesta['valori'];

	$args = array(
		'richiesta' => $richiesta,
		'azienda'   => $azienda,
		'cliente'   => (bool) $cliente,
	);

	ob_start();
	get_template_part( 'template-parts/email/richiesta', null, $args );
	$html = ob_get_clean();

	$testo = perladetersivi_richiesta_testo( $richiesta, (bool) $cliente );

	$oggetto = $cliente
		/* translators: %s: tipo di richiesta, es. Recesso dal contratto */
		? sprintf( __( 'Abbiamo ricevuto la tua richiesta: %s', 'perladetersivi' ), $richiesta['modulo']['titolo'] )
		: ( $richiesta['modulo']['oggetto'] ?? $richiesta['modulo']['titolo'] );

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		sprintf( 'From: %s <%s>', $nome, $from ),
	);
	$reply = $cliente ? $azienda['email'] : ( $valori['email'] ?? '' );
	if ( is_email( $reply ) ) {
		$headers[] = 'Reply-To: ' . $reply;
	}

	$alt = function ( $phpmailer ) use ( $testo ) {
		$phpmailer->AltBody = $testo; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	};
	add_action( 'phpmailer_init', $alt );
	$ok = wp_mail( $cliente ? $cliente : perladetersivi_richiesta_destinatario( $richiesta ), $oggetto, $html, $headers );
	remove_action( 'phpmailer_init', $alt );

	return $ok;
}

/**
 * Valori leggibili di una richiesta: label => valore (date in formato italiano, vuoti esclusi).
 *
 * @param array $richiesta Richiesta.
 * @return array
 */
function perladetersivi_richiesta_righe( $richiesta ) {
	$righe = array();
	foreach ( $richiesta['modulo']['campi'] as $nome => $campo ) {
		$valore = $richiesta['valori'][ $nome ] ?? '';
		if ( '' === $valore || ! empty( $campo['privacy'] ) ) {
			continue;
		}
		if ( 'date' === ( $campo['type'] ?? '' ) ) {
			$valore = wp_date( get_option( 'date_format' ), strtotime( $valore . ' 12:00' ) );
		}
		$righe[ $campo['label'] ] = $valore;
	}
	return $righe;
}

/**
 * Data e ora leggibili (es. 15 dicembre 2026 alle 12:41).
 *
 * @param int $timestamp Timestamp.
 * @return string
 */
function perladetersivi_data_ora( $timestamp ) {
	/* translators: 1: data, 2: ora */
	return sprintf( __( '%1$s alle %2$s', 'perladetersivi' ), wp_date( get_option( 'date_format' ), $timestamp ), wp_date( 'H:i', $timestamp ) );
}

/**
 * Versione solo testo dell'email (AltBody).
 *
 * @param array $richiesta Richiesta.
 * @param bool  $cliente   Conferma al cliente.
 * @return string
 */
function perladetersivi_richiesta_testo( $richiesta, $cliente ) {
	$righe = array( $richiesta['modulo']['titolo'], '' );
	if ( $cliente ) {
		/* translators: %s: data e ora di ricezione */
		$righe[] = sprintf( __( 'Abbiamo ricevuto la tua richiesta il %s. Ecco i dati che ci hai inviato:', 'perladetersivi' ), perladetersivi_data_ora( $richiesta['data'] ) );
		$righe[] = '';
	}
	foreach ( perladetersivi_richiesta_righe( $richiesta ) as $label => $valore ) {
		$righe[] = $label . ': ' . $valore;
	}
	$azienda = perladetersivi_azienda();
	$righe[] = '';
	$righe[] = '—';
	$righe[] = $azienda['nome'] . ' · ' . $azienda['indirizzo'];
	$righe[] = $azienda['email'] . ' · ' . $azienda['telefono'];
	return implode( "\n", $righe );
}

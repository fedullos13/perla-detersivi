<?php
/**
 * Email istituzionale delle richieste (tabelle e stili in linea per i client di posta).
 *
 * Argomenti: richiesta, azienda (perladetersivi_azienda()), cliente (conferma a chi ha scritto).
 *
 * @package perladetersivi
 */

$perladetersivi_r       = $args['richiesta'];
$perladetersivi_a       = $args['azienda'];
$perladetersivi_cliente = ! empty( $args['cliente'] );
$perladetersivi_righe   = perladetersivi_richiesta_righe( $perladetersivi_r );
$perladetersivi_quando  = perladetersivi_data_ora( $perladetersivi_r['data'] );
$perladetersivi_reply   = $perladetersivi_r['valori']['email'] ?? '';

ob_start();
?>
<h1 style="margin:0 0 12px;font-size:24px;line-height:1.25;font-weight:600;color:#1B2C6B;"><?php echo esc_html( $perladetersivi_r['modulo']['titolo'] ); ?></h1>
<?php if ( $perladetersivi_cliente ) : ?>
	<p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#4A5378;">
		<?php
		printf(
			/* translators: %s: data e ora di ricezione */
			esc_html__( 'Abbiamo ricevuto la tua richiesta il %s. Questa email ne è la conferma: conservala. Ecco i dati che ci hai inviato.', 'perladetersivi' ),
			'<strong style="color:#121A3D;">' . esc_html( $perladetersivi_quando ) . '</strong>'
		);
		?>
	</p>
<?php else : ?>
	<p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#4A5378;">
		<?php
		printf(
			/* translators: %s: data e ora di ricezione */
			esc_html__( 'Richiesta arrivata dal sito il %s.', 'perladetersivi' ),
			esc_html( $perladetersivi_quando )
		);
		?>
	</p>
<?php endif; ?>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
	<?php foreach ( $perladetersivi_righe as $perladetersivi_label => $perladetersivi_valore ) : ?>
		<tr>
			<td style="padding:12px 0;border-top:1px solid #E8ECF7;font-size:13px;line-height:1.4;font-weight:600;color:#1B2C6B;width:38%;vertical-align:top;"><?php echo esc_html( $perladetersivi_label ); ?></td>
			<td style="padding:12px 0 12px 16px;border-top:1px solid #E8ECF7;font-size:15px;line-height:1.5;color:#121A3D;vertical-align:top;"><?php echo nl2br( esc_html( $perladetersivi_valore ) ); ?></td>
		</tr>
	<?php endforeach; ?>
</table>

<?php if ( ! $perladetersivi_cliente && is_email( $perladetersivi_reply ) ) : ?>
	<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px;">
		<tr>
			<td style="border-radius:999px;background:#EB5C9C;">
				<a href="<?php echo esc_url( 'mailto:' . $perladetersivi_reply ); ?>" style="display:inline-block;padding:13px 28px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;border-radius:999px;"><?php esc_html_e( 'Rispondi', 'perladetersivi' ); ?></a>
			</td>
		</tr>
	</table>
<?php endif; ?>
<?php
$perladetersivi_corpo = ob_get_clean();

get_template_part(
	'template-parts/email/cornice',
	null,
	array(
		'titolo' => $perladetersivi_r['modulo']['titolo'],
		'corpo'  => $perladetersivi_corpo,
	)
);

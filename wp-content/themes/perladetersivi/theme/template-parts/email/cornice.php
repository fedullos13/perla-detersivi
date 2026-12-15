<?php
/**
 * Cornice delle email del sito: logo, scheda bianca con il contenuto, recapiti dell'azienda.
 *
 * Argomenti: titolo (title del documento), corpo (HTML già escapato).
 *
 * @package perladetersivi
 */

$perladetersivi_a    = perladetersivi_azienda();
$perladetersivi_font = "'Poppins','Segoe UI',Helvetica,Arial,sans-serif";
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( substr( get_locale(), 0, 2 ) ); ?>">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light">
	<title><?php echo esc_html( $args['titolo'] ); ?></title>
</head>
<body style="margin:0;padding:0;background:#F4F6FC;">
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F4F6FC;font-family:<?php echo esc_attr( $perladetersivi_font ); ?>;">
		<tr>
			<td align="center" style="padding:32px 16px;">
				<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;">
					<tr>
						<td align="center" style="padding:0 0 24px;">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( perladetersivi_media_url( 'logo-perla-email.png' ) ); ?>" width="80" height="80" alt="Perla Detersivi" style="display:block;border:0;width:80px;height:80px;"></a>
						</td>
					</tr>
					<tr>
						<td style="background:#ffffff;border-radius:24px;padding:36px 32px;font-family:<?php echo esc_attr( $perladetersivi_font ); ?>;">
							<?php echo $args['corpo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</td>
					</tr>
					<tr>
						<td align="center" style="padding:24px 16px 0;font-size:12px;line-height:1.6;color:#4A5378;font-family:<?php echo esc_attr( $perladetersivi_font ); ?>;">
							<strong style="color:#1B2C6B;"><?php echo esc_html( $perladetersivi_a['nome'] ); ?></strong><br>
							<?php echo esc_html( $perladetersivi_a['indirizzo'] ); ?><br>
							<?php echo esc_html( $perladetersivi_a['telefono'] ); ?> · <a href="<?php echo esc_url( 'mailto:' . $perladetersivi_a['email'] ); ?>" style="color:#1B2C6B;"><?php echo esc_html( $perladetersivi_a['email'] ); ?></a><br>
							<?php
							/* translators: %s: partita IVA */
							printf( esc_html__( 'P.IVA %s', 'perladetersivi' ), esc_html( $perladetersivi_a['piva'] ) );
							?>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</body>
</html>

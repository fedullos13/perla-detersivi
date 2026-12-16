<?php
/**
 * Home: B2B (contatti + modulo di richiesta). Copy da fornire.
 * Il modulo è il tipo `b2b` di inc/forms.php (registro delle richieste + email).
 *
 * @package perladetersivi
 */

$perladetersivi_link = 'text-navy-800 underline decoration-navy-800/30 hover:text-perla-red';
$perladetersivi_tipi = perladetersivi_moduli()['b2b']['campi']['tipo']['options'];
?>
<section id="b2b" class="relative bg-pearl-200/70 py-24 sm:py-32">
	<div class="wrap relative z-10 grid gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
		<div>
			<h2 class="h-catalogo text-[clamp(2.4rem,5vw,4rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
			<?php if ( '' !== trim( $args['sottotitolo'] ) ) : ?>
				<p class="mt-4 text-xl font-semibold text-navy-800"><?php echo wp_kses_post( $args['sottotitolo'] ); ?></p>
			<?php endif; ?>
			<p class="mt-5 max-w-[30rem] text-lg text-ink-soft"><?php perladetersivi_tbd( $args['testo'], '[Copy B2B da Ilaria: rivenditori, GDO, Horeca, imprese di pulizia]' ); ?></p>
			<dl class="mt-10 space-y-5 text-[0.95rem]">
				<div><dt class="font-semibold text-ink"><?php echo esc_html( $args['email_label'] ); ?></dt><dd class="mt-1"><a class="<?php echo esc_attr( $perladetersivi_link ); ?>" href="<?php echo esc_url( 'mailto:' . $args['email'] ); ?>"><?php echo esc_html( antispambot( $args['email'] ) ); ?></a></dd></div>
				<div><dt class="font-semibold text-ink"><?php echo esc_html( $args['tel_label'] ); ?></dt><dd class="mt-1"><a class="tabular <?php echo esc_attr( $perladetersivi_link ); ?>" href="<?php echo esc_url( $args['tel_link'], array( 'tel' ) ); ?>"><?php echo esc_html( $args['tel'] ); ?></a></dd></div>
				<div><dt class="font-semibold text-ink"><?php echo esc_html( $args['sede_label'] ); ?></dt><dd class="mt-1 text-ink-soft"><?php echo wp_kses_post( $args['sede'] ); ?></dd></div>
			</dl>
		</div>

		<form id="richiesta-b2b" class="grid gap-5 rounded-[var(--radius-blob)] bg-white p-6 shadow-[0_30px_60px_-34px_rgba(13,22,64,.3)] sm:grid-cols-2 sm:p-10" novalidate data-b2b-form
			data-msg-required="<?php esc_attr_e( 'Campo obbligatorio.', 'perladetersivi' ); ?>"
			data-msg-email="<?php esc_attr_e( 'Controlla l’indirizzo email.', 'perladetersivi' ); ?>"
			data-msg-piva="<?php esc_attr_e( 'La partita IVA ha 11 cifre.', 'perladetersivi' ); ?>"
			data-msg-field="<?php esc_attr_e( 'Controlla questo campo.', 'perladetersivi' ); ?>"
			data-msg-invalid="<?php esc_attr_e( 'Controlla i campi evidenziati.', 'perladetersivi' ); ?>"
			<?php echo perladetersivi_form_attrs( 'b2b' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php perladetersivi_form_hidden( 'b2b' ); ?>
			<div class="field"><label for="b-azienda"><?php esc_html_e( 'Ragione sociale', 'perladetersivi' ); ?></label><input id="b-azienda" name="azienda" class="input" autocomplete="organization" required></div>
			<div class="field"><label for="b-piva"><?php esc_html_e( 'Partita IVA', 'perladetersivi' ); ?></label><input id="b-piva" name="piva" class="input" inputmode="numeric" pattern="[0-9]{11}" required></div>
			<div class="field"><label for="b-nome"><?php esc_html_e( 'Nome e cognome', 'perladetersivi' ); ?></label><input id="b-nome" name="nome" class="input" autocomplete="name" required></div>
			<div class="field"><label for="b-tipo"><?php esc_html_e( 'Tipo di attività', 'perladetersivi' ); ?></label>
				<select id="b-tipo" name="tipo" class="input select-chevron" required>
					<option value=""><?php esc_html_e( 'Seleziona', 'perladetersivi' ); ?></option>
					<?php foreach ( $perladetersivi_tipi as $perladetersivi_tipo ) : ?>
						<option><?php echo esc_html( $perladetersivi_tipo ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field"><label for="b-email"><?php esc_html_e( 'Email', 'perladetersivi' ); ?></label><input id="b-email" type="email" name="email" class="input" autocomplete="email" required></div>
			<div class="field"><label for="b-tel"><?php esc_html_e( 'Telefono', 'perladetersivi' ); ?></label><input id="b-tel" type="tel" name="tel" class="input" autocomplete="tel"></div>
			<div class="field sm:col-span-2"><label for="b-msg"><?php esc_html_e( 'Messaggio', 'perladetersivi' ); ?></label><textarea id="b-msg" name="msg" rows="4" class="input resize-y"></textarea></div>
			<label class="flex items-start gap-3 text-sm text-ink-soft sm:col-span-2">
				<input type="checkbox" name="privacy" required class="mt-0.5 size-4 shrink-0 accent-navy-800">
				<span>
					<?php
					printf(
						/* translators: %s: link all'informativa privacy */
						esc_html__( 'Ho letto l’%s.', 'perladetersivi' ),
						'<a href="' . esc_url( perladetersivi_url( '/informativa-privacy/' ) ) . '" class="underline hover:text-perla-red">' . esc_html__( 'informativa privacy', 'perladetersivi' ) . '</a>'
					);
					?>
				</span>
			</label>
			<div class="flex flex-wrap items-center gap-4 sm:col-span-2">
				<button type="submit" class="btn btn-navy"><?php esc_html_e( 'Invia la richiesta', 'perladetersivi' ); ?></button>
				<p class="text-sm font-semibold" role="status" aria-live="polite" data-form-status><?php perladetersivi_form_messaggio( 'b2b' ); ?></p>
			</div>
		</form>
	</div>
</section>

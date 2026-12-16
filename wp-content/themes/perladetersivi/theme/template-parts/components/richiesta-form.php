<?php
/**
 * Modulo di richiesta generico, costruito dai campi del tipo in perladetersivi_moduli().
 *
 * Argomenti: tipo, titolo (opzionale), intro (opzionale), class (classi del contenitore, opzionale).
 *
 * @package perladetersivi
 */

$perladetersivi_tipo   = $args['tipo'];
$perladetersivi_modulo = perladetersivi_moduli()[ $perladetersivi_tipo ] ?? null;
if ( ! $perladetersivi_modulo ) {
	return;
}
$perladetersivi_esito = perladetersivi_form_esito( $perladetersivi_tipo );
?>
<div id="richiesta" class="scroll-mt-40 <?php echo esc_attr( $args['class'] ?? 'mt-14 border-t border-pearl-200 pt-12' ); ?>">
	<h2 class="text-2xl font-semibold text-navy-800"><?php echo esc_html( $args['titolo'] ?? ( $perladetersivi_modulo['intestazione'] ?? $perladetersivi_modulo['titolo'] ) ); ?></h2>
	<?php if ( ! empty( $args['intro'] ) ) : ?>
		<p class="mt-3 text-ink-soft"><?php echo wp_kses_post( $args['intro'] ); ?></p>
	<?php endif; ?>

	<form id="richiesta-<?php echo esc_attr( $perladetersivi_tipo ); ?>" class="mt-8 grid gap-5 sm:grid-cols-2" novalidate
		data-msg-required="<?php esc_attr_e( 'Campo obbligatorio.', 'perladetersivi' ); ?>"
		data-msg-email="<?php esc_attr_e( 'Controlla l’indirizzo email.', 'perladetersivi' ); ?>"
		data-msg-field="<?php esc_attr_e( 'Controlla questo campo.', 'perladetersivi' ); ?>"
		data-msg-invalid="<?php esc_attr_e( 'Controlla i campi evidenziati.', 'perladetersivi' ); ?>"
		<?php echo perladetersivi_form_attrs( $perladetersivi_tipo ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php perladetersivi_form_hidden( $perladetersivi_tipo ); ?>
		<?php
		foreach ( $perladetersivi_modulo['campi'] as $perladetersivi_nome => $perladetersivi_campo ) :
			$perladetersivi_type = $perladetersivi_campo['type'] ?? 'text';
			$perladetersivi_id   = 'r-' . $perladetersivi_tipo . '-' . $perladetersivi_nome;
			$perladetersivi_req  = ! empty( $perladetersivi_campo['required'] );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$perladetersivi_val = isset( $perladetersivi_campo['query'], $_GET[ $perladetersivi_campo['query'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ $perladetersivi_campo['query'] ] ) ) : '';
			$perladetersivi_common = sprintf(
				'id="%1$s" name="%2$s"%3$s%4$s%5$s',
				esc_attr( $perladetersivi_id ),
				esc_attr( $perladetersivi_nome ),
				$perladetersivi_req ? ' required' : '',
				! empty( $perladetersivi_campo['autocomplete'] ) ? ' autocomplete="' . esc_attr( $perladetersivi_campo['autocomplete'] ) . '"' : '',
				! empty( $perladetersivi_campo['pattern'] ) ? ' pattern="' . esc_attr( $perladetersivi_campo['pattern'] ) . '"' : ''
			);

			if ( 'checkbox' === $perladetersivi_type ) :
				?>
				<label class="flex items-start gap-3 text-sm text-ink-soft sm:col-span-2">
					<input type="checkbox" <?php echo $perladetersivi_common; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> value="1" class="mt-0.5 size-4 shrink-0 accent-navy-800">
					<span>
						<?php
						if ( ! empty( $perladetersivi_campo['privacy'] ) ) {
							printf(
								/* translators: %s: link all'informativa privacy */
								esc_html__( 'Ho letto l’%s.', 'perladetersivi' ),
								'<a href="' . esc_url( perladetersivi_url( '/informativa-privacy/' ) ) . '" class="underline hover:text-perla-red">' . esc_html__( 'informativa privacy', 'perladetersivi' ) . '</a>'
							);
						} else {
							echo esc_html( $perladetersivi_campo['label'] );
						}
						?>
					</span>
				</label>
				<?php
				continue;
			endif;

			$perladetersivi_full = 'textarea' === $perladetersivi_type || 'full' === ( $perladetersivi_campo['width'] ?? '' );
			?>
			<div class="field<?php echo $perladetersivi_full ? ' sm:col-span-2' : ''; ?>">
				<label for="<?php echo esc_attr( $perladetersivi_id ); ?>"><?php echo esc_html( $perladetersivi_campo['label'] ); ?><?php echo $perladetersivi_req ? '' : ' <span class="font-normal text-ink-soft">' . esc_html__( '(facoltativo)', 'perladetersivi' ) . '</span>'; ?></label>
				<?php if ( 'textarea' === $perladetersivi_type ) : ?>
					<textarea <?php echo $perladetersivi_common; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> rows="4" class="input resize-y"><?php echo esc_textarea( $perladetersivi_val ); ?></textarea>
				<?php elseif ( 'select' === $perladetersivi_type ) : ?>
					<select <?php echo $perladetersivi_common; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="input select-chevron">
						<option value=""><?php esc_html_e( 'Seleziona', 'perladetersivi' ); ?></option>
						<?php foreach ( $perladetersivi_campo['options'] as $perladetersivi_opt ) : ?>
							<option><?php echo esc_html( $perladetersivi_opt ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input type="<?php echo esc_attr( $perladetersivi_type ); ?>" <?php echo $perladetersivi_common; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> value="<?php echo esc_attr( $perladetersivi_val ); ?>" class="input"<?php echo 'date' === $perladetersivi_type ? ' max="' . esc_attr( wp_date( 'Y-m-d' ) ) . '"' : ''; ?>>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<div class="flex flex-wrap items-center gap-4 sm:col-span-2">
			<button type="submit" class="btn btn-navy"><?php echo esc_html( $perladetersivi_modulo['invio'] ?? __( 'Invia la richiesta', 'perladetersivi' ) ); ?></button>
			<p class="text-sm font-semibold" role="status" aria-live="polite" data-form-status<?php echo $perladetersivi_esito ? ' data-tone="' . ( 'ok' === $perladetersivi_esito ? 'ok' : 'error' ) . '"' : ''; ?>><?php perladetersivi_form_messaggio( $perladetersivi_tipo ); ?></p>
		</div>
	</form>
</div>

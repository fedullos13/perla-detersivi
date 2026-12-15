<?php
/**
 * Card di un kit (home, pagina Kit & Novità): foto, nome, contenuto, pezzi,
 * prezzo, spedizione fissa, aggiunta al carrello e link alla scheda.
 *
 * Argomenti: product (WC_Product), titolo (h2 | h3, default h3).
 *
 * @package perladetersivi
 */

$perladetersivi_product = $args['product'] ?? null;
if ( ! $perladetersivi_product instanceof WC_Product ) {
	return;
}

$perladetersivi_kit   = perladetersivi_kit( $perladetersivi_product );
$perladetersivi_pezzi = perladetersivi_kit_pezzi( $perladetersivi_kit );
$perladetersivi_fissa = perladetersivi_kit_spedizione( $perladetersivi_product );
$perladetersivi_link  = $perladetersivi_product->get_permalink();
$perladetersivi_nome  = $perladetersivi_product->get_name();
$perladetersivi_tag   = 'h2' === ( $args['titolo'] ?? '' ) ? 'h2' : 'h3';
$perladetersivi_meta  = array();
if ( $perladetersivi_pezzi ) {
	$perladetersivi_meta[] = sprintf( /* translators: %d: pezzi */ _n( '%d pezzo', '%d pezzi', $perladetersivi_pezzi, 'perladetersivi' ), $perladetersivi_pezzi );
}
if ( null !== $perladetersivi_fissa ) {
	/* translators: %s: costo della spedizione */
	$perladetersivi_meta[] = sprintf( __( 'spedizione fissa %s', 'perladetersivi' ), wp_strip_all_tags( wc_price( $perladetersivi_fissa ) ) );
}
?>
<li class="kit-card group" data-reveal>
	<a href="<?php echo esc_url( $perladetersivi_link ); ?>" class="kit-card-media bg-catalogo" tabindex="-1" aria-hidden="true">
		<span class="bubble absolute top-[16%] right-[9%] size-8" aria-hidden="true"></span>
		<span class="bubble absolute bottom-[16%] left-[8%] size-5" aria-hidden="true"></span>
		<?php
		perladetersivi_img(
			array(
				'url'   => $perladetersivi_product->get_image_id() ? $perladetersivi_product->get_image_id() : '',
				'alt'   => '',
				'class' => 'kit-card-img',
			)
		);
		?>
	</a>
	<div class="kit-card-body">
		<?php echo '<' . esc_html( $perladetersivi_tag ) . ' class="kit-card-title">'; ?>
			<a href="<?php echo esc_url( $perladetersivi_link ); ?>"><?php echo esc_html( $perladetersivi_nome ); ?></a>
		<?php echo '</' . esc_html( $perladetersivi_tag ) . '>'; ?>
		<?php if ( $perladetersivi_kit ) : ?>
			<ul class="kit-card-list" aria-label="<?php esc_attr_e( 'Nel kit', 'perladetersivi' ); ?>">
				<?php foreach ( $perladetersivi_kit as $perladetersivi_riga ) : ?>
					<li><span class="tabular font-bold text-navy-800"><?php echo (int) $perladetersivi_riga['qty']; ?> ×</span> <?php echo esc_html( $perladetersivi_riga['nome'] ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $perladetersivi_meta ) : ?>
			<p class="kit-card-meta"><?php echo esc_html( implode( ' · ', $perladetersivi_meta ) ); ?></p>
		<?php endif; ?>
		<div class="kit-card-foot">
			<p class="kit-card-price tabular"><?php perladetersivi_the_price( $perladetersivi_product ); ?></p>
			<?php if ( perladetersivi_can_quick_add( $perladetersivi_product ) ) : ?>
				<?php /* translators: %s: nome del kit */ ?>
				<button type="button" class="btn btn-red" data-add-to-cart data-product-id="<?php echo (int) $perladetersivi_product->get_id(); ?>" data-product-name="<?php echo esc_attr( $perladetersivi_nome ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Aggiungi al carrello: %s', 'perladetersivi' ), $perladetersivi_nome ) ); ?>">
					<?php echo perladetersivi_icon( 'bag', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-label><?php esc_html_e( 'Aggiungi al carrello', 'perladetersivi' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<a href="<?php echo esc_url( $perladetersivi_link ); ?>" class="link-arrow mt-5"><?php esc_html_e( 'Scopri il kit', 'perladetersivi' ); ?></a>
	</div>
</li>

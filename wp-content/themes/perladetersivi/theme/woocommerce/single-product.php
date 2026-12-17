<?php
/**
 * Pagina prodotto (prodotto.html del mockup): galleria, riepilogo e acquisto,
 * descrizione, dettagli ad accordion, correlati, barra d'acquisto su mobile.
 * Gli hook del modulo di acquisto restano (pagamenti rapidi di WooPayments).
 *
 * @package perladetersivi
 */

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	$perladetersivi_id    = $product->get_id();
	$perladetersivi_term  = perladetersivi_product_cat( $perladetersivi_id );
	$perladetersivi_f     = static function ( $name ) use ( $perladetersivi_id ) {
		return (string) perladetersivi_field( $name, '', $perladetersivi_id );
	};
	$perladetersivi_nome  = $product->get_name();
	$perladetersivi_tipo  = $perladetersivi_f( 'prod_tipo' );
	$perladetersivi_breve = ( $perladetersivi_tipo && 0 === stripos( $perladetersivi_nome, $perladetersivi_tipo ) ) ? trim( substr( $perladetersivi_nome, strlen( $perladetersivi_tipo ) ) ) : $perladetersivi_nome;
	$perladetersivi_lav   = (int) $perladetersivi_f( 'prod_lavaggi' );
	$perladetersivi_price = '' !== $product->get_price() ? (float) wc_get_price_to_display( $product ) : null;
	$perladetersivi_buy   = $product->is_purchasable() && $product->is_in_stock();
	$perladetersivi_imgs  = array_values( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$perladetersivi_formato = $perladetersivi_f( 'prod_formato' );
	$perladetersivi_var     = array();
	$perladetersivi_sel     = null;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $perladetersivi_vid ) {
			$perladetersivi_v = wc_get_product( $perladetersivi_vid );
			if ( ! $perladetersivi_v || ! $perladetersivi_v->variation_is_visible() ) {
				continue;
			}
			$perladetersivi_attrs  = $perladetersivi_v->get_variation_attributes();
			$perladetersivi_var[] = array(
				'id'     => $perladetersivi_vid,
				'name'   => (string) key( $perladetersivi_attrs ),
				'value'  => (string) reset( $perladetersivi_attrs ),
				'valore' => '' !== $perladetersivi_v->get_price() ? (float) wc_get_price_to_display( $perladetersivi_v ) : null,
				'img'    => $perladetersivi_v->get_image_id() ? $perladetersivi_v->get_image_id() : $product->get_image_id(),
				'buy'    => $perladetersivi_v->is_purchasable() && $perladetersivi_v->is_in_stock(),
			);
		}
		foreach ( $perladetersivi_var as $perladetersivi_v ) {
			if ( $perladetersivi_v['buy'] ) {
				$perladetersivi_sel = $perladetersivi_v;
				break;
			}
		}
		$perladetersivi_sel  = $perladetersivi_sel ? $perladetersivi_sel : ( $perladetersivi_var[0] ?? null );
		$perladetersivi_imgs = array_values( array_unique( array_filter( array_merge( wp_list_pluck( $perladetersivi_var, 'img' ), $perladetersivi_imgs ) ) ) );
		if ( $perladetersivi_sel ) {
			$perladetersivi_formato = $perladetersivi_sel['value'];
			$perladetersivi_price   = $perladetersivi_sel['valore'];
			$perladetersivi_buy     = $perladetersivi_sel['buy'];
		}
	}
	$perladetersivi_presto = null === $perladetersivi_price;
	$perladetersivi_scheda = perladetersivi_scheda_prodotto( $product );
	$perladetersivi_kit    = perladetersivi_kit( $product );
	$perladetersivi_fissa  = $perladetersivi_kit ? perladetersivi_kit_spedizione( $product ) : null;
	$perladetersivi_form   = $product->is_type( array( 'simple', 'variable' ) );
	$perladetersivi_punti = array(
		array( 'scia', 'text-amm', $perladetersivi_f( 'prod_punto_1' ) ),
		array( 'morbido', 'text-[#7C4FD0]', $perladetersivi_f( 'prod_punto_2' ) ),
		array( 'perle', '', $perladetersivi_f( 'prod_punto_3' ) ),
	);
	$perladetersivi_card  = 'flex flex-col items-start gap-2 rounded-2xl bg-white p-4 text-sm leading-snug font-semibold';
	$perladetersivi_radio = 'size-5 shrink-0 rounded-full ring-2 ring-navy-800/30 group-has-checked:bg-navy-800 group-has-checked:ring-navy-800 group-has-checked:[box-shadow:inset_0_0_0_4px_#fff]';
	$perladetersivi_opt   = 'group relative flex cursor-pointer items-center justify-between gap-4 rounded-2xl bg-white px-5 py-4 ring-2 ring-navy-800/10 transition-[box-shadow] hover:ring-navy-800/40 has-[:checked]:ring-navy-800';
	$perladetersivi_info  = array_filter(
		array(
			__( 'Formato', 'perladetersivi' )   => $perladetersivi_var ? implode( ' / ', wp_list_pluck( $perladetersivi_var, 'value' ) ) : $perladetersivi_formato,
			__( 'Peso', 'perladetersivi' )      => $product->has_weight() ? wc_format_weight( $product->get_weight() ) : '',
			__( 'Lavaggi', 'perladetersivi' )   => $perladetersivi_lav ? (string) $perladetersivi_lav : '',
			__( 'Fragranza', 'perladetersivi' ) => $perladetersivi_f( 'prod_fragranza' ),
			__( 'Categoria', 'perladetersivi' ) => wp_strip_all_tags( wc_get_product_category_list( $perladetersivi_id, ', ' ) ),
		)
	);
	if ( $perladetersivi_kit ) {
		$perladetersivi_formato = sprintf( /* translators: %d: pezzi */ _n( '%d pezzo', '%d pezzi', perladetersivi_kit_pezzi( $perladetersivi_kit ), 'perladetersivi' ), perladetersivi_kit_pezzi( $perladetersivi_kit ) );
	}
	$perladetersivi_misura = implode( ' · ', array_filter( array( $perladetersivi_formato, $perladetersivi_lav ? sprintf( /* translators: %d: lavaggi */ _n( '%d lavaggio', '%d lavaggi', $perladetersivi_lav, 'perladetersivi' ), $perladetersivi_lav ) : '' ) ) );
	$perladetersivi_related = array_slice( wc_get_related_products( $perladetersivi_id, 6 ), 0, 3 );
	?>
	<div class="relative pt-(--header-h)" data-barba="container" data-barba-namespace="negozio">
		<div class="scent-layer z-[5]" data-scent-layer aria-hidden="true"></div>

		<section class="relative pt-6 pb-20" data-product-hero>
			<div class="wrap relative z-10">
				<?php do_action( 'woocommerce_before_single_product' ); ?>
				<nav aria-label="<?php esc_attr_e( 'Percorso', 'perladetersivi' ); ?>" class="text-sm text-ink-soft">
					<ol class="flex flex-wrap items-center gap-2">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-perla-red"><?php esc_html_e( 'Home', 'perladetersivi' ); ?></a></li>
						<?php if ( $perladetersivi_term ) : ?>
							<li aria-hidden="true">/</li>
							<li><a href="<?php echo esc_url( get_term_link( $perladetersivi_term ) ); ?>" class="hover:text-perla-red"><?php echo esc_html( $perladetersivi_term->name ); ?></a></li>
						<?php endif; ?>
						<li aria-hidden="true">/</li>
						<li aria-current="page" class="font-semibold text-ink"><?php echo esc_html( $perladetersivi_breve ); ?></li>
					</ol>
				</nav>

				<div class="mt-6 grid gap-10 lg:grid-cols-[1.15fr_1fr] lg:gap-16">
					<div class="lg:self-start" data-gallery data-pin data-pin-top="16">
						<div class="relative aspect-square overflow-hidden rounded-[var(--radius-blob)] bg-white ring-1 ring-navy-800/[0.06]">
							<span class="bubble absolute top-[12%] right-[8%] size-10" aria-hidden="true"></span>
							<span class="bubble absolute bottom-[14%] left-[9%] size-6" aria-hidden="true"></span>
							<?php
							perladetersivi_img(
								array(
									'url'     => $perladetersivi_imgs[0] ?? '',
									'alt'     => $perladetersivi_nome,
									'class'   => 'absolute inset-0 m-auto h-[84%] w-auto object-contain transition-opacity duration-300',
									'loading' => 'eager',
									'attrs'   => array(
										'fetchpriority'     => 'high',
										'data-gallery-main' => '1',
									),
								)
							);
							?>
						</div>
						<?php if ( count( $perladetersivi_imgs ) > 1 ) : ?>
							<ul class="mt-4 grid grid-cols-4 gap-3" role="list" aria-label="<?php esc_attr_e( 'Altre immagini', 'perladetersivi' ); ?>">
								<?php
								foreach ( $perladetersivi_imgs as $perladetersivi_n => $perladetersivi_img ) :
									$perladetersivi_alt = get_post_meta( $perladetersivi_img, '_wp_attachment_image_alt', true );
									$perladetersivi_alt = $perladetersivi_alt ? $perladetersivi_alt : $perladetersivi_nome;
									?>
									<li>
										<button type="button" class="aspect-square w-full overflow-hidden rounded-2xl bg-white p-3 ring-2 transition-[box-shadow] hover:ring-navy-800/40 <?php echo 0 === $perladetersivi_n ? 'ring-navy-800' : 'ring-transparent'; ?>" aria-pressed="<?php echo 0 === $perladetersivi_n ? 'true' : 'false'; ?>" data-thumb="<?php echo esc_url( wp_get_attachment_image_url( $perladetersivi_img, 'full' ) ); ?>" data-alt="<?php echo esc_attr( $perladetersivi_alt ); ?>">
											<?php
											perladetersivi_img(
												array(
													'url'   => $perladetersivi_img,
													'alt'   => '',
													'class' => 'size-full object-contain',
												)
											);
											?>
											<span class="sr-only"><?php echo esc_html( $perladetersivi_alt ); ?></span>
										</button>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

					<div>
						<?php if ( $perladetersivi_f( 'prod_etichetta' ) ) : ?>
							<p class="text-[0.8rem] font-bold tracking-[0.16em] text-navy-800 uppercase sm:text-[0.85rem]" data-reveal><?php echo esc_html( $perladetersivi_f( 'prod_etichetta' ) ); ?></p>
						<?php endif; ?>
						<h1 class="h-catalogo mt-5 text-[clamp(2.6rem,5.5vw,4.5rem)] leading-[0.92] font-semibold text-navy-800">
							<?php if ( $perladetersivi_breve !== $perladetersivi_nome ) : ?>
								<span class="block text-[0.45em] font-bold" data-split><?php echo esc_html( $perladetersivi_tipo ); ?></span>
							<?php endif; ?>
							<span class="block" data-split><?php echo esc_html( $perladetersivi_breve ); ?></span>
						</h1>
						<?php if ( $perladetersivi_f( 'prod_sottotitolo' ) ) : ?>
							<p class="mt-4 text-lg text-ink-soft" data-reveal><?php echo esc_html( $perladetersivi_f( 'prod_sottotitolo' ) ); ?></p>
						<?php endif; ?>

						<?php if ( ! $perladetersivi_presto ) : ?>
						<div class="mt-7 flex items-end gap-4" data-reveal>
							<p class="tabular font-display text-5xl leading-none font-semibold text-navy-800" data-variant-price><?php echo $perladetersivi_var ? wp_kses_post( wc_price( $perladetersivi_price ) ) : wp_kses_post( $product->get_price_html() ); ?></p>
							<?php if ( $perladetersivi_misura ) : ?>
								<p class="pb-1 text-sm text-ink-soft">
									<span class="tabular" data-variant-misura><?php echo esc_html( $perladetersivi_misura ); ?></span>
									<?php if ( null !== $perladetersivi_price && $perladetersivi_lav ) : ?>
										<br><span class="tabular" data-variant-lavaggio>
											<?php
											/* translators: %s: prezzo a lavaggio */
											echo wp_kses_post( sprintf( __( '%s a lavaggio', 'perladetersivi' ), wc_price( $perladetersivi_price / $perladetersivi_lav ) ) );
											?>
										</span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</div>
						<?php endif; ?>

						<?php if ( $perladetersivi_kit ) : ?>
							<div class="mt-8 rounded-2xl bg-white p-5" data-reveal>
								<p class="font-semibold"><?php esc_html_e( 'Nel kit', 'perladetersivi' ); ?></p>
								<ul class="mt-3 grid gap-2 text-ink-soft">
									<?php foreach ( $perladetersivi_kit as $perladetersivi_riga ) : ?>
										<li class="flex gap-3">
											<span class="tabular w-8 shrink-0 font-bold text-navy-800"><?php echo (int) $perladetersivi_riga['qty']; ?> ×</span>
											<?php if ( $perladetersivi_riga['product'] ) : ?>
												<a href="<?php echo esc_url( get_permalink( $perladetersivi_riga['product']->get_parent_id() ? $perladetersivi_riga['product']->get_parent_id() : $perladetersivi_riga['product']->get_id() ) ); ?>" class="underline decoration-navy-800/25 underline-offset-4 hover:text-perla-red"><?php echo esc_html( $perladetersivi_riga['nome'] ); ?></a>
											<?php else : ?>
												<span><?php echo esc_html( $perladetersivi_riga['nome'] ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( $perladetersivi_lav || $perladetersivi_f( 'prod_punto_1' ) . $perladetersivi_f( 'prod_punto_2' ) . $perladetersivi_f( 'prod_punto_3' ) ) : ?>
							<ul class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4" data-reveal>
								<?php foreach ( $perladetersivi_punti as $perladetersivi_punto ) : ?>
									<?php if ( $perladetersivi_punto[2] ) : ?>
										<li class="<?php echo esc_attr( $perladetersivi_card ); ?>">
											<?php if ( 'perle' === $perladetersivi_punto[0] ) : ?>
												<span class="flex gap-1" aria-hidden="true"><span class="pearl size-3.5 [--c:#E2508F]"></span><span class="pearl size-3.5 [--c:#9FB4FF]"></span><span class="pearl size-3.5 [--c:#F6D58A]"></span></span>
											<?php else : ?>
												<?php echo perladetersivi_icon( $perladetersivi_punto[0], 'size-6 ' . $perladetersivi_punto[1], array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<?php endif; ?>
											<?php echo esc_html( $perladetersivi_punto[2] ); ?>
										</li>
									<?php endif; ?>
								<?php endforeach; ?>
								<?php if ( $perladetersivi_lav ) : ?>
									<li class="<?php echo esc_attr( $perladetersivi_card ); ?>">
										<?php echo perladetersivi_icon( 'flacone', 'size-6 text-lav', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php echo esc_html( sprintf( /* translators: %d: lavaggi */ _n( '%d lavaggio', '%d lavaggi', $perladetersivi_lav, 'perladetersivi' ), $perladetersivi_lav ) ); ?>
									</li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>

						<?php if ( $perladetersivi_presto ) : ?>
							<div class="mt-9 border-t border-navy-800/10 pt-8">
								<p class="flex w-full items-center justify-center gap-2 rounded-full bg-pearl-200 px-6 py-4 font-semibold text-navy-800"><?php esc_html_e( 'Presto disponibile online', 'perladetersivi' ); ?></p>
							</div>
						<?php elseif ( $perladetersivi_form ) : ?>
							<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>
							<form class="mt-9 border-t border-navy-800/10 pt-8" action="<?php echo esc_url( $product->get_permalink() ); ?>" method="post" enctype="multipart/form-data" data-product-form data-product-name="<?php echo esc_attr( $perladetersivi_nome ); ?>">
								<?php if ( $perladetersivi_var ) : ?>
									<fieldset class="mb-7">
										<legend class="font-semibold"><?php esc_html_e( 'Formato', 'perladetersivi' ); ?></legend>
										<div class="mt-3 flex flex-wrap gap-3">
											<?php
											foreach ( $perladetersivi_var as $perladetersivi_v ) :
												$perladetersivi_vmis = implode( ' · ', array_filter( array( $perladetersivi_v['value'], $perladetersivi_lav ? sprintf( /* translators: %d: lavaggi */ _n( '%d lavaggio', '%d lavaggi', $perladetersivi_lav, 'perladetersivi' ), $perladetersivi_lav ) : '' ) ) );
												$perladetersivi_data = array(
													'id'     => $perladetersivi_v['id'],
													'prezzo' => null !== $perladetersivi_v['valore'] ? wc_price( $perladetersivi_v['valore'] ) : '',
													'misura' => $perladetersivi_vmis,
													'img'    => $perladetersivi_v['img'] ? wp_get_attachment_image_url( $perladetersivi_v['img'], 'full' ) : '',
													'buy'    => $perladetersivi_v['buy'],
												);
												?>
												<label class="cursor-pointer">
													<input type="radio" name="<?php echo esc_attr( $perladetersivi_v['name'] ); ?>" value="<?php echo esc_attr( $perladetersivi_v['value'] ); ?>" class="peer sr-only" data-variant="<?php echo esc_attr( wp_json_encode( $perladetersivi_data ) ); ?>"<?php checked( $perladetersivi_sel && $perladetersivi_sel['id'] === $perladetersivi_v['id'] ); ?>>
													<span class="tabular inline-flex min-w-20 items-center justify-center rounded-full bg-white px-5 py-2.5 font-semibold text-navy-800 ring-2 ring-navy-800/10 transition-[box-shadow,background-color,color] peer-checked:bg-navy-800 peer-checked:text-white peer-checked:ring-navy-800 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy-800 hover:ring-navy-800/40"><?php echo esc_html( $perladetersivi_v['value'] ); ?></span>
												</label>
											<?php endforeach; ?>
										</div>
										<input type="hidden" name="variation_id" value="<?php echo (int) ( $perladetersivi_sel['id'] ?? 0 ); ?>" data-variation-id>
									</fieldset>
								<?php endif; ?>
								<?php if ( perladetersivi_abbonamento_attivo() ) : ?>
								<fieldset>
									<legend class="font-semibold"><?php esc_html_e( 'Come vuoi riceverlo?', 'perladetersivi' ); ?></legend>
									<div class="mt-3 grid gap-3">
										<label class="<?php echo esc_attr( $perladetersivi_opt ); ?>">
											<input type="radio" name="perladetersivi_acquisto" value="single" class="peer sr-only" checked>
											<span class="flex items-center gap-3"><span class="<?php echo esc_attr( $perladetersivi_radio ); ?>"></span><span class="font-semibold"><?php esc_html_e( 'Acquisto singolo', 'perladetersivi' ); ?></span></span>
											<span class="tabular font-bold text-navy-800" data-variant-price><?php echo wp_kses_post( wc_price( $perladetersivi_price ) ); ?></span>
										</label>
										<label class="<?php echo esc_attr( $perladetersivi_opt ); ?> cursor-not-allowed opacity-60">
											<input type="radio" name="perladetersivi_acquisto" value="sub" class="peer sr-only" disabled>
											<span class="flex items-center gap-3"><span class="<?php echo esc_attr( $perladetersivi_radio ); ?>"></span><span><span class="block font-semibold"><?php esc_html_e( 'Ricevilo a casa', 'perladetersivi' ); ?> <span class="tbd">[FREQUENZA]</span></span><span class="text-sm text-ink-soft"><?php esc_html_e( 'stop quando vuoi', 'perladetersivi' ); ?></span></span></span>
											<span class="tabular font-bold text-navy-800"><span class="tbd">[PREZZO]</span> €</span>
										</label>
									</div>
								</fieldset>
								<?php endif; ?>
								<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>
								<div class="mt-5 flex gap-3">
									<?php do_action( 'woocommerce_before_add_to_cart_quantity' ); ?>
									<div class="flex items-center rounded-full bg-white ring-2 ring-navy-800/10" data-qty>
										<button type="button" class="grid size-12 place-items-center rounded-full text-navy-800 hover:bg-pearl-200" data-step="-1" aria-label="<?php esc_attr_e( 'Diminuisci quantità', 'perladetersivi' ); ?>"><?php echo perladetersivi_icon( 'minus', 'size-4', array( 'stroke-width' => '2.4' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
										<label for="qty" class="sr-only"><?php esc_html_e( 'Quantità', 'perladetersivi' ); ?></label>
										<input id="qty" type="number" name="quantity" min="1" max="99" value="1" inputmode="numeric" class="tabular w-10 [appearance:textfield] bg-transparent text-center font-bold [&::-webkit-inner-spin-button]:appearance-none" data-qty-input>
										<button type="button" class="grid size-12 place-items-center rounded-full text-navy-800 hover:bg-pearl-200" data-step="1" aria-label="<?php esc_attr_e( 'Aumenta quantità', 'perladetersivi' ); ?>"><?php echo perladetersivi_icon( 'plus', 'size-4', array( 'stroke-width' => '2.4' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
									</div>
									<?php do_action( 'woocommerce_after_add_to_cart_quantity' ); ?>
									<button type="submit" name="add-to-cart" value="<?php echo (int) $perladetersivi_id; ?>" class="btn btn-red flex-1 whitespace-nowrap max-sm:px-4 max-sm:text-[0.95rem] disabled:cursor-not-allowed disabled:opacity-50" data-product-id="<?php echo (int) ( $perladetersivi_sel['id'] ?? $perladetersivi_id ); ?>"<?php disabled( ! $perladetersivi_buy ); ?>>
										<?php echo perladetersivi_icon( 'bag', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span data-label><?php esc_html_e( 'Aggiungi al carrello', 'perladetersivi' ); ?></span>
									</button>
								</div>
								<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
								<?php echo wp_kses_post( wc_get_stock_html( $product ) ); ?>
								<?php if ( null !== $perladetersivi_fissa || perladetersivi_has_spedizione() ) : ?>
									<p class="mt-4 flex items-center gap-2 text-sm text-ink-soft">
										<?php echo perladetersivi_icon( 'truck', 'size-5 text-navy-800', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php
										if ( null !== $perladetersivi_fissa ) {
											/* translators: %s: costo della spedizione */
											echo wp_kses_post( sprintf( __( 'Spedizione fissa %s', 'perladetersivi' ), wc_price( $perladetersivi_fissa ) ) );
										} else {
											perladetersivi_the_spedizione();
										}
										?>
									</p>
								<?php endif; ?>
							</form>
							<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
						<?php else : ?>
							<div class="mt-9 border-t border-navy-800/10 pt-8"><?php woocommerce_template_single_add_to_cart(); ?></div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( get_the_content() ) : ?>
			<section class="relative overflow-hidden bg-catalogo py-24 text-white sm:py-32">
				<div class="pointer-events-none absolute inset-0" aria-hidden="true">
					<span class="bubble bubble-bob absolute top-[12%] left-[3%] size-16 max-sm:hidden" aria-hidden="true"></span>
					<span class="bubble bubble-bob absolute top-[8%] right-[5%] size-24 max-sm:hidden" aria-hidden="true"></span>
					<span class="bubble bubble-bob absolute right-[20%] bottom-[10%] size-10 max-sm:hidden" aria-hidden="true"></span>
				</div>
				<div class="wrap relative z-10 grid gap-14 <?php echo $perladetersivi_f( 'prod_desc_immagine' ) ? 'lg:grid-cols-[1.2fr_1fr] lg:items-center lg:gap-20' : ''; ?>">
					<div>
						<h2 class="h-catalogo text-[clamp(2.2rem,4.5vw,3.75rem)] leading-[1] font-semibold" data-split><?php echo esc_html( $perladetersivi_f( 'prod_desc_titolo' ) ? $perladetersivi_f( 'prod_desc_titolo' ) : $perladetersivi_nome ); ?></h2>
						<div class="mt-7 max-w-[36rem] space-y-4 text-lg leading-relaxed text-white/85" data-reveal><?php the_content(); ?></div>
					</div>
					<?php if ( $perladetersivi_f( 'prod_desc_immagine' ) ) : ?>
						<div class="relative mx-auto w-full max-w-[26rem] text-center">
							<?php
							perladetersivi_img(
								array(
									'url'   => perladetersivi_field( 'prod_desc_immagine', '', $perladetersivi_id ),
									'class' => 'relative z-10 mx-auto h-auto w-[86%]',
									'attrs' => array( 'data-fairy' => '1' ),
								)
							);
							?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="relative py-24">
			<div class="wrap relative z-10 grid gap-12 lg:grid-cols-[1fr_1.4fr] lg:gap-20">
				<h2 class="h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800"><?php echo wp_kses_post( __( 'Tutto quello che c’è da <span>sapere</span>', 'perladetersivi' ) ); ?></h2>
				<div class="divide-y divide-navy-800/10 border-y border-navy-800/10">
					<details class="group py-2" open>
						<summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-display text-2xl font-bold text-navy-800 [&::-webkit-details-marker]:hidden"><?php esc_html_e( 'Come si usa', 'perladetersivi' ); ?><?php echo perladetersivi_icon( 'plus', 'size-6 shrink-0 transition-transform duration-300 group-open:rotate-45' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<div class="pb-6 text-ink-soft">
							<p><?php perladetersivi_tbd( $perladetersivi_f( 'prod_uso' ), '[Modo d’uso, da etichetta]' ); ?></p>
							<p class="mt-3"><?php perladetersivi_tbd( $perladetersivi_f( 'prod_dosaggio' ), '[Dosaggio per acqua dolce / media / dura, da etichetta]' ); ?></p>
						</div>
					</details>
					<details class="group py-2">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-display text-2xl font-bold text-navy-800 [&::-webkit-details-marker]:hidden"><?php esc_html_e( 'Ingredienti e sicurezza', 'perladetersivi' ); ?><?php echo perladetersivi_icon( 'plus', 'size-6 shrink-0 transition-transform duration-300 group-open:rotate-45' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<div class="pb-6 text-ink-soft">
							<p><?php esc_html_e( 'Allergeni e composizione sono riportati in etichetta e nella scheda del prodotto.', 'perladetersivi' ); ?></p>
							<?php if ( $perladetersivi_scheda ) : ?>
								<a href="<?php echo esc_url( $perladetersivi_scheda ); ?>" class="link-arrow mt-4" target="_blank" rel="noopener"><?php esc_html_e( 'Scarica la scheda composizione (PDF)', 'perladetersivi' ); ?></a>
							<?php endif; ?>
						</div>
					</details>
					<?php if ( $perladetersivi_info ) : ?>
						<details class="group py-2">
							<summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-display text-2xl font-bold text-navy-800 [&::-webkit-details-marker]:hidden"><?php esc_html_e( 'Informazioni aggiuntive', 'perladetersivi' ); ?><?php echo perladetersivi_icon( 'plus', 'size-6 shrink-0 transition-transform duration-300 group-open:rotate-45' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
							<dl class="grid grid-cols-[auto_1fr] gap-x-10 gap-y-3 pb-6">
								<?php foreach ( $perladetersivi_info as $perladetersivi_label => $perladetersivi_value ) : ?>
									<dt class="font-semibold"><?php echo esc_html( $perladetersivi_label ); ?></dt><dd class="tabular text-ink-soft"><?php echo esc_html( $perladetersivi_value ); ?></dd>
								<?php endforeach; ?>
							</dl>
						</details>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<?php
		$perladetersivi_home_id = (int) get_option( 'page_on_front' );
		$perladetersivi_home    = perladetersivi_contenuti_home();
		get_template_part( 'template-parts/sections/home/respira', null, perladetersivi_contenuto( 'home_respira', $perladetersivi_home['respira'], $perladetersivi_home_id ? $perladetersivi_home_id : false ) );
		?>

		<?php if ( $perladetersivi_related ) : ?>
			<section class="relative pt-24 pb-28">
				<div class="wrap relative z-10">
					<div class="flex flex-wrap items-end justify-between gap-5">
						<h2 class="h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800"><?php esc_html_e( 'Scopri anche', 'perladetersivi' ); ?></h2>
						<?php if ( $perladetersivi_term ) : ?>
							<?php /* translators: %s: categoria */ ?>
							<a href="<?php echo esc_url( get_term_link( $perladetersivi_term ) ); ?>" class="link-arrow"><?php echo esc_html( sprintf( __( 'Vedi tutti: %s', 'perladetersivi' ), $perladetersivi_term->name ) ); ?></a>
						<?php endif; ?>
					</div>
					<ul class="mt-10 grid gap-x-5 gap-y-10 sm:grid-cols-3">
						<?php
						foreach ( $perladetersivi_related as $perladetersivi_rel ) {
							$perladetersivi_rel = wc_get_product( $perladetersivi_rel );
							if ( $perladetersivi_rel ) {
								get_template_part( 'template-parts/components/prodotto-card', null, perladetersivi_card_args( $perladetersivi_rel, false ) );
							}
						}
						?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $perladetersivi_form && ! $perladetersivi_presto ) : ?>
			<div class="fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-navy-800/10 bg-white px-5 py-3 transition-transform duration-500 ease-(--ease-out-expo) data-[show=true]:translate-y-0 lg:hidden" data-sticky-buy data-show="false">
				<div class="flex items-center gap-4">
					<?php
					perladetersivi_img(
						array(
							'url'   => $perladetersivi_imgs[0] ?? '',
							'alt'   => '',
							'class' => 'h-11 w-auto',
						)
					);
					?>
					<div class="min-w-0 flex-1"><p class="truncate text-sm font-bold"><?php echo esc_html( $perladetersivi_breve ); ?></p><p class="tabular text-sm text-ink-soft" data-variant-price><?php echo wp_kses_post( wc_price( $perladetersivi_price ) ); ?></p></div>
					<button type="button" class="btn btn-red !px-5 !py-3 disabled:opacity-50" data-sticky-submit<?php disabled( ! $perladetersivi_buy ); ?>><span data-label><?php esc_html_e( 'Aggiungi', 'perladetersivi' ); ?></span></button>
				</div>
			</div>
		<?php endif; ?>

		<?php WC()->structured_data->generate_product_data(); ?>
	</div>
	<?php
endwhile;

get_footer();

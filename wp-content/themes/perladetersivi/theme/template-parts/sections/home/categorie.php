<?php
/**
 * Home: categorie ("la collana"), card delle categorie prodotto + "Tutti i prodotti".
 *
 * @package perladetersivi
 */

$perladetersivi_bubbles = array(
	array( 'right-[7%] top-[22%] size-9', 'left-[6%] bottom-[16%] size-6' ),
	array( 'left-[7%] top-[24%] size-8', 'right-[6%] bottom-[20%] size-5' ),
	array( 'right-[10%] top-[30%] size-7', 'left-[8%] bottom-[24%] size-10' ),
);
$perladetersivi_heights = array( 'h-[78%]', 'h-[90%]', 'h-[78%]' );
$perladetersivi_li      = 'shrink-0 basis-[80%] snap-start sm:basis-[46%] lg:basis-[31%] xl:basis-auto';
?>
<section id="categorie" class="relative py-24 sm:py-32">
	<div class="wrap relative z-10">
		<div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
			<div>
				<h2 class="h-catalogo text-[clamp(2.6rem,6vw,4.75rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
				<p class="mt-4 max-w-[30rem] text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>
			</div>
			<a href="<?php echo esc_url( perladetersivi_url( $args['link'] ) ); ?>" class="link-arrow shrink-0"><?php echo esc_html( $args['link_label'] ); ?></a>
		</div>
	</div>

	<div class="relative z-10 mt-12">
		<ul data-cat-track class="necklace wrap flex snap-x snap-mandatory scroll-px-5 gap-4 overflow-x-auto pb-6 sm:scroll-px-8 sm:gap-5 xl:grid xl:grid-cols-4 xl:gap-6 xl:overflow-visible xl:pb-0">
			<?php foreach ( perladetersivi_categorie_home() as $perladetersivi_i => $perladetersivi_card ) : ?>
				<li class="<?php echo esc_attr( $perladetersivi_li ); ?>" data-cat-card>
					<a href="<?php echo esc_url( $perladetersivi_card['url'] ); ?>" class="cat-card group">
						<?php foreach ( $perladetersivi_bubbles[ $perladetersivi_i % 3 ] as $perladetersivi_bubble ) : ?>
							<span class="bubble absolute <?php echo esc_attr( $perladetersivi_bubble ); ?>" aria-hidden="true"></span>
						<?php endforeach; ?>
						<span class="cat-pill"><?php echo wp_kses_post( $perladetersivi_card['etichetta'] ); ?></span>
						<span class="cat-packs">
							<?php
							foreach ( $perladetersivi_card['packs'] as $perladetersivi_n => $perladetersivi_pack ) {
								if ( empty( $perladetersivi_pack['src'] ) && empty( $perladetersivi_pack['url'] ) ) {
									continue;
								}
								perladetersivi_img(
									array_merge(
										$perladetersivi_pack,
										array( 'class' => 'cat-pack w-auto ' . $perladetersivi_heights[ $perladetersivi_n ] )
									)
								);
							}
							?>
						</span>
						<span class="cat-more"><?php echo esc_html( $args['card_cta'] ); ?> <?php echo perladetersivi_icon( 'arrow', 'size-4 transition-transform duration-300 group-hover:translate-x-1', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				</li>
			<?php endforeach; ?>
			<li class="<?php echo esc_attr( $perladetersivi_li ); ?>" data-cat-card>
				<a href="<?php echo esc_url( perladetersivi_url( $args['link'] ) ); ?>" class="cat-card cat-card-all group">
					<span class="bubble absolute top-[14%] right-[9%] size-12" aria-hidden="true"></span>
					<span class="bubble absolute bottom-[30%] left-[10%] size-7" aria-hidden="true"></span>
					<span class="bubble absolute right-[22%] bottom-[16%] size-4" aria-hidden="true"></span>
					<span class="relative z-10 my-auto font-display text-[1.9rem] leading-tight font-semibold"><?php echo wp_kses_post( $args['tutti_titolo'] ); ?></span>
					<span class="cat-more text-white"><?php echo esc_html( $args['tutti_cta'] ); ?> <?php echo perladetersivi_icon( 'arrow', 'size-4 transition-transform duration-300 group-hover:translate-x-1', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			</li>
		</ul>
		<div class="wrap mt-2 flex justify-end gap-2 xl:hidden">
			<button type="button" class="hero-chevron" aria-label="<?php esc_attr_e( 'Categorie precedenti', 'perladetersivi' ); ?>" data-cat-prev><?php echo perladetersivi_icon( 'chev-left', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<button type="button" class="hero-chevron" aria-label="<?php esc_attr_e( 'Categorie successive', 'perladetersivi' ); ?>" data-cat-next><?php echo perladetersivi_icon( 'chev-right', 'size-5', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	</div>
</section>

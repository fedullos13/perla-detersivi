<?php
/**
 * Header: barra spedizione, logo, menu con tendina "Prodotti", account, carrello, Shop.
 *
 * @package perladetersivi
 */

$perladetersivi_menu = perladetersivi_menu_principale();
$perladetersivi_link = 'rounded-full px-3.5 py-2 transition-colors hover:bg-current/10';
$perladetersivi_icon = 'grid size-11 place-items-center rounded-full transition-colors hover:bg-current/10';
?>
<header id="site-header" class="fixed inset-x-0 top-0 z-50 bg-white text-navy-800 shadow-[0_10px_30px_-18px_rgba(13,22,64,.35)]">
	<?php if ( perladetersivi_has_spedizione() ) : ?>
		<div class="bg-perla-red text-white">
			<p class="wrap py-2 text-center text-[0.8125rem] font-semibold"><?php perladetersivi_the_spedizione(); ?></p>
		</div>
	<?php endif; ?>
	<div class="wrap flex h-20 items-center gap-6">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="shrink-0" aria-label="<?php esc_attr_e( 'Perla, torna alla home', 'perladetersivi' ); ?>">
			<?php
			perladetersivi_img(
				array(
					'src'     => 'logo-perla.webp',
					'setting' => 'globale_logo',
					'alt'     => 'Perla',
					'class'   => 'h-16 w-auto',
					'loading' => 'eager',
				)
			);
			?>
		</a>
		<nav aria-label="<?php esc_attr_e( 'Principale', 'perladetersivi' ); ?>" class="ml-4 hidden self-stretch xl:block">
			<ul class="header-links flex h-full items-center gap-1 text-[0.95rem] font-semibold">
				<?php foreach ( $perladetersivi_menu as $perladetersivi_i => $perladetersivi_item ) : ?>
					<?php if ( ! empty( $perladetersivi_item['children'] ) ) : ?>
						<li class="nav-sub" data-nav-sub>
							<a class="nav-sub-trigger <?php echo esc_attr( $perladetersivi_link ); ?>" href="<?php echo esc_url( $perladetersivi_item['url'] ); ?>" aria-haspopup="true" aria-expanded="false" aria-controls="sub-<?php echo (int) $perladetersivi_i; ?>"<?php echo perladetersivi_menu_target( $perladetersivi_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php echo esc_html( $perladetersivi_item['title'] ); ?>
								<?php echo perladetersivi_icon( 'caret', 'nav-caret size-3.5', array( 'stroke-width' => '2.6' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<ul id="sub-<?php echo (int) $perladetersivi_i; ?>" class="nav-sub-panel" aria-label="<?php echo esc_attr( $perladetersivi_item['title'] ); ?>">
								<?php foreach ( $perladetersivi_item['children'] as $perladetersivi_child ) : ?>
									<li><a class="nav-sub-link<?php echo $perladetersivi_child['url'] === $perladetersivi_item['url'] ? ' nav-sub-all' : ''; ?>" href="<?php echo esc_url( $perladetersivi_child['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_child ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_child['title'] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php else : ?>
						<li><a class="<?php echo esc_attr( $perladetersivi_link ); ?>" href="<?php echo esc_url( $perladetersivi_item['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_item['title'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="ml-auto flex items-center gap-1.5">
			<a href="<?php echo esc_url( perladetersivi_url( '/mio-account/' ) ); ?>" class="<?php echo esc_attr( $perladetersivi_icon ); ?>" aria-label="<?php esc_attr_e( 'Il mio account', 'perladetersivi' ); ?>">
				<?php echo perladetersivi_icon( 'account', 'size-[22px]', array( 'stroke-width' => '1.8' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a href="<?php echo esc_url( perladetersivi_url( '/carrello/' ) ); ?>" class="relative <?php echo esc_attr( $perladetersivi_icon ); ?>" aria-haspopup="dialog" aria-controls="carrello" data-cart-open>
				<?php echo perladetersivi_icon( 'bag', 'size-[22px]', array( 'stroke-width' => '1.8' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php perladetersivi_cart_count_badge(); ?>
			</a>
			<a href="<?php echo esc_url( perladetersivi_url( perladetersivi_globale( 'globale_header_cta_link' ) ) ); ?>" class="btn btn-red ml-2 hidden !py-3 sm:inline-flex"><?php echo esc_html( perladetersivi_globale( 'globale_header_cta_label' ) ); ?></a>
			<button type="button" class="<?php echo esc_attr( $perladetersivi_icon ); ?> xl:hidden" aria-controls="nav-mobile" aria-expanded="false" data-nav-toggle>
				<span class="sr-only"><?php esc_html_e( 'Apri il menu', 'perladetersivi' ); ?></span>
				<?php echo perladetersivi_icon( 'menu', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>
</header>

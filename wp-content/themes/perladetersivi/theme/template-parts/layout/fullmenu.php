<?php
/**
 * Menu mobile a tutto schermo (utils/menu.js).
 *
 * @package perladetersivi
 */

$perladetersivi_menu = perladetersivi_menu_principale();
?>
<div id="nav-mobile" class="nav-panel invisible fixed inset-0 z-[60] translate-y-3 bg-catalogo text-white opacity-0 data-[open=true]:visible data-[open=true]:translate-y-0 data-[open=true]:opacity-100" data-open="false" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'perladetersivi' ); ?>" inert>
	<div class="wrap flex h-full flex-col overflow-y-auto pt-6 pb-10" data-lenis-prevent>
		<div class="flex items-center justify-between">
			<?php
			perladetersivi_img(
				array(
					'src'     => 'logo-perla.webp',
					'setting' => 'globale_logo',
					'alt'     => 'Perla',
					'class'   => 'h-12 w-auto rounded-full bg-white p-1',
				)
			);
			?>
			<button type="button" class="grid size-11 place-items-center rounded-full hover:bg-white/10" data-nav-close>
				<span class="sr-only"><?php esc_html_e( 'Chiudi il menu', 'perladetersivi' ); ?></span>
				<?php echo perladetersivi_icon( 'close', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Menu mobile', 'perladetersivi' ); ?>" class="mt-10">
			<ul class="font-display text-[2rem] leading-tight font-bold">
				<?php foreach ( $perladetersivi_menu as $perladetersivi_i => $perladetersivi_item ) : ?>
					<?php if ( ! empty( $perladetersivi_item['children'] ) ) : ?>
						<li>
							<div class="flex items-center justify-between gap-4">
								<a class="block py-2 hover:text-star" href="<?php echo esc_url( $perladetersivi_item['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_item['title'] ); ?></a>
								<button type="button" class="grid size-11 place-items-center rounded-full hover:bg-white/10" aria-expanded="false" aria-controls="sub-m-<?php echo (int) $perladetersivi_i; ?>" data-sub-toggle>
									<span class="sr-only"><?php esc_html_e( 'Mostra le categorie', 'perladetersivi' ); ?></span>
									<?php echo perladetersivi_icon( 'caret', 'size-6 transition-transform duration-300', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
							<ul id="sub-m-<?php echo (int) $perladetersivi_i; ?>" class="mb-2 hidden border-l border-white/20 pl-4 font-sans text-lg font-medium text-white/85" data-sub-list>
								<?php foreach ( $perladetersivi_item['children'] as $perladetersivi_child ) : ?>
									<li><a class="block py-1.5 hover:text-star" href="<?php echo esc_url( $perladetersivi_child['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_child ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_child['title'] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php else : ?>
						<li><a class="block py-2 hover:text-star" href="<?php echo esc_url( $perladetersivi_item['url'] ); ?>"<?php echo perladetersivi_menu_target( $perladetersivi_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $perladetersivi_item['title'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
		<a href="<?php echo esc_url( perladetersivi_url( perladetersivi_globale( 'globale_header_cta_link' ) ) ); ?>" class="btn btn-red mt-auto self-start"><?php echo esc_html( perladetersivi_globale( 'globale_header_cta_label' ) ); ?></a>
	</div>
</div>

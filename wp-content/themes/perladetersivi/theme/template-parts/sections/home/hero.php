<?php
/**
 * Home: hero, slider delle novità (3 slot; una slide senza immagine non viene stampata).
 *
 * @package perladetersivi
 */

$perladetersivi_slides = array_values(
	array_filter(
		$args,
		static function ( $slide ) {
			return '' !== perladetersivi_media_src( $slide['immagine'] ) || '' !== perladetersivi_media_src( $slide['immagine_mobile'] );
		}
	)
);
$perladetersivi_total  = count( $perladetersivi_slides );
$perladetersivi_icons  = array( 'scia', 'stella', 'flacone' );

if ( ! $perladetersivi_total ) {
	return;
}
?>
<section id="hero" class="relative overflow-hidden bg-pearl pt-(--header-h) max-sm:flex max-sm:min-h-svh max-sm:flex-col">
	<div class="relative max-sm:flex max-sm:flex-1 max-sm:flex-col lg:h-[min(50vw,calc(100svh-7.3rem))] lg:min-h-[34rem]" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'In evidenza', 'perladetersivi' ); ?>" data-hero-slider>
		<div class="swiper w-full max-sm:!flex max-sm:flex-1 max-sm:flex-col lg:!h-full" data-hero-swiper data-dot-label="<?php esc_attr_e( 'Vai alla slide %d', 'perladetersivi' ); ?>">
			<div class="swiper-wrapper max-sm:flex-1" aria-live="polite">
				<?php
				foreach ( $perladetersivi_slides as $perladetersivi_i => $perladetersivi_slide ) :
					$perladetersivi_first   = 0 === $perladetersivi_i;
					$perladetersivi_heading = $perladetersivi_first ? 'h1' : 'h2';
					$perladetersivi_desktop = perladetersivi_media_src( $perladetersivi_slide['immagine'] );
					$perladetersivi_mobile  = '' !== perladetersivi_media_src( $perladetersivi_slide['immagine_mobile'] ) ? $perladetersivi_slide['immagine_mobile'] : $perladetersivi_slide['immagine'];
					?>
					<div class="swiper-slide relative !h-auto bg-pearl max-sm:!flex max-sm:flex-col lg:!h-full" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $perladetersivi_i + 1, $perladetersivi_total ) ); ?>">
						<picture>
							<?php if ( $perladetersivi_desktop ) : ?>
								<source media="(min-width: 1024px)" srcset="<?php echo esc_url( $perladetersivi_desktop ); ?>">
							<?php endif; ?>
							<?php
							perladetersivi_img(
								array_merge(
									$perladetersivi_mobile,
									array(
										'alt'     => $perladetersivi_slide['immagine_alt'],
										'class'   => 'aspect-[5/4] w-full object-cover object-[90%_center] sm:aspect-[2/1] sm:object-[72%_center] lg:absolute lg:inset-0 lg:aspect-auto lg:h-full',
										'loading' => $perladetersivi_first ? 'eager' : 'lazy',
										'attrs'   => $perladetersivi_first ? array( 'fetchpriority' => 'high', 'data-hero-banner' => '1' ) : array( 'data-hero-banner' => '1' ),
									)
								)
							);
							?>
						</picture>
						<div class="pointer-events-none absolute inset-0 hidden bg-linear-to-r from-white/92 via-white/70 via-35% to-transparent to-60% lg:block" aria-hidden="true"></div>
						<div class="pointer-events-none absolute inset-x-0 top-0 aspect-[5/4] bg-linear-to-b from-transparent from-72% via-pearl/55 via-88% to-pearl sm:aspect-[2/1] lg:hidden" aria-hidden="true"></div>

						<div class="wrap relative z-10 pt-9 pb-5 max-sm:flex max-sm:flex-1 max-sm:flex-col max-sm:justify-center sm:py-10 lg:flex lg:h-full lg:items-center lg:py-0 lg:max-[1399px]:pl-[5.75rem]">
							<div class="mx-auto max-w-[36rem] text-center lg:mx-0 lg:text-left" data-hero-copy>
								<?php if ( $perladetersivi_slide['etichetta'] ) : ?>
									<p class="inline-flex items-center gap-2 text-[0.8rem] font-bold tracking-[0.16em] text-navy-800 uppercase sm:text-[0.85rem]" data-reveal><?php echo wp_kses_post( $perladetersivi_slide['etichetta'] ); ?></p>
								<?php endif; ?>
								<?php echo '<' . $perladetersivi_heading . ' class="h-catalogo mt-3 text-[min(2.6rem,9.4vw)] leading-[0.95] font-semibold text-navy-800 sm:mt-5 sm:text-[clamp(3.2rem,6.4vw,6rem)]">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="inline-block sm:block" data-split><?php echo wp_kses_post( $perladetersivi_slide['titolo_1'] ); ?></span>
									<?php if ( $perladetersivi_slide['titolo_2'] ) : ?>
										<span class="inline-block sm:block" data-split><?php echo wp_kses_post( $perladetersivi_slide['titolo_2'] ); ?></span>
									<?php endif; ?>
								<?php echo '</' . $perladetersivi_heading . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php if ( $perladetersivi_slide['testo'] ) : ?>
									<p class="mx-auto mt-3 max-w-[30rem] text-[0.95rem] leading-relaxed text-ink sm:mt-6 sm:text-xl lg:mx-0" data-reveal><?php echo wp_kses_post( $perladetersivi_slide['testo'] ); ?></p>
								<?php endif; ?>
								<?php if ( $perladetersivi_slide['cta_label'] || $perladetersivi_slide['cta2_label'] ) : ?>
									<div class="mt-4 flex flex-wrap justify-center gap-3 sm:mt-8 lg:justify-start" data-reveal>
										<?php if ( $perladetersivi_slide['cta_label'] ) : ?>
											<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_slide['cta_link'] ) ); ?>" class="btn btn-red max-sm:py-3"><?php echo esc_html( $perladetersivi_slide['cta_label'] ); ?>
												<?php echo perladetersivi_icon( 'arrow', 'size-4', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											</a>
										<?php endif; ?>
										<?php if ( $perladetersivi_slide['cta2_label'] ) : ?>
											<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_slide['cta2_link'] ) ); ?>" class="btn btn-ghost bg-white/70 hover:bg-navy-800 hover:ring-navy-800 max-sm:hidden"><?php echo esc_html( $perladetersivi_slide['cta2_label'] ); ?></a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ( $perladetersivi_slide['punto_1'] . $perladetersivi_slide['punto_2'] . $perladetersivi_slide['punto_3'] ) : ?>
									<ul class="hero-feats mx-auto mt-4 grid max-w-[32rem] grid-cols-3 gap-2 border-t border-navy-800/15 pt-3 text-center text-[0.75rem] leading-tight font-medium text-ink max-sm:hidden sm:mt-10 sm:gap-4 sm:pt-5 sm:text-left sm:text-sm sm:leading-normal lg:mx-0" data-reveal>
										<?php foreach ( $perladetersivi_icons as $perladetersivi_n => $perladetersivi_icon ) : ?>
											<?php if ( $perladetersivi_slide[ 'punto_' . ( $perladetersivi_n + 1 ) ] ) : ?>
												<li class="flex flex-col items-center gap-1.5 sm:items-start sm:gap-2">
													<?php echo perladetersivi_icon( $perladetersivi_icon, 'size-5 text-perla-red sm:size-6', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<?php echo wp_kses_post( $perladetersivi_slide[ 'punto_' . ( $perladetersivi_n + 1 ) ] ); ?>
												</li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="pointer-events-none absolute inset-0 z-[6] overflow-hidden" aria-hidden="true">
			<span class="bubble bubble-bob absolute top-[6%] left-[3%] size-12 sm:right-[3%] sm:left-auto sm:size-24" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute top-[4%] left-[17%] size-6 sm:top-[3%] sm:right-[14%] sm:left-auto sm:size-10" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute right-[38%] bottom-[8%] hidden size-12 lg:block" aria-hidden="true"></span>
			<span class="bubble bubble-bob absolute bottom-[5%] left-[2%] hidden size-20 lg:block" aria-hidden="true"></span>
		</div>

		<?php if ( $perladetersivi_total > 1 ) : ?>
			<div class="pointer-events-none absolute inset-x-0 top-0 z-20 flex aspect-[5/4] items-end justify-end px-4 sm:aspect-[2/1] sm:px-6 lg:static lg:block lg:aspect-auto lg:p-0">
				<div class="hero-ctrl">
					<button type="button" class="hero-chevron hero-chevron-sm lg:absolute lg:top-1/2 lg:left-5 lg:-translate-y-1/2" aria-label="<?php esc_attr_e( 'Slide precedente', 'perladetersivi' ); ?>" data-hero-prev>
						<?php echo perladetersivi_icon( 'chev-left', 'size-6', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<div class="hidden items-center gap-2 lg:absolute lg:right-6 lg:bottom-7 lg:z-20 lg:flex" data-hero-dots></div>
					<button type="button" class="hero-chevron hero-chevron-sm lg:absolute lg:top-1/2 lg:right-5 lg:-translate-y-1/2" aria-label="<?php esc_attr_e( 'Slide successiva', 'perladetersivi' ); ?>" data-hero-next>
						<?php echo perladetersivi_icon( 'chev-right', 'size-6', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<a href="#categorie" class="scroll-cue sm:hidden" aria-label="<?php esc_attr_e( 'Scorri alla sezione successiva', 'perladetersivi' ); ?>">
		<?php echo perladetersivi_icon( 'caret', 'size-6', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
</section>

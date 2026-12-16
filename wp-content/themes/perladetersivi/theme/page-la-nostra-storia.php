<?php
/**
 * La nostra storia (/la-nostra-storia/): apertura, racconto, timeline, stabilimento,
 * metodo, Perla (blocco mascotte della home), chiusura. Testi e foto di partenza in perladetersivi_contenuti_storia().
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_c     = perladetersivi_contenuto( 'storia', perladetersivi_contenuti_storia() );
$perladetersivi_a     = $perladetersivi_c['apertura'];
$perladetersivi_r     = $perladetersivi_c['racconto'];
$perladetersivi_s     = $perladetersivi_c['stabilimento'];
$perladetersivi_m     = $perladetersivi_c['metodo'];
$perladetersivi_fine  = $perladetersivi_c['chiusura'];
$perladetersivi_h2    = 'h-catalogo text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800';
$perladetersivi_perle = array( 'var(--color-amm)', '#7C4FD0', 'var(--color-lav)', 'var(--color-forest)', 'var(--color-navy-700)' );
$perladetersivi_icone = array( 'morbido', 'scudo', 'fibre' );
?>

	<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="storia">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>

		<section class="relative pt-14 sm:pt-20">
			<div class="wrap relative z-10 text-center">
				<h1 class="h-catalogo mx-auto max-w-[56rem] text-[clamp(2.6rem,6vw,5rem)] leading-[0.95] font-semibold text-navy-800" data-split><?php echo wp_kses_post( $perladetersivi_a['titolo'] ); ?></h1>
				<p class="mx-auto mt-6 max-w-[40rem] text-xl font-semibold text-navy-800" data-reveal><?php perladetersivi_tbd( $perladetersivi_a['sottotitolo'], '[Sottotitolo da Ilaria]' ); ?></p>
				<?php if ( '' !== trim( $perladetersivi_a['testo'] ) ) : ?>
					<p class="mx-auto mt-4 max-w-[40rem] text-lg text-ink-soft" data-reveal><?php echo wp_kses_post( $perladetersivi_a['testo'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="relative z-10 mt-12 px-3 sm:mt-16 sm:px-5" data-reveal>
				<?php
				perladetersivi_img(
					array_merge(
						$perladetersivi_a['immagine'],
						array(
							'alt'     => $perladetersivi_a['immagine_alt'],
							'class'   => 'aspect-[16/9] w-full rounded-(--radius-blob) object-cover max-sm:aspect-[4/5]',
							'loading' => 'eager',
						)
					)
				);
				?>
			</div>
		</section>

		<section class="relative py-24 sm:py-32">
			<div class="wrap relative z-10">
				<h2 class="<?php echo esc_attr( $perladetersivi_h2 ); ?> max-w-[44rem]" data-split><?php perladetersivi_tbd( $perladetersivi_r['titolo'], '[Titolo del racconto]' ); ?></h2>
				<div class="mt-10 grid gap-10 text-lg leading-relaxed text-ink-soft md:grid-cols-2 md:gap-14" data-reveal>
					<p><?php perladetersivi_tbd( $perladetersivi_r['colonna_1'], '[Racconto, prima colonna: la famiglia, la pelle sensibile]' ); ?></p>
					<p><?php perladetersivi_tbd( $perladetersivi_r['colonna_2'], '[Racconto, seconda colonna: il sapere tramandato]' ); ?></p>
				</div>
				<div class="mt-12 grid gap-5 sm:grid-cols-2">
					<?php foreach ( array( 1, 2 ) as $perladetersivi_n ) : ?>
						<?php
						perladetersivi_img(
							array_merge(
								$perladetersivi_r[ 'immagine_' . $perladetersivi_n ],
								array(
									'alt'   => $perladetersivi_r[ 'immagine_' . $perladetersivi_n . '_alt' ],
									'class' => 'aspect-[4/3] w-full rounded-[2rem] object-cover',
									'attrs' => array( 'data-reveal' => '1' ),
								)
							)
						);
						?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="relative pb-24 sm:pb-32" aria-labelledby="storia-tappe">
			<div class="wrap relative z-10">
				<h2 id="storia-tappe" class="<?php echo esc_attr( $perladetersivi_h2 ); ?>" data-split><?php echo wp_kses_post( $perladetersivi_c['timeline']['titolo'] ); ?></h2>
				<ol class="storia-timeline mt-12">
					<?php foreach ( range( 1, 5 ) as $perladetersivi_n ) : ?>
						<?php $perladetersivi_t = $perladetersivi_c['timeline'][ $perladetersivi_n ]; ?>
						<li class="storia-tappa" data-tl-item>
							<span class="pearl storia-perla" style="--c:<?php echo esc_attr( $perladetersivi_perle[ $perladetersivi_n - 1 ] ); ?>" aria-hidden="true"></span>
							<?php if ( '' !== trim( $perladetersivi_t['anno'] ) ) : ?>
								<p class="mb-1 font-display text-2xl font-semibold text-navy-800"><?php echo wp_kses_post( $perladetersivi_t['anno'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== trim( $perladetersivi_t['titolo'] ) ) : ?>
								<h3 class="text-2xl font-bold"><?php echo wp_kses_post( $perladetersivi_t['titolo'] ); ?></h3>
							<?php endif; ?>
							<p class="mt-2 max-w-[30rem] text-ink-soft"><?php echo wp_kses_post( $perladetersivi_t['testo'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<section class="relative pb-24 sm:pb-32" aria-labelledby="storia-stabilimento">
			<div class="wrap relative z-10 grid items-center gap-12 lg:grid-cols-[1.2fr_1fr] lg:gap-20">
				<?php
				perladetersivi_img(
					array_merge(
						$perladetersivi_s['immagine'],
						array(
							'alt'   => $perladetersivi_s['immagine_alt'],
							'class' => 'aspect-[4/3] w-full rounded-(--radius-blob) object-cover',
							'attrs' => array( 'data-reveal' => '1' ),
						)
					)
				);
				?>
				<div>
					<h2 id="storia-stabilimento" class="<?php echo esc_attr( $perladetersivi_h2 ); ?>" data-split><?php echo wp_kses_post( $perladetersivi_s['titolo'] ); ?></h2>
					<p class="mt-5 text-lg text-ink-soft" data-reveal><?php perladetersivi_tbd( $perladetersivi_s['testo'], '[Testo sullo stabilimento di Giffoni Valle Piana]' ); ?></p>
					<dl class="mt-10 grid grid-cols-3 gap-4" data-reveal>
						<?php foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) : ?>
							<div class="flex flex-col rounded-2xl bg-white p-4 sm:p-5">
								<dt class="text-sm font-semibold text-ink-soft"><?php perladetersivi_tbd( $perladetersivi_s[ $perladetersivi_n ]['etichetta'], '[Etichetta]' ); ?></dt>
								<dd class="order-first font-display text-3xl font-semibold text-navy-800 sm:text-4xl"><?php perladetersivi_tbd( $perladetersivi_s[ $perladetersivi_n ]['numero'], '[NUMERO]' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</div>
			</div>
		</section>

		<section class="relative pb-24 sm:pb-32" aria-labelledby="storia-metodo">
			<div class="wrap relative z-10">
				<h2 id="storia-metodo" class="<?php echo esc_attr( $perladetersivi_h2 ); ?>" data-split><?php echo wp_kses_post( $perladetersivi_m['titolo'] ); ?></h2>
				<ul class="mt-12 grid gap-5 md:grid-cols-3">
					<?php foreach ( array( 1, 2, 3 ) as $perladetersivi_n ) : ?>
						<li class="rounded-[2rem] bg-white p-7 sm:p-8" data-reveal>
							<span class="grid size-14 place-items-center rounded-full bg-navy-800 text-white"><?php echo perladetersivi_icon( $perladetersivi_icone[ $perladetersivi_n - 1 ], 'size-7', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="mt-5 text-2xl font-bold text-navy-800"><?php echo wp_kses_post( $perladetersivi_m[ $perladetersivi_n ]['titolo'] ); ?></h3>
							<p class="mt-2 text-ink-soft"><?php perladetersivi_tbd( $perladetersivi_m[ $perladetersivi_n ]['testo'], '[Due righe da Ilaria]' ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<?php get_template_part( 'template-parts/sections/home/perla', null, $perladetersivi_c['perla'] ); ?>

		<section class="relative py-24 sm:py-32">
			<div class="wrap relative z-10 text-center">
				<?php if ( '' !== $perladetersivi_fine['titolo'] ) : ?>
					<h2 class="<?php echo esc_attr( $perladetersivi_h2 ); ?>" data-split><?php echo wp_kses_post( $perladetersivi_fine['titolo'] ); ?></h2>
				<?php endif; ?>
				<div class="mt-8 flex flex-wrap justify-center gap-3" data-reveal>
					<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_fine['cta_1_link'] ) ); ?>" class="btn btn-red"><?php echo esc_html( $perladetersivi_fine['cta_1_label'] ); ?></a>
					<a href="<?php echo esc_url( perladetersivi_url( $perladetersivi_fine['cta_2_link'] ) ); ?>" class="btn btn-navy"><?php echo esc_html( $perladetersivi_fine['cta_2_label'] ); ?></a>
				</div>
			</div>
		</section>
	</div>

<?php
get_footer();

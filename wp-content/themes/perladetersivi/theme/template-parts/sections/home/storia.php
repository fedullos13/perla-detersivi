<?php
/**
 * Home: storia (contatore, testo, linea del tempo in 5 tappe; anno o titolo vuoti non vengono stampati).
 * La colonna di sinistra resta ferma su desktop con il pin di GSAP (data-pin), non con sticky.
 *
 * @package perladetersivi
 */

$perladetersivi_tappe = array(
	array( 'absolute top-1 -left-[3.05rem] size-8 [--c:var(--color-amm)]', 'text-amm', 'pb-14' ),
	array( 'absolute top-1 -left-[3.05rem] size-8 [--c:#7C4FD0]', 'text-[#7C4FD0]', 'pb-14' ),
	array( 'absolute top-1 -left-[3.05rem] size-8 [--c:var(--color-lav)]', 'text-lav', 'pb-14' ),
	array( 'absolute top-1 -left-[3.05rem] size-8 [--c:var(--color-forest)]', 'text-forest', 'pb-14' ),
	array( 'absolute top-0 -left-[3.3rem] size-10 [--c:var(--color-navy-700)]', 'text-navy-800', '' ),
);
$perladetersivi_numero = preg_replace( '/\D/', '', $args['numero'] );
?>
<section id="storia" class="relative py-24 sm:py-32">
	<div class="wrap relative z-10 grid gap-14 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
		<div class="lg:self-start" data-pin data-pin-top="12">
			<p class="font-display text-[clamp(5rem,14vw,10rem)] leading-[0.8] font-semibold text-navy-800" aria-hidden="true"><span<?php echo $perladetersivi_numero ? ' data-count-to="' . esc_attr( $perladetersivi_numero ) . '"' : ''; ?>><?php echo esc_html( $args['numero'] ); ?></span></p>
			<h2 class="h-catalogo mt-6 text-[clamp(2.2rem,4.5vw,3.5rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $args['titolo'] ); ?></h2>
			<p class="mt-3 text-sm font-semibold text-ink-soft"><?php echo wp_kses_post( $args['sopratitolo'] ); ?></p>
			<p class="mt-6 max-w-[34rem] text-lg text-ink-soft"><?php echo wp_kses_post( $args['testo'] ); ?></p>
			<a href="<?php echo esc_url( perladetersivi_url( $args['cta_link'] ) ); ?>" class="btn btn-navy mt-8"><?php echo esc_html( $args['cta_label'] ); ?></a>
		</div>

		<ol class="relative ml-4 border-l-2 border-dashed border-navy-800/20 pl-10 sm:ml-8" data-timeline>
			<?php foreach ( $perladetersivi_tappe as $perladetersivi_n => $perladetersivi_tappa ) : ?>
				<?php $perladetersivi_t = $args[ $perladetersivi_n + 1 ]; ?>
				<li class="relative <?php echo esc_attr( $perladetersivi_tappa[2] ); ?>" data-tl-item>
					<span class="pearl <?php echo esc_attr( $perladetersivi_tappa[0] ); ?>" aria-hidden="true"></span>
					<?php if ( '' !== trim( $perladetersivi_t['anno'] ) ) : ?>
						<p class="mb-1 font-display text-2xl font-semibold <?php echo esc_attr( $perladetersivi_tappa[1] ); ?>"><?php echo wp_kses_post( $perladetersivi_t['anno'] ); ?></p>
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

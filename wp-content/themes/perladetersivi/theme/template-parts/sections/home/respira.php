<?php
/**
 * Home: Respira il pulito (promessa, due box, tre punti).
 *
 * @package perladetersivi
 */

$perladetersivi_icons = array( 'scheda', 'menu', 'dosaggio' );
?>
<section id="respira" class="relative overflow-hidden bg-catalogo py-24 text-white sm:py-36">
	<?php
	perladetersivi_img(
		array_merge(
			$args['immagine'],
			array(
				'class' => 'pointer-events-none absolute inset-x-0 bottom-0 h-[62%] w-full object-cover object-bottom opacity-30 mix-blend-screen [mask-image:linear-gradient(to_bottom,transparent,black_55%)]',
				'attrs' => array( 'aria-hidden' => 'true' ),
			)
		)
	);
	?>
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<span class="bubble bubble-bob absolute top-[10%] left-[4%] size-20 max-sm:hidden" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute top-[6%] left-[46%] size-8 max-sm:hidden" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute top-[14%] right-[6%] size-28 max-sm:hidden" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute right-[18%] bottom-[18%] size-12 max-sm:hidden" aria-hidden="true"></span>
		<span class="bubble bubble-bob absolute right-[3%] bottom-[34%] size-16 max-sm:hidden" aria-hidden="true"></span>
	</div>
	<div class="wrap relative z-10">
		<div class="grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-end">
			<h2 class="h-catalogo text-[clamp(3.4rem,10vw,8rem)] leading-[0.95] font-semibold"><span class="block" data-split><?php echo wp_kses_post( $args['titolo_1'] ); ?></span><span class="block" data-split><?php echo wp_kses_post( $args['titolo_2'] ); ?></span></h2>
			<div>
				<p class="sticker mb-5 bg-white/10 text-white ring-1 ring-white/25"><?php echo wp_kses_post( $args['sticker'] ); ?></p>
				<p class="max-w-[30rem] text-xl leading-relaxed text-white/85"><?php echo wp_kses_post( $args['testo'] ); ?></p>
			</div>
		</div>

		<div class="mt-20 grid gap-6 md:grid-cols-2">
			<?php foreach ( array( 'box_1', 'box_2' ) as $perladetersivi_box ) : ?>
				<article class="rounded-[var(--radius-blob)] bg-white/[.06] p-6 ring-1 ring-white/10 backdrop-blur-sm sm:p-8 xl:p-10">
					<h3 class="respira-h"><span class="text-[#9fb4ff]"><?php echo wp_kses_post( $args[ $perladetersivi_box ]['prefisso'] ); ?></span> <?php echo wp_kses_post( $args[ $perladetersivi_box ]['titolo'] ); ?></h3>
					<p class="mt-5 text-lg text-white/80"><?php echo wp_kses_post( $args[ $perladetersivi_box ]['testo'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mt-14 flex flex-col gap-10 border-t border-white/15 pt-10 lg:flex-row lg:items-center lg:justify-between">
			<ul class="grid gap-8 sm:grid-cols-3 lg:max-w-[52rem]">
				<?php foreach ( $perladetersivi_icons as $perladetersivi_n => $perladetersivi_icon ) : ?>
					<li class="flex gap-4"><?php echo perladetersivi_icon( $perladetersivi_icon, 'size-7 shrink-0 text-[#9fb4ff]', array( 'stroke-width' => '1.7' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div><p class="font-semibold"><?php echo wp_kses_post( $args[ $perladetersivi_n + 1 ]['titolo'] ); ?></p><p class="text-sm text-white/70"><?php echo wp_kses_post( $args[ $perladetersivi_n + 1 ]['testo'] ); ?></p></div></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?php echo esc_url( perladetersivi_url( $args['cta_link'] ) ); ?>" class="btn btn-ghost-light shrink-0"><?php echo esc_html( $args['cta_label'] ); ?></a>
		</div>
	</div>
</section>

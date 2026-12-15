<?php
/**
 * Negozio e categorie: testo SEO e domande frequenti (una domanda vuota non viene stampata).
 *
 * Argomenti: testi (array con seo e faq), nome (per il segnaposto del titolo SEO).
 *
 * @package perladetersivi
 */

$perladetersivi_seo = $args['testi']['seo'];
$perladetersivi_faq = $args['testi']['faq'];
$perladetersivi_qa  = array_filter(
	$perladetersivi_faq,
	static function ( $item ) {
		return is_array( $item ) && '' !== trim( $item['domanda'] );
	}
);
?>
<section class="relative pt-4 pb-20">
	<div class="wrap relative z-10 max-w-[60rem]">
		<h2 class="h-catalogo text-[clamp(1.8rem,3.4vw,2.6rem)] font-semibold text-navy-800"><?php perladetersivi_tbd( $perladetersivi_seo['titolo'], '[Titolo SEO: ' . $args['nome'] . ']' ); ?></h2>
		<div class="mt-5 space-y-4 leading-relaxed text-ink-soft"><?php perladetersivi_tbd( $perladetersivi_seo['testo'], '[Testo SEO della categoria, a cura di Ilaria: 2-4 paragrafi con le parole chiave, i link alle altre categorie e ai prodotti]' ); ?></div>
		<h3 class="mt-10 font-sans text-xl font-semibold text-navy-800"><?php perladetersivi_tbd( $perladetersivi_seo['sottotitolo'], '[Sottotitolo]' ); ?></h3>
		<div class="mt-4 space-y-4 leading-relaxed text-ink-soft"><?php perladetersivi_tbd( $perladetersivi_seo['paragrafo'], '[Paragrafo]' ); ?></div>
	</div>
</section>

<?php if ( $perladetersivi_qa ) : ?>
	<section class="relative pb-24 sm:pb-28">
		<div class="wrap relative z-10 max-w-[56rem]">
			<h2 class="h-catalogo text-center text-[clamp(1.9rem,3.6vw,2.8rem)] font-semibold text-navy-800"><?php echo wp_kses_post( $perladetersivi_faq['titolo'] ); ?></h2>
			<div class="mt-10 space-y-3">
				<?php foreach ( $perladetersivi_qa as $perladetersivi_item ) : ?>
					<details class="faq group">
						<summary><?php echo wp_kses_post( $perladetersivi_item['domanda'] ); ?><?php echo perladetersivi_icon( 'plus', 'size-5 shrink-0 transition-transform duration-300 group-open:rotate-45', array( 'stroke-width' => '2.2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<p class="faq-a"><?php perladetersivi_tbd( $perladetersivi_item['risposta'], '[Risposta da scrivere]' ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

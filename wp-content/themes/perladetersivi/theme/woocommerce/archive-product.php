<?php
/**
 * Negozio ("Tutti i prodotti") e categorie: intestazione, pillole delle categorie,
 * griglia, testo SEO, FAQ, iscrizione.
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_term   = is_product_category() ? get_queried_object() : null;
$perladetersivi_negozio = perladetersivi_contenuto( 'negozio', perladetersivi_contenuti_negozio(), wc_get_page_id( 'shop' ) );

if ( $perladetersivi_term ) {
	$perladetersivi_default = perladetersivi_categorie_default()[ $perladetersivi_term->slug ] ?? array();
	$perladetersivi_titolo  = $perladetersivi_term->name;
	$perladetersivi_intro   = term_description( $perladetersivi_term ) ? term_description( $perladetersivi_term ) : ( $perladetersivi_default['intro'] ?? '' );
	$perladetersivi_testi   = perladetersivi_contenuti_categoria( $perladetersivi_term );
} else {
	$perladetersivi_testi  = $perladetersivi_negozio;
	$perladetersivi_titolo = $perladetersivi_testi['hero']['titolo'];
	$perladetersivi_intro  = $perladetersivi_testi['hero']['intro'];
}

$perladetersivi_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$perladetersivi_total = (int) wp_count_posts( 'product' )->publish;
?>
<div class="relative bg-pearl pt-(--header-h)" data-barba="container" data-barba-namespace="negozio">
	<div class="scent-layer z-[5]" data-scent-layer aria-hidden="true"></div>

	<section class="relative overflow-hidden bg-catalogo pt-14 pb-24 text-center text-white sm:pt-20 sm:pb-28">
		<div class="pointer-events-none absolute inset-0" aria-hidden="true">
			<span class="bubble bubble-bob absolute top-[22%] left-[6%] size-14 max-sm:hidden"></span>
			<span class="bubble bubble-bob absolute bottom-[14%] left-[14%] size-7"></span>
			<span class="bubble bubble-bob absolute top-[30%] right-[8%] size-20 max-sm:size-12"></span>
			<span class="bubble bubble-bob absolute right-[18%] bottom-[12%] size-9 max-sm:hidden"></span>
		</div>
		<div class="wrap relative z-10">
			<nav aria-label="<?php esc_attr_e( 'Percorso', 'perladetersivi' ); ?>" class="text-sm font-medium text-white/70">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white"><?php esc_html_e( 'Home', 'perladetersivi' ); ?></a>
				<span aria-hidden="true">/</span>
				<?php if ( $perladetersivi_term ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="hover:text-white"><?php echo esc_html( $perladetersivi_negozio['hero']['titolo'] ); ?></a>
					<span aria-hidden="true">/</span>
				<?php endif; ?>
				<span aria-current="page" class="text-white"><?php echo esc_html( $perladetersivi_titolo ); ?></span>
			</nav>
			<h1 class="h-catalogo mt-5 text-[clamp(2.6rem,6vw,4.75rem)] font-semibold"><?php echo esc_html( $perladetersivi_titolo ); ?></h1>
			<?php if ( $perladetersivi_intro ) : ?>
				<div class="mx-auto mt-5 max-w-[42rem] text-lg leading-relaxed text-white/85"><?php echo wp_kses_post( wpautop( $perladetersivi_intro ) ); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="relative -mt-7 pb-20 sm:pb-24">
		<nav aria-label="<?php esc_attr_e( 'Categorie prodotti', 'perladetersivi' ); ?>" class="wrap relative z-10">
			<ul class="chip-row">
				<li><a class="chip" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo $perladetersivi_term ? '' : ' aria-current="page"'; ?>><?php echo esc_html( $perladetersivi_negozio['hero']['titolo'] ); ?> <span class="chip-n"><?php echo (int) $perladetersivi_total; ?></span></a></li>
				<?php foreach ( is_wp_error( $perladetersivi_terms ) ? array() : $perladetersivi_terms as $perladetersivi_chip ) : ?>
					<li><a class="chip" href="<?php echo esc_url( get_term_link( $perladetersivi_chip ) ); ?>"<?php echo $perladetersivi_term && (int) $perladetersivi_term->term_id === (int) $perladetersivi_chip->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $perladetersivi_chip->name ); ?> <span class="chip-n"><?php echo (int) $perladetersivi_chip->count; ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="wrap relative z-10">
			<?php woocommerce_output_all_notices(); ?>
			<?php if ( woocommerce_product_loop() ) : ?>
				<p class="mt-8 text-sm font-medium text-ink-soft">
					<?php
					$perladetersivi_n = (int) wc_get_loop_prop( 'total' );
					/* translators: %d: numero di prodotti */
					echo esc_html( sprintf( _n( '%d prodotto', '%d prodotti', $perladetersivi_n, 'perladetersivi' ), $perladetersivi_n ) );
					?>
				</p>
				<ul class="prod-grid mt-4">
					<?php
					while ( have_posts() ) {
						the_post();
						wc_get_template_part( 'content', 'product' );
					}
					?>
				</ul>
				<?php woocommerce_pagination(); ?>
			<?php else : ?>
				<p class="mt-10 text-center text-lg text-ink-soft"><?php esc_html_e( 'Non ci sono ancora prodotti.', 'perladetersivi' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/negozio/catalogo-testi',
		null,
		array(
			'testi' => $perladetersivi_testi,
			'nome'  => $perladetersivi_titolo,
		)
	);
	get_template_part( 'template-parts/components/newsletter' );
	?>
</div>
<?php
get_footer();

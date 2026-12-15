<?php
/**
 * Homepage (pagina con slug "home", impostata come homepage statica).
 *
 * @package perladetersivi
 */

get_header();

$perladetersivi_home_sections = array(
	'hero',
	'categorie',
	'perla',
	// 'kit', // kit «Addio odori», sostituito dai kit veri (kits).
	'kits',
	// 'tempo', // nel mockup ma data per rimossa nel suo README: da riattivare se il cliente la conferma.
	'respira',
	'piu-amati',
	'scuola',
	'storia',
	'abbonamento',
	'b2b',
);

if ( ! perladetersivi_abbonamento_attivo() ) {
	$perladetersivi_home_sections = array_values( array_diff( $perladetersivi_home_sections, array( 'abbonamento' ) ) );
}

$perladetersivi_home = perladetersivi_contenuto( 'home', perladetersivi_contenuti_home() );
?>

	<div class="relative" data-barba="container" data-barba-namespace="home">
		<div class="scent-layer" data-scent-layer aria-hidden="true"></div>
		<?php
		foreach ( $perladetersivi_home_sections as $perladetersivi_section ) {
			$perladetersivi_key = str_replace( '-', '_', $perladetersivi_section );
			get_template_part( 'template-parts/sections/home/' . $perladetersivi_section, null, $perladetersivi_home[ $perladetersivi_key ] );
		}
		?>
	</div>

<?php
get_footer();

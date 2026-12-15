<?php
/**
 * Preloader: logo al centro e bolle in basso. Solo al primo caricamento
 * della sessione (script inline in wp_head, utils/preloader.js).
 *
 * @package perladetersivi
 */

$perladetersivi_bolle = array(
	array( '4%', '3.25rem', '7%', '0ms' ),
	array( '13%', '1.6rem', '18%', '120ms' ),
	array( '21%', '4.5rem', '-1.5rem', '60ms' ),
	array( '33%', '2.1rem', '12%', '200ms' ),
	array( '44%', '1.2rem', '4%', '90ms' ),
	array( '52%', '3.6rem', '-1rem', '160ms' ),
	array( '63%', '1.8rem', '16%', '40ms' ),
	array( '72%', '5rem', '2%', '220ms' ),
	array( '84%', '2.4rem', '10%', '110ms' ),
	array( '92%', '3.8rem', '-0.5rem', '180ms' ),
	array( '39%', '2.8rem', '22%', '260ms' ),
	array( '78%', '1.4rem', '25%', '300ms' ),
);
?>
<div class="preloader" data-preloader aria-hidden="true">
	<div class="preloader-mark">
		<?php
		perladetersivi_img(
			array(
				'src'     => 'logo-perla-pieno.webp',
				'setting' => 'globale_logo_pieno',
				'class'   => 'preloader-logo',
				'loading' => 'eager',
				'attrs'   => array( 'fetchpriority' => 'high' ),
			)
		);
		?>
	</div>
	<div class="preloader-bubbles">
		<?php foreach ( $perladetersivi_bolle as $perladetersivi_bolla ) : ?>
			<span class="pl-b" style="<?php echo esc_attr( vsprintf( '--x:%s;--s:%s;--b:%s;--d:%s', $perladetersivi_bolla ) ); ?>"><span class="bubble bubble-bob"></span></span>
		<?php endforeach; ?>
	</div>
</div>

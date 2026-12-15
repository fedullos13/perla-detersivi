<?php
/**
 * Pagine di testo (legali): scelto per slug da perladetersivi_pagine_testo().
 *
 * @package perladetersivi
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/components/page-testo', null, perladetersivi_pagine_testo()[ perladetersivi_slug_originale() ] ?? array() );
endwhile;

get_footer();

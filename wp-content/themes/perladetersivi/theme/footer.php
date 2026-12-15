<?php
/**
 * Footer: chiusura del contenuto, footer globale, pannello carrello.
 *
 * @package perladetersivi
 */

?>

	</main><!-- #content -->

	<?php get_template_part( 'template-parts/layout/footer', 'content' ); ?>

</div><!-- #page -->

<?php get_template_part( 'template-parts/components/cart-panel' ); ?>

<?php wp_footer(); ?>

</body>
</html>

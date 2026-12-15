<?php
/**
 * Card di un articolo della Scuola del Pulito: immagine (o fondo del format con icona),
 * etichetta del format, titolo, una riga. data-format / data-argomento per i filtri.
 *
 * Argomenti: post (WP_Post), titolo (h2 | h3, default h3).
 *
 * @package perladetersivi
 */

$perladetersivi_post = $args['post'] ?? null;
if ( ! $perladetersivi_post instanceof WP_Post ) {
	return;
}

$perladetersivi_id      = $perladetersivi_post->ID;
$perladetersivi_formati = perladetersivi_scuola_termini_di( $perladetersivi_id, 'perla_format' );
$perladetersivi_formato = $perladetersivi_formati[0] ?? null;
$perladetersivi_stile   = perladetersivi_scuola_stile( $perladetersivi_formato ? $perladetersivi_formato->slug : '' );
$perladetersivi_tag     = 'h2' === ( $args['titolo'] ?? '' ) ? 'h2' : 'h3';
$perladetersivi_link    = get_permalink( $perladetersivi_post );
?>
<li class="group" data-articolo data-format="<?php echo esc_attr( implode( ' ', wp_list_pluck( $perladetersivi_formati, 'slug' ) ) ); ?>" data-argomento="<?php echo esc_attr( implode( ' ', wp_list_pluck( perladetersivi_scuola_termini_di( $perladetersivi_id, 'perla_argomento' ), 'slug' ) ) ); ?>">
	<a href="<?php echo esc_url( $perladetersivi_link ); ?>" class="flex h-full flex-col overflow-hidden rounded-[2rem] bg-white ring-1 ring-navy-800/[0.06] transition-transform duration-500 ease-(--ease-out-expo) hover:-translate-y-1.5">
		<span class="relative block aspect-[4/3] overflow-hidden text-white <?php echo esc_attr( $perladetersivi_stile[0] ); ?>">
			<?php if ( has_post_thumbnail( $perladetersivi_post ) ) : ?>
				<?php
				perladetersivi_img(
					array(
						'url'   => get_post_thumbnail_id( $perladetersivi_post ),
						'alt'   => '',
						'class' => 'size-full object-cover transition-transform duration-700 ease-(--ease-out-expo) group-hover:scale-105',
					)
				);
				?>
			<?php else : ?>
				<span class="pearl absolute -top-10 -right-10 size-48 opacity-40 [--c:#ffffff]" aria-hidden="true"></span>
			<?php endif; ?>
			<?php if ( ! has_post_thumbnail( $perladetersivi_post ) || perladetersivi_field( 'art_video', '', $perladetersivi_id ) ) : ?>
				<span class="absolute top-5 left-5 grid size-12 place-items-center rounded-full bg-navy-950/35 text-white" aria-hidden="true"><?php echo perladetersivi_icon( perladetersivi_field( 'art_video', '', $perladetersivi_id ) ? 'play' : $perladetersivi_stile[1], 'size-5', array( 'stroke-width' => '1.8' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
		</span>
		<span class="flex flex-1 flex-col p-6 sm:p-7">
			<?php if ( $perladetersivi_formato ) : ?>
				<span class="text-sm font-semibold text-navy-700"><?php echo esc_html( $perladetersivi_formato->name ); ?></span>
			<?php endif; ?>
			<?php echo '<' . esc_html( $perladetersivi_tag ) . ' class="mt-2 font-display text-2xl leading-tight font-bold text-navy-800 group-hover:text-perla-red">'; ?><?php echo esc_html( get_the_title( $perladetersivi_post ) ); ?><?php echo '</' . esc_html( $perladetersivi_tag ) . '>'; ?>
			<span class="mt-3 text-ink-soft"><?php echo esc_html( perladetersivi_scuola_riga( $perladetersivi_id ) ); ?></span>
		</span>
	</a>
</li>

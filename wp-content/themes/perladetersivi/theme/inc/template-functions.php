<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package perladetersivi
 */

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function perladetersivi_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'perladetersivi_pingback_header' );

/**
 * Changes comment form default fields.
 *
 * @param array $defaults The default comment form arguments.
 *
 * @return array Returns the modified fields.
 */
function perladetersivi_comment_form_defaults( $defaults ) {
	$comment_field = $defaults['comment_field'];

	// Adjust height of comment form.
	$defaults['comment_field'] = preg_replace( '/rows="\d+"/', 'rows="5"', $comment_field );

	return $defaults;
}
add_filter( 'comment_form_defaults', 'perladetersivi_comment_form_defaults' );

/**
 * Filters the default archive titles.
 */
function perladetersivi_get_the_archive_title() {
	if ( is_category() ) {
		$title = __( 'Category Archives: ', 'perladetersivi' ) . '<span>' . single_term_title( '', false ) . '</span>';
	} elseif ( is_tag() ) {
		$title = __( 'Tag Archives: ', 'perladetersivi' ) . '<span>' . single_term_title( '', false ) . '</span>';
	} elseif ( is_author() ) {
		$title = __( 'Author Archives: ', 'perladetersivi' ) . '<span>' . get_the_author_meta( 'display_name' ) . '</span>';
	} elseif ( is_year() ) {
		$title = __( 'Yearly Archives: ', 'perladetersivi' ) . '<span>' . get_the_date( _x( 'Y', 'yearly archives date format', 'perladetersivi' ) ) . '</span>';
	} elseif ( is_month() ) {
		$title = __( 'Monthly Archives: ', 'perladetersivi' ) . '<span>' . get_the_date( _x( 'F Y', 'monthly archives date format', 'perladetersivi' ) ) . '</span>';
	} elseif ( is_day() ) {
		$title = __( 'Daily Archives: ', 'perladetersivi' ) . '<span>' . get_the_date() . '</span>';
	} elseif ( is_post_type_archive() ) {
		$cpt   = get_post_type_object( get_queried_object()->name );
		$title = sprintf(
			/* translators: %s: Post type singular name */
			esc_html__( '%s Archives', 'perladetersivi' ),
			$cpt->labels->singular_name
		);
	} elseif ( is_tax() ) {
		$tax   = get_taxonomy( get_queried_object()->taxonomy );
		$title = sprintf(
			/* translators: %s: Taxonomy singular name */
			esc_html__( '%s Archives', 'perladetersivi' ),
			$tax->labels->singular_name
		);
	} else {
		$title = __( 'Archives:', 'perladetersivi' );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'perladetersivi_get_the_archive_title' );

/**
 * Determines whether the post thumbnail can be displayed.
 */
function perladetersivi_can_show_post_thumbnail() {
	return apply_filters( 'perladetersivi_can_show_post_thumbnail', ! post_password_required() && ! is_attachment() && has_post_thumbnail() );
}

/**
 * Returns the size for avatars used in the theme.
 */
function perladetersivi_get_avatar_size() {
	return 60;
}

/**
 * Create the continue reading link
 *
 * @param string $more_string The string shown within the more link.
 */
function perladetersivi_continue_reading_link( $more_string ) {

	if ( ! is_admin() ) {
		$continue_reading = sprintf(
			/* translators: %s: Name of current post. */
			wp_kses( __( 'Continue reading %s', 'perladetersivi' ), array( 'span' => array( 'class' => array() ) ) ),
			the_title( '<span class="sr-only">"', '"</span>', false )
		);

		$more_string = '<a href="' . esc_url( get_permalink() ) . '">' . $continue_reading . '</a>';
	}

	return $more_string;
}

// Filter the excerpt more link.
add_filter( 'excerpt_more', 'perladetersivi_continue_reading_link' );

// Filter the content more link.
add_filter( 'the_content_more_link', 'perladetersivi_continue_reading_link' );

/**
 * Outputs a comment in the HTML5 format.
 *
 * This function overrides the default WordPress comment output in HTML5
 * format, adding the required class for Tailwind Typography. Based on the
 * `html5_comment()` function from WordPress core.
 *
 * @param WP_Comment $comment Comment to display.
 * @param array      $args    An array of arguments.
 * @param int        $depth   Depth of the current comment.
 */
function perladetersivi_html5_comment( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';

	$commenter          = wp_get_current_commenter();
	$show_pending_links = ! empty( $commenter['comment_author'] );

	if ( $commenter['comment_author_email'] ) {
		$moderation_note = __( 'Your comment is awaiting moderation.', 'perladetersivi' );
	} else {
		$moderation_note = __( 'Your comment is awaiting moderation. This is a preview; your comment will be visible after it has been approved.', 'perladetersivi' );
	}
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $comment->has_children ? 'parent' : '', $comment ); ?>>
		<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
			<footer class="comment-meta">
				<div class="comment-author vcard">
					<?php
					if ( 0 !== $args['avatar_size'] ) {
						echo get_avatar( $comment, $args['avatar_size'] );
					}
					?>
					<?php
					$comment_author = get_comment_author_link( $comment );

					if ( '0' === $comment->comment_approved && ! $show_pending_links ) {
						$comment_author = get_comment_author( $comment );
					}

					printf(
						/* translators: %s: Comment author link. */
						wp_kses_post( __( '%s <span class="says">says:</span>', 'perladetersivi' ) ),
						sprintf( '<b class="fn">%s</b>', wp_kses_post( $comment_author ) )
					);
					?>
				</div><!-- .comment-author -->

				<div class="comment-metadata">
					<?php
					printf(
						'<a href="%s"><time datetime="%s">%s</time></a>',
						esc_url( get_comment_link( $comment, $args ) ),
						esc_attr( get_comment_time( 'c' ) ),
						esc_html(
							sprintf(
							/* translators: 1: Comment date, 2: Comment time. */
								__( '%1$s at %2$s', 'perladetersivi' ),
								get_comment_date( '', $comment ),
								get_comment_time()
							)
						)
					);

					edit_comment_link( __( 'Edit', 'perladetersivi' ), ' <span class="edit-link">', '</span>' );
					?>
				</div><!-- .comment-metadata -->

				<?php if ( '0' === $comment->comment_approved ) : ?>
				<em class="comment-awaiting-moderation"><?php echo esc_html( $moderation_note ); ?></em>
				<?php endif; ?>
			</footer><!-- .comment-meta -->

			<div <?php perladetersivi_content_class( 'comment-content' ); ?>>
				<?php comment_text(); ?>
			</div><!-- .comment-content -->

			<?php
			if ( '1' === $comment->comment_approved || $show_pending_links ) {
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'div-comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'before'    => '<div class="reply">',
							'after'     => '</div>',
						)
					)
				);
			}
			?>
		</article><!-- .comment-body -->
	<?php
}

/**
 * Link assoluto per gli elementi fuori dal container Barba.
 * `#ancora` → home + ancora, `/percorso/` → home_url (lingua corrente), URL completi invariati.
 *
 * @param string $href Link.
 * @return string
 */
function perladetersivi_url( $href ) {
	$href = trim( (string) $href );

	if ( '' === $href || '#' === $href ) {
		return '#';
	}
	if ( '#' === $href[0] ) {
		return home_url( '/' . $href );
	}
	if ( '/' === $href[0] && ! str_starts_with( $href, '//' ) ) {
		return home_url( $href );
	}

	return $href;
}

/**
 * URL di un file di theme/assets/media/.
 *
 * @param string $file Nome del file.
 * @return string
 */
function perladetersivi_media_url( $file ) {
	return get_template_directory_uri() . '/assets/media/' . ltrim( $file, '/' );
}

/**
 * Icona dello sprite (components/icon-sprite.php).
 *
 * @param string $name  Nome del symbol senza prefisso `i-`.
 * @param string $class Classi.
 * @param array  $attrs Attributi in più (es. stroke-width).
 * @return string
 */
function perladetersivi_icon( $name, $class = 'size-6', $attrs = array() ) {
	$filled = array( 'facebook', 'instagram', 'whatsapp', 'tiktok', 'youtube', 'play', 'pausa' );
	$base   = in_array( $name, $filled, true )
		? array( 'fill' => 'currentColor' )
		: array(
			'fill'            => 'none',
			'stroke'          => 'currentColor',
			'stroke-width'    => '2',
			'stroke-linecap'  => 'round',
			'stroke-linejoin' => 'round',
		);

	$html = '';
	foreach ( array_merge( $base, $attrs ) as $key => $value ) {
		$html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}

	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"' . $html . '><use href="#i-' . esc_attr( $name ) . '"></use></svg>';
}

/**
 * Albero di un menu WP (Aspetto > Menu) o, se la posizione è vuota, quello di partenza.
 * Voci: array( 'title', 'url', 'target', 'children' ).
 *
 * @param string $location Posizione del menu.
 * @param array  $fallback Albero di partenza.
 * @return array
 */
function perladetersivi_menu_tree( $location, $fallback ) {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations[ $location ] ) ? array() : wp_get_nav_menu_items( $locations[ $location ] );

	if ( empty( $items ) ) {
		return $fallback;
	}

	$nodes = array();
	foreach ( $items as $item ) {
		$nodes[ $item->ID ] = array(
			'title'    => $item->title,
			'url'      => perladetersivi_url( $item->url ),
			'target'   => $item->target,
			'parent'   => (int) $item->menu_item_parent,
			'children' => array(),
		);
	}

	$tree = array();
	foreach ( array_reverse( $nodes, true ) as $id => $node ) {
		if ( $node['parent'] && isset( $nodes[ $node['parent'] ] ) ) {
			array_unshift( $nodes[ $node['parent'] ]['children'], $nodes[ $id ] );
		}
	}
	foreach ( $nodes as $node ) {
		if ( ! $node['parent'] ) {
			$tree[] = $node;
		}
	}

	return $tree;
}

/**
 * Categorie prodotto per il menu: da WooCommerce se c'è, altrimenti le 7 del mockup.
 *
 * @return array
 */
function perladetersivi_categorie_menu() {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => 0,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);

		$terms = is_wp_error( $terms ) ? array() : wp_list_filter( $terms, array( 'slug' => 'kit' ), 'NOT' );
		if ( $terms ) {
			return array_map(
				static function ( $term ) {
					return array(
						'title' => $term->name,
						'url'   => get_term_link( $term ),
					);
				},
				$terms
			);
		}
	}

	$categorie = array(
		'lavatrice'         => __( 'Lavatrice', 'perladetersivi' ),
		'ammorbidenti'      => __( 'Ammorbidenti', 'perladetersivi' ),
		'lady-perla-bucato' => __( 'Lady Perla Bucato', 'perladetersivi' ),
		'candeggine'        => __( 'Candeggine', 'perladetersivi' ),
		'pavimenti'         => __( 'Pavimenti', 'perladetersivi' ),
		'spray-multiuso'    => __( 'Spray multiuso', 'perladetersivi' ),
		'cura-della-casa'   => __( 'Cura della casa', 'perladetersivi' ),
	);

	$items = array();
	foreach ( $categorie as $slug => $title ) {
		$items[] = array(
			'title' => $title,
			'url'   => perladetersivi_url( '/negozio/' . $slug . '/' ),
		);
	}

	return $items;
}

/**
 * Menu principale (posizione menu-1). "Prodotti" ha come figlie le categorie;
 * una figlia con lo stesso link del genitore è "Tutti i prodotti".
 *
 * @return array
 */
function perladetersivi_menu_principale() {
	$negozio = perladetersivi_url( '/negozio/' );

	return perladetersivi_menu_tree(
		'menu-1',
		array(
			array(
				'title'    => __( 'Prodotti', 'perladetersivi' ),
				'url'      => $negozio,
				'children' => array_merge(
					array(
						array(
							'title' => __( 'Tutti i prodotti', 'perladetersivi' ),
							'url'   => $negozio,
						),
					),
					perladetersivi_categorie_menu()
				),
			),
			array(
				'title' => __( 'Kit & Novità', 'perladetersivi' ),
				'url'   => perladetersivi_url( '/kit/' ),
			),
			array(
				'title' => __( 'Scuola del Pulito', 'perladetersivi' ),
				'url'   => perladetersivi_url( '/scuola-del-pulito/' ),
			),
			array(
				'title' => __( 'La nostra storia', 'perladetersivi' ),
				'url'   => perladetersivi_url( '/la-nostra-storia/' ),
			),
			array(
				'title' => __( 'Schede ingredienti', 'perladetersivi' ),
				'url'   => perladetersivi_url( '/schede-ingredienti/' ),
			),
		)
	);
}

/**
 * Menu del footer (posizione menu-2): voci di primo livello = titoli delle colonne.
 *
 * @return array
 */
function perladetersivi_menu_footer() {
	return perladetersivi_menu_tree(
		'menu-2',
		array(
			array(
				'title'    => __( 'Prodotti', 'perladetersivi' ),
				'url'      => '#',
				'children' => array(
					array(
						'title' => __( 'Categorie', 'perladetersivi' ),
						'url'   => perladetersivi_url( '#categorie' ),
					),
					array(
						'title' => __( 'Kit e novità', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/kit/' ),
					),
					array(
						'title' => __( 'Schede ingredienti', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/schede-ingredienti/' ),
					),
				),
			),
			array(
				'title'    => __( 'Perla', 'perladetersivi' ),
				'url'      => '#',
				'children' => array(
					array(
						'title' => __( 'La nostra storia', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/la-nostra-storia/' ),
					),
					array(
						'title' => __( 'Scuola del Pulito', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/scuola-del-pulito/' ),
					),
				),
			),
			array(
				'title'    => __( 'Aiuto', 'perladetersivi' ),
				'url'      => '#',
				'children' => array(
					array(
						'title' => __( 'Spedizioni e consegne', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/spedizioni-e-consegne/' ),
					),
					array(
						'title' => __( 'Domande frequenti', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/domande-frequenti/' ),
					),
					array(
						'title' => __( 'Contatti', 'perladetersivi' ),
						'url'   => perladetersivi_url( '/contatti/' ),
					),
				),
			),
		)
	);
}

/**
 * Attributo target/rel di una voce di menu.
 *
 * @param array $item Voce.
 * @return string
 */
function perladetersivi_menu_target( $item ) {
	return empty( $item['target'] ) ? '' : ' target="' . esc_attr( $item['target'] ) . '" rel="noopener"';
}

/**
 * Testo "Spedizione gratuita sopra [soglia]": finché la soglia è vuota resta il segnaposto.
 *
 * @param string $tbd_class Classi in più per il segnaposto.
 */
function perladetersivi_the_spedizione() {
	echo esc_html( perladetersivi_globale( 'globale_spedizione_testo' ) . ' ' . perladetersivi_globale( 'globale_spedizione_soglia' ) );
}

/**
 * C'è una soglia di spedizione gratuita (barra in cima all'header e nel carrello)?
 *
 * @return bool
 */
function perladetersivi_has_spedizione() {
	return '' !== trim( perladetersivi_globale( 'globale_spedizione_soglia' ) );
}

/**
 * Classe has-barra sul body: l'header è più alto (--header-h in base.css).
 *
 * @param string[] $classes Classi.
 * @return string[]
 */
function perladetersivi_barra_body_class( $classes ) {
	if ( perladetersivi_has_spedizione() ) {
		$classes[] = 'has-barra';
	}
	return $classes;
}
add_filter( 'body_class', 'perladetersivi_barra_body_class' );

/**
 * Numero di prodotti nel carrello (0 senza WooCommerce).
 *
 * @return int
 */
function perladetersivi_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Etichetta accessibile dell'icona carrello.
 *
 * @param int $count Prodotti.
 * @return string
 */
function perladetersivi_cart_label( $count ) {
	/* translators: %d: numero di prodotti nel carrello */
	return sprintf( _n( 'Carrello, %d prodotto', 'Carrello, %d prodotti', $count, 'perladetersivi' ), $count );
}

/**
 * Conteggio dell'icona carrello (frammento WooCommerce `span[data-cart-count]`).
 */
function perladetersivi_cart_count_badge() {
	$count = perladetersivi_cart_count();
	?>
	<span class="contents" data-cart-count>
		<span class="sr-only"><?php echo esc_html( perladetersivi_cart_label( $count ) ); ?></span>
		<span class="tabular absolute top-1 right-1 grid min-w-5 place-items-center rounded-full bg-perla-red px-1 text-[0.7rem] leading-5 font-bold text-white" aria-hidden="true" data-cart-badge><?php echo (int) $count; ?></span>
	</span>
	<?php
}

/**
 * Numero tra parentesi nel titolo del pannello carrello (frammento `span[data-cart-n]`).
 */
function perladetersivi_cart_n() {
	$count = perladetersivi_cart_count();
	echo '<span class="cart-n" data-cart-n>' . ( $count ? '(' . (int) $count . ')' : '' ) . '</span>';
}

/**
 * Categorie del mockup: etichetta a pillola e 3 pack per la card in home.
 * Valgono come fallback per le categorie WooCommerce con lo stesso slug.
 *
 * @return array slug => array( 'nome', 'etichetta', 'packs' ).
 */
function perladetersivi_categorie_default() {
	return array(
		'lavatrice'         => array(
			'nome'      => __( 'Lavatrice', 'perladetersivi' ),
			'etichetta' => __( '<b>Lavatrice</b>', 'perladetersivi' ),
			'packs'     => array( 'lavatrice-deofresh.webp', 'lavatrice-fior-di-loto.webp', 'lavatrice-tropical.webp' ),
			'intro'     => __( 'Scegli il detersivo lavatrice Perla più adatto al tuo bucato: dalle formule igienizzanti per ai trattamenti specifici dedicati ai colori e ai capi scuri, i nostri detergenti penetrano tra le fibre rimuovendo lo sporco senza aggredire i tessuti.', 'perladetersivi' ),
			'colore'    => 'var(--color-lav)',
			'tinta'     => 'var(--color-lav-tint)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sui detersivi lavatrice', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Il detersivo Perla funziona anche a freddo?', 'perladetersivi' ),
					2 => __( 'Quanto detersivo devo usare per ogni lavaggio?', 'perladetersivi' ),
					3 => __( 'Qual è la differenza tra le profumazioni?', 'perladetersivi' ),
				),
			),
		),
		'ammorbidenti'      => array(
			'nome'      => __( 'Ammorbidenti', 'perladetersivi' ),
			'etichetta' => __( '<b>Ammorbidenti</b>', 'perladetersivi' ),
			'packs'     => array( 'amm-bianco-latte.webp', 'amm-magico-fior-di-loto.webp', 'amm-bosco-incantato.webp' ),
			'intro'     => __( 'Lasciati conquistare dall’ammorbidente Perla e dalla sua formula speciale: è senza addensanti e contiene più materia prima, perché ciò che conta non è la consistenza del prodotto, ma la sua formula.', 'perladetersivi' ),
			'colore'    => 'var(--color-amm)',
			'tinta'     => 'var(--color-amm-tint)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sugli ammorbidenti', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Quanto ammorbidente devo usare?', 'perladetersivi' ),
					2 => __( 'Qual è la differenza tra le fragranze?', 'perladetersivi' ),
					3 => __( 'Le edizioni limitate restano disponibili?', 'perladetersivi' ),
				),
			),
		),
		'lady-perla-bucato' => array(
			'nome'      => __( 'Lady Perla Bucato', 'perladetersivi' ),
			'etichetta' => __( '<b>Lady Perla</b> Bucato', 'perladetersivi' ),
			'packs'     => array( 'lady-perla-blu-oceano.webp', 'lady-perla-lavatrice.webp', 'lady-perla-polvere-di-stelle.webp' ),
			'intro'     => __( 'Scopri la linea Lady Perla: ammorbidenti con tecnologia Microencaps che avvolge i capi in un profumo intenso e a lunga durata e il detersivo per cicli brevi, per un pulito impeccabile in soli 15 minuti a basse temperature.', 'perladetersivi' ),
			'colore'    => 'var(--color-navy-800)',
			'tinta'     => 'var(--color-navy-100)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti su Lady Perla', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Che differenza c’è tra Lady Perla e gli ammorbidenti Perla?', 'perladetersivi' ),
					2 => __( 'Quanto prodotto devo usare?', 'perladetersivi' ),
					3 => __( 'Qual è la differenza tra le fragranze?', 'perladetersivi' ),
				),
			),
		),
		'candeggine'        => array(
			'nome'      => __( 'Candeggine', 'perladetersivi' ),
			'etichetta' => __( '<b>Candeggine</b>', 'perladetersivi' ),
			'packs'     => array( 'super-candeggina.webp', 'candeggina-delicata.webp', 'candeggina-gel.webp' ),
			'intro'     => __( 'Le candeggine Perla ti assicurano un pulito impeccabile e un’igiene perfetta su capi e superfici: dalla classica alla delicata e le versioni profumate.', 'perladetersivi' ),
			'colore'    => '#137A62',
			'tinta'     => 'var(--color-cand-tint)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sulle candeggine', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Posso usare la candeggina sui capi colorati?', 'perladetersivi' ),
					2 => __( 'Che differenza c’è tra candeggina e additivo igienizzante?', 'perladetersivi' ),
					3 => __( 'Come si usa la candeggina in gel?', 'perladetersivi' ),
				),
			),
		),
		'pavimenti'         => array(
			'nome'      => __( 'Pavimenti', 'perladetersivi' ),
			'etichetta' => __( '<b>Pavimenti</b>', 'perladetersivi' ),
			'packs'     => array( 'pavimenti-lavanda.webp', 'pavimenti-agrumi.webp', 'pavimenti-tramonto.webp' ),
			'intro'     => __( 'Regala alla tua casa igiene profonda e un profumo che dura a lungo con i detergenti per pavimenti Perla.', 'perladetersivi' ),
			'colore'    => '#0B7A8C',
			'tinta'     => '#DDF2F5',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sui detergenti pavimenti', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Bisogna risciacquare dopo il lavaggio?', 'perladetersivi' ),
					2 => __( 'Su quali pavimenti posso usarli?', 'perladetersivi' ),
					3 => __( 'Quanto prodotto devo usare?', 'perladetersivi' ),
				),
			),
		),
		'spray-multiuso'    => array(
			'nome'      => __( 'Spray multiuso', 'perladetersivi' ),
			'etichetta' => __( 'Spray <b>multiuso</b>', 'perladetersivi' ),
			'packs'     => array( 'spray-detergente-multiuso.webp', 'spray-sgrassatore-marsiglia.webp', 'spray-vetri.webp' ),
			'intro'     => __( 'Scopri l’efficacia degli spray multiuso Perla, formulati per garantire pulizia profonda, brillantezza immediata e igiene completa su tutte le superfici della casa.', 'perladetersivi' ),
			'colore'    => 'var(--color-det)',
			'tinta'     => 'var(--color-det-tint)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sugli spray', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Su quali superfici posso usare gli spray?', 'perladetersivi' ),
					2 => __( 'Gli spray funzionano anche capovolti?', 'perladetersivi' ),
					3 => __( 'Come si usa l’anticalcare?', 'perladetersivi' ),
				),
			),
		),
		'cura-della-casa'   => array(
			'nome'      => __( 'Cura della casa', 'perladetersivi' ),
			'etichetta' => __( 'Cura della <b>casa</b>', 'perladetersivi' ),
			'packs'     => array( 'wc-gel.webp', 'piatti-limone.webp', 'anticalcare.webp' ),
			'intro'     => __( 'Dai detersivi per piatti all’anticalcare, dal WC gel igienizzante fino all’acqua demineralizzata: prodotti pensati per donare igiene profonda a ogni angolo della casa.', 'perladetersivi' ),
			'colore'    => '#8A6A00',
			'tinta'     => 'var(--color-casa-tint)',
			'faq'       => array(
				'titolo'   => __( 'Domande frequenti sulla cura della casa', 'perladetersivi' ),
				'domande'  => array(
					1 => __( 'Come si usa il disgorgante gel?', 'perladetersivi' ),
					2 => __( 'Posso usare l’acqua demineralizzata nel ferro da stiro?', 'perladetersivi' ),
					3 => __( 'Ogni quanto devo usare l’anticalcare?', 'perladetersivi' ),
				),
			),
		),
	);
}

/**
 * Card delle categorie in home: categorie WooCommerce (con i campi ACF della
 * categoria) o, senza categorie, quelle del mockup.
 *
 * @return array Voci: array( 'url', 'etichetta', 'packs' => array( array( 'src', 'field' ) ) ).
 */
function perladetersivi_categorie_home() {
	$defaults = perladetersivi_categorie_default();
	$cards    = array();

	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => 0,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);

		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			if ( 'kit' === $term->slug ) {
				continue;
			}
			$default = $defaults[ $term->slug ] ?? array(
				'etichetta' => '<b>' . esc_html( $term->name ) . '</b>',
				'packs'     => array( '', '', '' ),
			);
			$post_id = 'product_cat_' . $term->term_id;
			$packs   = array();

			foreach ( $default['packs'] as $n => $file ) {
				$value = perladetersivi_field( 'cat_pack_' . ( $n + 1 ), '', $post_id );
				$packs[] = array(
					'src' => $file,
					'url' => $value,
				);
			}

			$cards[] = array(
				'url'       => get_term_link( $term ),
				'etichetta' => perladetersivi_field( 'cat_etichetta', $default['etichetta'], $post_id ),
				'packs'     => $packs,
			);
		}
	}

	if ( ! $cards ) {
		foreach ( $defaults as $slug => $default ) {
			$cards[] = array(
				'url'       => perladetersivi_url( '/negozio/' . $slug . '/' ),
				'etichetta' => $default['etichetta'],
				'packs'     => array_map(
					static function ( $file ) {
						return array( 'src' => $file );
					},
					$default['packs']
				),
			);
		}
	}

	return $cards;
}

/**
 * Slug della pagina nella lingua principale (con WPML lo slug tradotto cambia).
 *
 * @param int|WP_Post|null $post Pagina (default: quella corrente).
 * @return string
 */
function perladetersivi_slug_originale( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$default = apply_filters( 'wpml_default_language', null );
	if ( $default ) {
		$id   = apply_filters( 'wpml_object_id', $post->ID, $post->post_type, true, $default );
		$post = get_post( $id ) ? get_post( $id ) : $post;
	}
	return $post->post_name;
}

/**
 * La pagina corrente è quella con questo slug nella lingua principale?
 *
 * @param string $slug Slug della lingua principale.
 * @return bool
 */
function perladetersivi_is_pagina( $slug ) {
	return is_page() && perladetersivi_slug_originale( get_queried_object_id() ) === $slug;
}

/**
 * Dati dell'azienda per i testi legali (dalle impostazioni globali del footer).
 *
 * @return array nome, indirizzo (una riga), piva, email, telefono, sito.
 */
function perladetersivi_azienda() {
	$indirizzo = wp_strip_all_tags( str_replace( array( '<br />', '<br>', "\n" ), ', ', perladetersivi_globale( 'globale_footer_indirizzo' ) ) );

	return array(
		'nome'      => perladetersivi_globale( 'globale_footer_azienda' ),
		'indirizzo' => trim( preg_replace( '/(,\s*)+/', ', ', $indirizzo ), ', ' ),
		'piva'      => trim( preg_replace( '/^\s*P\.?\s*IVA\s*/i', '', perladetersivi_globale( 'globale_footer_piva' ) ) ),
		'email'     => perladetersivi_globale( 'globale_footer_email' ),
		'telefono'  => trim( preg_replace( '/^\s*Tel\.?\s*/i', '', perladetersivi_globale( 'globale_footer_telefono' ) ) ),
		'sito'      => wp_parse_url( home_url(), PHP_URL_HOST ),
	);
}

/**
 * Pagine di testo (legali): slug => testo di partenza in template-parts/testi/{slug}.php,
 * data di quel testo, modulo.
 * Il template è page-testo.php (namespace Barba `testo`).
 *
 * @return array
 */
function perladetersivi_pagine_testo() {
	$pagine = array(
		'informativa-privacy'            => array(),
		'cookie-policy'                  => array(),
		'condizioni-di-vendita'          => array(),
		'recesso'                        => array( 'modulo' => 'recesso' ),
		'dichiarazione-di-accessibilita' => array(),
		'spedizioni-e-consegne'          => array( 'aggiornato' => '2026-12-16' ),
	);
	foreach ( $pagine as $slug => $pagina ) {
		$pagine[ $slug ] += array(
			'testo'      => $slug,
			'aggiornato' => '2026-12-15',
		);
	}
	return $pagine;
}

/**
 * Le pagine di testo usano page-testo.php (prima di page.php).
 *
 * @param string[] $templates Gerarchia dei template della pagina.
 * @return string[]
 */
function perladetersivi_page_testo_template( $templates ) {
	$page = get_queried_object();
	if ( $page instanceof WP_Post && isset( perladetersivi_pagine_testo()[ perladetersivi_slug_originale( $page ) ] ) ) {
		array_splice( $templates, -1, 0, array( 'page-testo.php' ) );
	}
	return $templates;
}
add_filter( 'page_template_hierarchy', 'perladetersivi_page_testo_template' );

/**
 * Abbonamento visibile (Impostazioni globali > Negozio).
 *
 * @return bool
 */
function perladetersivi_abbonamento_attivo() {
	return 'si' === perladetersivi_globale( 'globale_abbonamento_attivo' );
}

/**
 * Schede ingredienti (PDF in assets/schede/): categoria => voci array( nome, file, codice o codici dei formati ).
 *
 * @return array
 */
function perladetersivi_schede() {
	return array(
		__( 'Ammorbidenti', 'perladetersivi' )    => array(
			array( __( 'Lady Perla Ammorbidente Blu Oceano', 'perladetersivi' ), 'scheda-lady-perla-blu-oceano.pdf', '501120' ),
			array( __( 'Lady Perla Ammorbidente Fresco Polare', 'perladetersivi' ), 'scheda-lady-perla-fresco-polare.pdf', '501113' ),
			array( __( 'Lady Perla Ammorbidente Polvere di Stelle', 'perladetersivi' ), 'scheda-lady-perla-polvere-di-stelle.pdf', '501106' ),
			array( __( 'Perla Ammorbidente Bianco Latte', 'perladetersivi' ), 'scheda-ammorbidente-bianco-latte.pdf', '800049' ),
			array( __( 'Perla Ammorbidente Bosco Incantato', 'perladetersivi' ), 'scheda-ammorbidente-bosco-incantato.pdf', '800018' ),
			array( __( 'Perla Ammorbidente Magico Fior di Loto', 'perladetersivi' ), 'scheda-ammorbidente-magico-fior-di-loto.pdf', '800025' ),
		),
		__( 'Candeggine', 'perladetersivi' )      => array(
			array( __( 'Candeggina Delicata Alpina', 'perladetersivi' ), 'scheda-candeggina-delicata-alpina.pdf', '001415' ),
			array( __( 'Candeggina Delicata', 'perladetersivi' ), 'scheda-candeggina-delicata.pdf', '001446' ),
			array( __( 'Candeggina Gel', 'perladetersivi' ), 'scheda-candeggina-gel.pdf', '001989' ),
			array( __( 'Super Candeggina', 'perladetersivi' ), 'scheda-super-candeggina.pdf', array( '000173', '000159' ) ),
			array( __( 'Super Candeggina Profumata', 'perladetersivi' ), 'scheda-super-candeggina-profumata.pdf', '032006' ),
		),
		__( 'Lavatrice', 'perladetersivi' )       => array(
			array( __( 'Lavatrice More e Muschio – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-muschio-bianco-more.pdf', '007172' ),
			array( __( 'Lavatrice Multicolor – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-multicolor.pdf', '007202' ),
			array( __( 'Lavatrice Nero Vivo – 33 dosi', 'perladetersivi' ), 'scheda-lavatrice-nero-vivo.pdf', '007196' ),
			array( __( 'Lavatrice Sapone Gel', 'perladetersivi' ), 'scheda-lavatrice-sapone-gel.pdf', '008520' ),
			array( __( 'Lavatrice Classico – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-classico.pdf', '007110' ),
			array( __( 'Lavatrice Cenere – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-cenere-attiva.pdf', '007127' ),
			array( __( 'Lavatrice Deofresh – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-deofresh.pdf', '007158' ),
			array( __( 'Lavatrice Lavanda – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-lavanda.pdf', '007134' ),
			array( __( 'Lavatrice Marsiglia – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-marsiglia.pdf', '007189' ),
			array( __( 'Lavatrice Tropical – 37 dosi', 'perladetersivi' ), 'scheda-lavatrice-tropical.pdf', '007301' ),
			array( __( 'Lavatrice Fior di Loto', 'perladetersivi' ), 'scheda-lavatrice-fior-di-loto.pdf', '007400' ),
			array( __( 'Lady Perla Lavatrice Cicli Brevi', 'perladetersivi' ), 'scheda-lady-perla-lavatrice-cicli-brevi.pdf', '200160' ),
			array( __( 'Lavatrice Bianco Latte', 'perladetersivi' ), 'scheda-lavatrice-bianco-latte.pdf', '007523' ),
			array( __( 'Lavatrice Soffice Dolcezza', 'perladetersivi' ), 'scheda-lavatrice-soffice-dolcezza.pdf', '000043' ),
		),
		__( 'Pavimenti', 'perladetersivi' )       => array(
			array( __( 'Pavimenti Agrumi di Costiera', 'perladetersivi' ), 'scheda-pavimenti-agrumi-di-costiera.pdf', array( '302017', '900015' ) ),
			array( __( 'Pavimenti Lavanda di Provenza', 'perladetersivi' ), 'scheda-pavimenti-lavanda-di-provenza.pdf', array( '302031', '000456' ) ),
			// Il PDF riporta il codice 090020, il listino 302093 / 000005.
			array( __( 'Pavimenti Tramonto Rosso', 'perladetersivi' ), 'scheda-pavimenti-tramonto-rosso.pdf', array( '302093', '000005', '090020' ) ),
			// Il PDF riporta il codice 090044, il listino 302024.
			array( __( 'Form Pavimenti Igienizzante', 'perladetersivi' ), 'scheda-pavimenti-form.pdf', array( '302024', '090044' ) ),
		),
		__( 'Spray multiuso', 'perladetersivi' )  => array(
			array( __( 'Sgrassatore Marsiglia', 'perladetersivi' ), 'scheda-sgrassatore-marsiglia.pdf', '015085' ),
			array( __( 'Anticalcare Spray', 'perladetersivi' ), 'scheda-anticalcare-spray.pdf', '020997' ),
			array( __( 'Multiuso Alcolico', 'perladetersivi' ), 'scheda-multiuso-alcolico.pdf', '020621' ),
			array( __( 'Vetri e Multiuso', 'perladetersivi' ), 'scheda-vetri-multiuso.pdf', '020980' ),
		),
		__( 'Altri prodotti', 'perladetersivi' ) => array(
			array( __( 'Ammoniaca Professionale', 'perladetersivi' ), 'scheda-ammoniaca.pdf', '007073' ),
			array( __( 'Additivo Igienizzante Bucato', 'perladetersivi' ), 'scheda-additivo-igienizzante.pdf', '001606' ),
		),
	);
}

/**
 * URL di una scheda ingredienti.
 *
 * @param string $file File in assets/schede/.
 * @return string
 */
function perladetersivi_scheda_url( $file ) {
	return get_template_directory_uri() . '/assets/schede/' . rawurlencode( $file );
}

/**
 * Scheda ingredienti di un prodotto: campo prod_scheda o PDF del tema con lo stesso codice articolo.
 *
 * @param WC_Product $product Prodotto.
 * @return string URL o ''.
 */
function perladetersivi_scheda_prodotto( $product ) {
	$campo = (string) perladetersivi_field( 'prod_scheda', '', $product->get_id() );
	if ( '' !== $campo ) {
		return $campo;
	}
	$skus = array( $product->get_sku() );
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $child_id ) {
			$child  = wc_get_product( $child_id );
			$skus[] = $child ? $child->get_sku() : '';
		}
	}
	$skus = array_filter( $skus );
	if ( ! $skus ) {
		return '';
	}
	foreach ( perladetersivi_schede() as $voci ) {
		foreach ( $voci as $voce ) {
			if ( array_intersect( (array) $voce[2], $skus ) ) {
				return perladetersivi_scheda_url( $voce[1] );
			}
		}
	}
	return '';
}

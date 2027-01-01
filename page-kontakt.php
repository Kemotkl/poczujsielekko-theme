<?php
/**
 * Template for the "Kontakt" page (slug: kontakt).
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Kontakt',
	'title'   => psl_t( 'kontakt_title' ),
	'lead'    => psl_t( 'kontakt_lead' ),
	'image'   => 'hero-bowl.webp',
	'img_url' => psl_t_img( 'kontakt_img', 'hero-bowl.webp' ),
	'alt'     => html_entity_decode( psl_t_img_alt( 'kontakt_img', 'Miska warzyw z ciecierzycą' ), ENT_QUOTES ),
	'class'   => 'page-hero--contact' . ( psl_t_img_custom( 'kontakt_img' ) ? '' : ' page-hero--cutout' ),
) );
get_template_part( 'template-parts/contact-tiles' );
get_template_part( 'template-parts/contact' );
get_template_part( 'template-parts/faq' );
get_footer();

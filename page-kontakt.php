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
) );
get_template_part( 'template-parts/contact' );
get_template_part( 'template-parts/faq' );
get_footer();

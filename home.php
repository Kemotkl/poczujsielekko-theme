<?php
/**
 * Blog (posts page).
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Blog',
	'title'   => psl_t( 'blog_title' ),
	'lead'    => psl_t( 'blog_lead' ),
) );
get_template_part( 'template-parts/archive-loop' );
if ( psl_product( 'PSL-EBOOK-TALERZ' ) ) {
	get_template_part( 'template-parts/ebook-banner-section' );
}
get_template_part( 'template-parts/contact' );
get_footer();

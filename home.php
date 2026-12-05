<?php
/**
 * Blog (posts page).
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Blog',
	'title'   => 'Wiedza, która wspiera na co dzień',
	'lead'    => 'Praktyczne porady, proste przepisy i inspiracje do zdrowego życia.',
) );
get_template_part( 'template-parts/archive-loop' );
get_template_part( 'template-parts/ebook-banner-section' );
get_template_part( 'template-parts/contact' );
get_footer();

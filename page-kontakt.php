<?php
/**
 * Template for the "Kontakt" page (slug: kontakt).
 *
 * @package psl
 */
get_header();
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Kontakt',
	'title'   => 'Porozmawiajmy',
	'lead'    => 'Masz pytanie o współpracę, jadłospis albo e-booka? Napisz do mnie – odpowiadam na każdą wiadomość, zwykle w ciągu 1–2 dni roboczych.',
) );
get_template_part( 'template-parts/contact' );
get_template_part( 'template-parts/faq' );
get_footer();

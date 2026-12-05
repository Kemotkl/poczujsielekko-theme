<?php
/**
 * Template for the "Kontakt" page (slug: kontakt).
 *
 * @package psl
 */
get_header();
?>
<div class="bg-hero" style="padding-bottom:20px">
	<?php get_template_part( 'template-parts/logo' ); ?>
	<div class="container center" style="padding-top:30px">
		<h1 class="title-orange">Kontakt</h1>
		<p style="max-width:620px;margin:0 auto;color:#444">Masz pytanie o współpracę, jadłospis albo e-booka? Napisz do mnie – odpowiadam na każdą wiadomość, zwykle w ciągu 1–2 dni roboczych.</p>
	</div>
</div>
<div class="bg-green-fade" style="padding-top:80px">
	<?php get_template_part( 'template-parts/faq' ); ?>
	<?php get_template_part( 'template-parts/contact', null, array( 'variant' => 'dark' ) ); ?>
</div>
<?php
get_footer();

<?php
/**
 * O mnie – „Moja przemiana” w układzie historii podopiecznych (treść i zdjęcia w Dostosuj).
 *
 * @package psl
 */
$d     = psl_story_defaults();
$title = trim( (string) get_theme_mod( 'psl_story_title', $d['title'] ) );
$text1 = trim( (string) get_theme_mod( 'psl_story_text', $d['text'] ) );
$text2 = trim( (string) get_theme_mod( 'psl_story_text2', '' ) );
if ( '' === $text2 ) {
	// Jeden wspólny tekst: pierwsza połowa akapitów obok zdjęcia „przed”, druga obok „po”.
	$paras = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $text1 ) ) ) );
	$half  = (int) ceil( count( $paras ) / 2 );
	$text1 = implode( "\n", array_slice( $paras, 0, $half ) );
	$text2 = implode( "\n", array_slice( $paras, $half ) );
}
$before = (int) get_theme_mod( 'psl_story_before', 0 );
$after  = (int) get_theme_mod( 'psl_story_after', 0 );
$both   = $before && $after;
if ( ! $both && '' === $text1 && '' === $text2 ) {
	return;
}
?>
<section class="section section--sand my-story" id="moja-przemiana">
	<div class="container">
		<?php if ( $title ) : ?><span class="eyebrow eyebrow--rule"><?php echo esc_html( $title ); ?></span><?php endif; ?>
		<?php
		get_template_part( 'template-parts/story', null, array(
			'title'        => 'Poznaj moją historię',
			'before'       => $both ? wp_get_attachment_image( $before, 'large', false, array( 'alt' => 'Aleksandra – przed', 'loading' => 'lazy' ) ) : '<img src="' . psl_img( 'blog-salad.webp' ) . '" alt="" width="800" height="796" loading="lazy">',
			'after'        => $both ? wp_get_attachment_image( $after, 'large', false, array( 'alt' => 'Aleksandra – po', 'loading' => 'lazy' ) ) : '<img src="' . psl_img( 'ola-2.webp' ) . '" alt="Aleksandra Łapanowska" width="1080" height="987" loading="lazy">',
			'before_label' => $both ? 'Przed' : '',
			'after_label'  => $both ? 'Po' : '',
			'text1'        => $text1,
			'text2'        => $text2,
			'tone'         => 'green',
		) );
		?>
		<p class="center story-cta"><a class="btn" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>">Zacznijmy Twoją zmianę <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a></p>
	</div>
</section>

<?php
/**
 * O mnie – „Moja przemiana” (treść i zdjęcia w Wygląd → Dostosuj).
 *
 * @package psl
 */
$d      = psl_story_defaults();
$title  = trim( (string) get_theme_mod( 'psl_story_title', $d['title'] ) );
$text   = trim( (string) get_theme_mod( 'psl_story_text', $d['text'] ) );
$before = (int) get_theme_mod( 'psl_story_before', 0 );
$after  = (int) get_theme_mod( 'psl_story_after', 0 );
?>
<section class="section section--sand my-story" id="moja-przemiana">
	<div class="container split">
		<div class="split-media reveal">
			<?php if ( $before && $after ) : ?>
				<div class="ba-pair ba-pair--story">
					<?php echo wp_get_attachment_image( $before, 'large', false, array( 'alt' => 'Aleksandra – przed', 'loading' => 'lazy' ) ); ?>
					<?php echo wp_get_attachment_image( $after, 'large', false, array( 'alt' => 'Aleksandra – po', 'loading' => 'lazy' ) ); ?>
					<span class="ba-label ba-label--before">Przed</span><span class="ba-label ba-label--after">Po</span>
					<span class="ba-arrow" aria-hidden="true"><?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></span>
				</div>
			<?php else : ?>
				<img class="my-story-photo" src="<?php echo psl_img( 'hero-bowl.webp' ); ?>" alt="" width="900" height="900" loading="lazy">
			<?php endif; ?>
		</div>
		<div class="split-text reveal">
			<span class="eyebrow">Moja historia</span>
			<h2><?php echo esc_html( $title ); ?></h2>
			<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $text ) ) ) as $para ) : ?>
				<p><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
			<a class="btn" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>">Zacznijmy Twoją zmianę <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

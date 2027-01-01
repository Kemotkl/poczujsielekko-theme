<?php
/**
 * Historia: odręczny nagłówek, zdjęcie „przed” + tekst, tekst + zdjęcie „po”.
 * $args: title, before, after (gotowe <img>), after_label, text1, text2, tone (green|orange), tag.
 *
 * @package psl
 */
$tag  = isset( $args['tag'] ) ? $args['tag'] : 'h2';
$rows = array(
	array( $args['before'], isset( $args['before_label'] ) ? $args['before_label'] : 'Przed', $args['text1'] ),
	array( $args['after'], isset( $args['after_label'] ) ? $args['after_label'] : 'Po', $args['text2'] ),
);
?>
<div class="story story--<?php echo 'orange' === $args['tone'] ? 'orange' : 'green'; ?>">
	<<?php echo tag_escape( $tag ); ?> class="story-title"><?php echo esc_html( $args['title'] ); ?></<?php echo tag_escape( $tag ); ?>>
	<?php
	foreach ( $rows as $i => $r ) :
		$paras = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $r[2] ) ) );
		if ( ! $r[0] && ! $paras ) {
			continue;
		}
		?>
		<div class="story-row<?php echo $i ? ' story-row--rev' : ''; ?><?php echo $r[0] && $paras ? '' : ' story-row--single'; ?> reveal">
			<?php if ( $r[0] ) : ?>
				<figure class="story-photo"><?php echo $r[0]; // phpcs:ignore ?><?php if ( $r[1] ) : ?><figcaption class="ba-label"><?php echo esc_html( $r[1] ); ?></figcaption><?php endif; ?></figure>
			<?php endif; ?>
			<?php if ( $paras ) : ?>
				<div class="story-text"><?php foreach ( $paras as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?></div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>

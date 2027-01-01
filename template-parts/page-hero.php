<?php
/**
 * Nagłówek podstrony. $args: title, eyebrow, lead, image (plik w assets/img), alt.
 *
 * @package psl
 */
$title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$lead    = isset( $args['lead'] ) ? $args['lead'] : '';
$image   = isset( $args['image'] ) ? $args['image'] : '';
?>
<section class="page-hero<?php echo $image ? ' page-hero--img' : ''; ?><?php echo isset( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : ''; ?>">
	<?php echo psl_leaf_deco( 'leaf-deco--hero' ); // phpcs:ignore ?>
	<div class="container page-hero__inner">
		<div class="page-hero__text">
			<?php if ( $eyebrow ) : ?><span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
			<h1><?php echo wp_kses( $title, array( 'br' => array( 'class' => true ) ) ); ?></h1>
			<svg class="swash" viewBox="0 0 320 18" aria-hidden="true" focusable="false"><path d="M3 14C80 4 200 2 317 8" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/></svg>
			<?php if ( $lead ) : ?><p class="lead"><?php echo wp_kses_post( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $image ) : ?>
			<div class="page-hero__img"><img src="<?php echo ! empty( $args['img_url'] ) ? esc_url( $args['img_url'] ) : psl_img( $image ); ?>" alt="<?php echo esc_attr( isset( $args['alt'] ) ? $args['alt'] : '' ); ?>" width="900" height="900" fetchpriority="high"></div>
		<?php endif; ?>
	</div>
</section>

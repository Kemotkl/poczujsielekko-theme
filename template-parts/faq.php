<?php
/**
 * FAQ (natywne <details>, działa bez JS).
 *
 * @package psl
 */
$faq = psl_faq_items();
if ( ! $faq ) {
	return;
}
?>
<section class="section section--tight-top" id="faq">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">FAQ</span>
			<h2><?php echo psl_t( 'faq_title' ); ?></h2>
		</div>
		<div class="faq">
			<?php $i = 0; foreach ( $faq as $item ) : list( $q, $a ) = $item; ?>
				<details<?php echo 0 === $i++ ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $q ); ?><span class="faq-ico" aria-hidden="true"><?php echo psl_line_icon( 'plus', 20, 2 ); // phpcs:ignore ?></span></summary>
					<div class="faq-answer"><?php echo wp_kses_post( wpautop( $a ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
/**
 * Testimonials.
 *
 * @package psl
 */
?>
<section class="section" id="opinie" style="padding-top:40px">
	<div class="container">
		<h2 class="center title-orange" style="max-width:720px;margin-inline:auto">Jakie opinie wyrażają moi podopieczni po zakończeniu współpracy?</h2>
		<div class="testimonials" style="max-width:940px;margin-inline:auto">
			<?php foreach ( psl_testimonials() as $t ) : ?>
				<blockquote class="testimonial" style="margin:0">
					<div class="stars" aria-label="Ocena 5 na 5">★★★★★</div>
					<p><?php echo esc_html( $t[0] ); ?></p>
					<footer><span class="avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $t[1], 0, 1 ) ); ?></span><?php echo esc_html( $t[1] ); ?></footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>

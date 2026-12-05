<?php
/**
 * Metamorfozy grid (home).
 *
 * @package psl
 */
$link = psl_page_url( 'o-mnie' ) . '#podopieczni';
?>
<section class="section" id="metamorfozy" style="padding-top:20px">
	<div class="container">
		<h2 class="center">Metamorfozy</h2>
		<div class="meta-grid">
			<?php foreach ( psl_metamorphoses() as $m ) : ?>
				<div class="meta-item">
					<div class="meta-pair">
						<figure class="meta-photo meta-photo--before">
							<img src="<?php echo psl_img( $m['before'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – przed" loading="lazy" width="640" height="496">
							<figcaption><span><?php echo esc_html( $m['handle'] ); ?></span></figcaption>
						</figure>
						<figure class="meta-photo meta-photo--after">
							<img src="<?php echo psl_img( $m['after'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – po" loading="lazy" width="640" height="496">
							<figcaption><span><?php echo esc_html( $m['handle'] ); ?></span><span><?php echo esc_html( $m['tag'] ); ?></span></figcaption>
							</figure>
						<span class="kg-badge"><?php echo esc_html( $m['kg'] ); ?></span>
					</div>
					<a class="btn btn--sm" href="<?php echo esc_url( $link ); ?>">Dowiedz się więcej</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

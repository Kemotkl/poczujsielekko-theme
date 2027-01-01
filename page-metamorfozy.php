<?php
/**
 * Podstrona „Metamorfozy” (slug: metamorfozy): historie podopiecznych z panelu → Metamorfozy.
 *
 * @package psl
 */
get_header();
$all     = psl_metamorphoses();
$stories = array_filter( $all, function ( $m ) {
	return $m['story1'] || $m['story2'];
} );
$rest    = array_filter( $all, function ( $m ) {
	return ! $m['story1'] && ! $m['story2'];
} );
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Metamorfozy',
	'title'   => psl_t( 'metapage_title' ),
	'lead'    => psl_t( 'metapage_lead' ),
) );
psl_meta_front_panel();
?>
<?php if ( $stories ) : ?>
<section class="section">
	<div class="container stories">
		<?php
		$i = 0;
		foreach ( $stories as $m ) :
			?>
			<article class="story-wrap" id="<?php echo esc_attr( $m['anchor'] ); ?>">
				<?php
				get_template_part( 'template-parts/story', null, array(
					'title'       => $m['gen'] ? 'Poznaj historię ' . $m['gen'] : $m['name'] . ' – poznaj moją historię',
					'before'      => '<img src="' . esc_url( $m['before_url'] ) . '" alt="' . esc_attr( $m['name'] . ' – przed' ) . '" width="640" height="853" loading="lazy">',
					'after'       => '<img src="' . esc_url( $m['after_url'] ) . '" alt="' . esc_attr( $m['name'] . ( $m['ongoing'] ? ' – w trakcie współpracy' : ' – po' ) ) . '" width="640" height="853" loading="lazy">',
					'after_label' => $m['ongoing'] ? 'W trakcie współpracy' : 'Po',
					'text1'       => $m['story1'],
					'text2'       => $m['story2'],
					'tone'        => $i++ % 2 ? 'orange' : 'green',
				) );
				$facts = array_filter( array(
					'' !== $m['kg'] ? psl_result( $m['kg'], 'kg' ) : '',
					'' !== $m['cm'] ? psl_result( $m['cm'], 'cm' ) . ' w obwodach' : '',
					$m['time_on'] && '' !== $m['time'] ? 'Czas metamorfozy: ' . $m['time'] : '',
					$m['ongoing'] ? 'Współpraca nadal trwa' : '',
				) );
				if ( $facts ) :
					?>
					<ul class="story-facts"><?php foreach ( $facts as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
				<?php psl_meta_edit_link( $m['id'] ); ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>
<?php
if ( $rest ) {
	get_template_part( 'template-parts/metamorphoses', null, array( 'items' => $rest, 'more' => false ) );
}
?>
<section class="section center">
	<div class="container narrow">
		<h2><?php echo psl_t( 'metapage_cta' ); ?></h2>
		<a class="btn" href="<?php echo esc_url( psl_page_url( 'wspolpraca' ) ); ?>#oferta">Zobacz ofertę współpracy <?php echo psl_line_icon( 'arrow', 16, 2 ); // phpcs:ignore ?></a>
	</div>
</section>
<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

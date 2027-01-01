<?php
/**
 * Template for the "Współpraca" page (slug: wspolpraca).
 *
 * @package psl
 */
get_header();
$steps = array();
for ( $i = 1; $i <= 6; $i++ ) {
	if ( '' !== trim( psl_t_raw( 'coop_step' . $i . '_title' ) ) ) {
		$steps[] = array( psl_t_raw( 'coop_step' . $i . '_title' ), psl_t_raw( 'coop_step' . $i . '_text' ) );
	}
}
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Współpraca',
	'title'   => psl_t( 'coop_hero_title' ),
	'lead'    => psl_t( 'coop_hero_lead' ),
	'image'   => 'plate.webp',
	'img_url' => psl_t_img( 'coop_hero_img', 'plate.webp' ),
	'alt'     => html_entity_decode( psl_t_img_alt( 'coop_hero_img', 'Talerz pełen zdrowych przekąsek' ), ENT_QUOTES ),
) );
?>

<?php if ( $steps ) : ?>
<section class="section section--sand">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Krok po kroku</span>
			<h2><?php echo psl_t( 'coop_steps_title' ); ?></h2>
		</div>
		<ol class="steps">
			<?php foreach ( $steps as $i => $s ) : ?>
				<li class="step reveal">
					<span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo nl2br( esc_html( trim( $s[1] ) ), false ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<?php endif; ?>

<?php if ( psl_t_list( 'coop_yes_list' ) || psl_t_list( 'coop_no_list' ) ) : ?>
<section class="section">
	<div class="container who-grid">
		<?php if ( psl_t_list( 'coop_yes_list' ) ) : ?>
		<div class="who-card reveal">
			<h3><?php echo psl_line_icon( 'check', 22, 2.2 ); // phpcs:ignore ?><?php echo psl_t( 'coop_yes_title' ); ?></h3>
			<ul>
				<?php foreach ( psl_t_list( 'coop_yes_list' ) as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?>
			</ul>
		</div>
		<?php endif; ?>
		<?php if ( psl_t_list( 'coop_no_list' ) ) : ?>
		<div class="who-card who-card--no reveal">
			<h3><?php echo psl_line_icon( 'x', 22, 2.2 ); // phpcs:ignore ?><?php echo psl_t( 'coop_no_title' ); ?></h3>
			<ul>
				<?php foreach ( psl_t_list( 'coop_no_list' ) as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?>
			</ul>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/offer' ); ?>
<?php get_template_part( 'template-parts/metamorphoses' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/faq' ); ?>
<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

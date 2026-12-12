<?php
/**
 * Template for the "Współpraca" page (slug: wspolpraca).
 *
 * @package psl
 */
get_header();
$steps = array(
	array( 'Uzupełniasz ankietę', 'Po opłaceniu współpracy otrzymujesz dostęp do wywiadu żywieniowego online, dzięki któremu wiem dokładnie, na co chorujesz, jak wygląda Twój tryb życia oraz jakie produkty i posiłki lubisz.' ),
	array( 'Kontaktujemy się online', 'Podczas rozmowy ustalamy wspólne cele i dokładnie dowiaduję się, co lubisz, a czego absolutnie nie chcesz mieć w jadłospisie. Na koniec ustalamy 1–2 małe nawyki, które wprowadzasz od kolejnego dnia.' ),
	array( 'Otrzymujesz jadłospis', 'W ciągu 7 dni wysyłam Ci zalecenia żywieniowe oraz spersonalizowany 14-dniowy jadłospis z dokładnymi przepisami, listą zamienników oraz listą zakupów na cały tydzień.' ),
	array( 'Uzupełniasz raporty', 'Po każdym tygodniu uzupełniasz raport, w którym opisujesz, jak zmieniła się Twoja masa ciała i wymiary. Dzięki temu dokładnie wiemy, czy wszystko idzie zgodnie z planem.' ),
	array( 'Wymieniasz posiłki', 'Po zakończeniu 14-dniowego jadłospisu wysyłam Ci kolejny – biorąc pod uwagę posiłki, które chcesz zmienić lub dodać.' ),
	array( 'Stały kontakt', 'Przez cały czas mamy kontakt na dowolnym komunikatorze, dzięki czemu możesz pytać o wszystko i zawsze otrzymasz odpowiedź.' ),
);
get_template_part( 'template-parts/page-hero', null, array(
	'eyebrow' => 'Współpraca',
	'title'   => 'Świetnie trafiłaś!<br>W tym wszystkim Ci pomogę',
	'lead'    => 'Wprowadzimy dietę z deficytem kalorycznym, dzięki czemu raz na zawsze zredukujesz swoją masę ciała. W jadłospisie umieszczę szybkie i proste posiłki, które możesz przygotować nawet na kilka dni do przodu. Efektem będzie lepsze samopoczucie i poprawa wyników badań, np. stężenia insuliny.',
	'image'   => 'plate.webp',
	'alt'     => 'Talerz pełen zdrowych przekąsek',
) );
?>

<section class="section section--tight-top">
	<div class="container who-grid">
		<div class="who-card reveal">
			<h3><?php echo psl_line_icon( 'check', 22, 2.2 ); // phpcs:ignore ?>Pomagam osobom z</h3>
			<ul>
				<li>nadwagą / otyłością lub zbędnymi kilogramami</li>
				<li>insulinoopornością</li>
				<li>niedoczynnością tarczycy / Hashimoto</li>
				<li>zespołem policystycznych jajników (PCOS)</li>
			</ul>
		</div>
		<div class="who-card who-card--no reveal">
			<h3><?php echo psl_line_icon( 'x', 22, 2.2 ); // phpcs:ignore ?>Nie podejmuję współpracy z</h3>
			<ul>
				<li>osobami z ciężkimi zaburzeniami odżywiania</li>
				<li>osobami z dną moczanową</li>
				<li>pacjentami onkologicznymi</li>
			</ul>
		</div>
	</div>
</section>

<section class="section section--sand">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">Krok po kroku</span>
			<h2>Jak będzie wyglądać nasza współpraca?</h2>
		</div>
		<ol class="steps">
			<?php foreach ( $steps as $i => $s ) : ?>
				<li class="step reveal">
					<span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo esc_html( $s[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php get_template_part( 'template-parts/offer', null, array( 'tight' => false ) ); ?>
<?php get_template_part( 'template-parts/metamorphoses' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/faq' ); ?>
<?php get_template_part( 'template-parts/contact' ); ?>
<?php
get_footer();

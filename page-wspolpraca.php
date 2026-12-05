<?php
/**
 * Template for the "Współpraca" page (slug: wspolpraca).
 *
 * @package psl
 */
get_header();
$steps = array(
	array( 'Uzupełniasz ankietę', 'Po opłaceniu współpracy otrzymujesz dostęp do wywiadu żywieniowego online, dzięki któremu wiem dokładnie, na co chorujesz, jak wygląda Twój tryb życia oraz jakie produkty/posiłki lubisz.' ),
	array( 'Kontaktujemy się online', 'Podczas rozmowy ustalamy wspólne cele i dokładnie dowiaduję się, co lubisz, a czego absolutnie nie chcesz mieć w jadłospisie. Na koniec rozmowy ustalamy 1-2 małe nawyki, które wprowadzasz od kolejnego dnia, aby nie marnować ani chwili dłużej.' ),
	array( 'Otrzymujesz jadłospis', 'W ciągu 7 dni wysyłam Ci zalecenia żywieniowe oraz spersonalizowany 14-dniowy jadłospis, gdzie są wygenerowane wszystkie składniki, dokładne przepisy, lista zamienników oraz lista zakupów na cały tydzień.' ),
	array( 'Uzupełniasz raporty', 'Po każdym tygodniu uzupełniasz raport, w którym opisujesz, jak zmieniła się Twoja masa ciała i wymiary. Dzięki temu dokładnie wiemy, czy wszystko idzie zgodnie z planem.' ),
	array( 'Wymieniasz posiłki', 'Po zakończeniu 14-dniowego jadłospisu wysyłam Ci kolejny jadłospis (biorąc pod uwagę te posiłki, które chcesz zmienić/dodać).' ),
	array( 'Stały kontakt', 'Przez cały czas oczywiście mamy kontakt na dowolnym komunikatorze, dzięki czemu możesz pytać, o cokolwiek chcesz, i zawsze otrzymasz odpowiedź.' ),
);
?>
<div class="bg-hero">
	<section class="coop-hero">
		<?php get_template_part( 'template-parts/logo' ); ?>
		<div class="container coop-hero-grid">
			<div>
				<h1>Świetnie trafiłaś! O nic się nie martw, w tym wszystkim Ci pomogę!</h1>
				<p>Wprowadzimy dietę z deficytem kalorycznym, dzięki czemu raz na zawsze zredukujesz swoją masę ciała.</p>
				<p>W Twoim jadłospisie umieszczę szybkie i proste posiłki, które możesz przygotować nawet na kilka dni do przodu w zależności od Twoich preferencji.</p>
			</div>
			<div class="rounded-img">
				<img src="<?php echo psl_img( 'plate.webp' ); ?>" alt="Talerz pełen zdrowych przekąsek" width="900" height="786" fetchpriority="high">
			</div>
		</div>
		<div class="container" style="margin-top:24px">
			<p class="wide" style="color:#444">A końcowym efektem będzie poprawa Twojego samopoczucia oraz wyników badań krwi np. stężenia insuliny i powrót do fizjologicznej normy.</p>
		</div>
	</section>

	<?php get_template_part( 'template-parts/offer' ); ?>

	<section class="section" style="padding-top:30px">
		<div class="container who-grid">
			<div class="who-card">
				<h3>Pomagam osobom z</h3>
				<ul>
					<li>Nadwagą / otyłością lub zbędnymi kilogramami</li>
					<li>Insulinoopornością</li>
					<li>Niedoczynnością tarczycy / Hashimoto</li>
					<li>Zespołem policystycznych jajników (PCOS)</li>
				</ul>
			</div>
			<div class="who-card who-card--no">
				<h3>Nie podejmuję współpracy z</h3>
				<ul>
					<li>Osobami z ciężkimi zaburzeniami odżywiania</li>
					<li>Osobami z dną moczanową</li>
					<li>Pacjentami onkologicznymi</li>
				</ul>
			</div>
		</div>
	</section>
</div>

<div class="bg-green-fade steps-section" style="padding-bottom:40px">
	<div class="container">
		<div class="steps-head" style="max-width:900px;margin-inline:auto"><h2>Jak będzie wyglądać<br>nasza współpraca?</h2></div>
		<div class="steps">
			<?php foreach ( $steps as $i => $s ) : ?>
				<div class="step">
					<div class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo esc_html( $s[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<div class="bg-green">
	<?php get_template_part( 'template-parts/contact', null, array( 'variant' => 'dark' ) ); ?>
</div>
<?php
get_footer();

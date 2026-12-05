<?php
/**
 * FAQ (natywne <details>, działa bez JS).
 *
 * @package psl
 */
$faq = array(
	'Brakuje Ci czasu na przygotowanie skomplikowanych posiłków?' => 'W jadłospisie umieszczam szybkie i proste posiłki – większość przygotujesz w 15–20 minut, a wiele z nich nawet na kilka dni do przodu. Dostajesz też listę zakupów, więc nie tracisz czasu w sklepie.',
	'Masz ciągłą ochotę na słodycze?'                              => 'Ciągła ochota na słodkie to bardzo często efekt wahań poziomu glukozy i nieregularnych posiłków. Ułożymy jadłospis, który ustabilizuje cukier we krwi – a słodkie przekąski w zdrowszej wersji też się w nim znajdą.',
	'Czy masz trudności z redukcją masy ciała?'                    => 'Pracujemy na indywidualnie dobranym deficycie kalorycznym, bez głodówek i cudownych diet. Regularnie analizuję Twoje raporty i na bieżąco modyfikuję plan, żeby efekty były trwałe.',
	'A może czujesz się ciągle zmęczona i ociężała?'               => 'Zmęczenie i uczucie ciężkości często wynikają ze sposobu odżywiania, insulinooporności lub niedoborów. Przeanalizuję Twoje wyniki badań i nawyki, a zalecenia żywieniowe pomogą Ci odzyskać energię.',
);
?>
<section class="section section--tight-top" id="faq">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow eyebrow--rule">FAQ</span>
			<h2>Najczęściej zadawane pytania</h2>
		</div>
		<div class="faq">
			<?php $i = 0; foreach ( $faq as $q => $a ) : ?>
				<details<?php echo 0 === $i++ ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $q ); ?><span class="faq-ico" aria-hidden="true"><?php echo psl_line_icon( 'plus', 20, 2 ); // phpcs:ignore ?></span></summary>
					<div class="faq-answer"><p><?php echo esc_html( $a ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

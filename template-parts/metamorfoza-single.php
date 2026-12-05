<?php
/**
 * Single metamorphosis block (O mnie, Blog).
 * $args['dark'] = true → white text (orange background).
 *
 * @package psl
 */
$dark = ! empty( $args['dark'] );
$m    = psl_metamorphoses()[1];
?>
<div class="container metamorfoza">
	<div class="meta-pair">
		<figure class="meta-photo meta-photo--before">
			<img src="<?php echo psl_img( 'meta-2-before.webp' ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – przed" loading="lazy" width="640" height="496">
		</figure>
		<figure class="meta-photo meta-photo--after">
			<img src="<?php echo psl_img( 'meta-2-after.webp' ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?> – po" loading="lazy" width="640" height="496">
		</figure>
		<span class="kg-badge"><?php echo esc_html( $m['kg'] ); ?></span>
	</div>
	<div>
		<h2 class="<?php echo $dark ? 'title-white' : 'title-orange'; ?>">Metamorfoza</h2>
		<p<?php echo $dark ? ' style="color:#fff"' : ''; ?>>Każda metamorfoza, którą tu widzisz, to efekt indywidualnego podejścia, dokładnie dopasowanej diety i planu stworzonego pod konkretne potrzeby. To nie przypadek – to wiedza, doświadczenie i zaangażowanie Aleksandry, która stoi za każdą z tych przemian.</p>
		<a class="btn <?php echo $dark ? 'btn--white' : ''; ?>" href="<?php echo esc_url( psl_shop_url() ); ?>#podopieczni">Czytaj więcej</a>
	</div>
</div>

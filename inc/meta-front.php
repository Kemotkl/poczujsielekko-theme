<?php
/**
 * Metamorfozy: dodawanie i edycja bezpośrednio na stronie (/metamorfozy/),
 * widoczne tylko dla zalogowanej osoby z dostępem do panelu.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function psl_meta_front_can( $post_id = 0 ) {
	if ( ! is_user_logged_in() || ! current_user_can( 'publish_posts' ) || ! current_user_can( 'upload_files' ) ) {
		return false;
	}
	return ! $post_id || ( 'psl_meta' === get_post_type( $post_id ) && current_user_can( 'edit_post', $post_id ) );
}

function psl_meta_front_url( $what = '' ) {
	$url = psl_page_url( 'metamorfozy' );
	return $what ? add_query_arg( 'edytuj', $what, $url ) . '#edycja' : $url;
}

/**
 * „Edytuj” przy osobie – tylko dla Oli.
 */
function psl_meta_edit_link( $post_id ) {
	if ( $post_id && psl_meta_front_can( $post_id ) ) {
		echo '<p class="meta-edit"><a class="btn btn--sm btn--outline" href="' . esc_url( psl_meta_front_url( $post_id ) ) . '">Edytuj</a></p>';
	}
}

/**
 * Pasek i formularz na górze podstrony.
 */
function psl_meta_front_panel() {
	if ( ! psl_meta_front_can() ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	$what  = isset( $_GET['edytuj'] ) ? sanitize_key( wp_unslash( $_GET['edytuj'] ) ) : '';
	$msg   = isset( $_GET['psl_msg'] ) ? sanitize_key( wp_unslash( $_GET['psl_msg'] ) ) : '';
	// phpcs:enable
	$texts = array(
		'ok'    => array( 'Zapisane. Metamorfoza jest już na stronie.', true ),
		'foto'  => array( 'Zapisane, ale goście jeszcze tego nie widzą. Dodaj oba zdjęcia: „przed” i „po”.', false ),
		'plik'  => array( 'Teksty są zapisane, ale zdjęcie się nie wgrało. Wybierz plik JPG, PNG lub WebP nie większy niż ' . size_format( wp_max_upload_size() ) . '.', false ),
		'imie'  => array( 'Wpisz imię, żeby zapisać metamorfozę.', false ),
		'duzo'  => array( 'Zdjęcia były za duże i nic się nie zapisało. Wybierz mniejsze pliki (razem do ' . size_format( wp_max_upload_size() ) . ').', false ),
		'usun'  => array( 'Metamorfoza jest w koszu. Przez 30 dni możesz ją przywrócić w panelu.', true ),
	);
	$id    = (int) $what;
	$open  = 'new' === $what || ( $id && psl_meta_front_can( $id ) );
	$draft = array_filter( get_posts( array( 'post_type' => 'psl_meta', 'post_status' => array( 'publish', 'draft', 'pending' ), 'numberposts' => 50 ) ), function ( $p ) {
		return 'publish' !== $p->post_status || ! get_post_meta( $p->ID, '_psl_before', true ) || ! get_post_meta( $p->ID, '_psl_after', true );
	} );
	?>
	<section class="meta-front" id="edycja">
		<div class="container">
			<?php if ( isset( $texts[ $msg ] ) ) : ?>
				<p class="meta-front__msg<?php echo $texts[ $msg ][1] ? '' : ' meta-front__msg--warn'; ?>" role="status"><?php echo esc_html( $texts[ $msg ][0] ); ?></p>
			<?php endif; ?>
			<?php if ( ! $open ) : ?>
				<div class="meta-front__bar">
					<p><b>Tryb edycji.</b> Goście strony tego nie widzą.</p>
					<a class="btn" href="<?php echo esc_url( psl_meta_front_url( 'new' ) ); ?>">+ Dodaj metamorfozę</a>
				</div>
				<?php if ( $draft ) : ?>
					<p class="meta-front__hidden">Niewidoczne dla gości:
						<?php foreach ( $draft as $p ) : ?><a href="<?php echo esc_url( psl_meta_front_url( $p->ID ) ); ?>"><?php echo esc_html( get_the_title( $p ) ? get_the_title( $p ) : 'bez imienia' ); ?></a> <?php endforeach; ?>
					</p>
				<?php endif; ?>
			<?php else : ?>
				<form class="meta-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<h2><?php echo $id ? 'Edytuj metamorfozę' : 'Dodaj metamorfozę'; ?></h2>
					<input type="hidden" name="action" value="psl_meta_front">
					<input type="hidden" name="psl_id" value="<?php echo (int) $id; ?>">
					<?php wp_nonce_field( 'psl_meta_front_' . $id, 'psl_front_nonce' ); ?>
					<p class="psl-f"><label for="psl_name">Imię</label><input type="text" id="psl_name" name="psl_name" required placeholder="np. Weronika, 32" value="<?php echo esc_attr( $id ? get_post_field( 'post_title', $id, 'raw' ) : '' ); ?>"></p>
					<h3>Zdjęcia</h3>
					<div class="meta-form__photos">
						<?php
						foreach ( array( 'before' => 'Przed', 'after' => 'Po' ) as $k => $label ) :
							$att = $id ? (int) get_post_meta( $id, '_psl_' . $k, true ) : 0;
							$src = $att ? wp_get_attachment_image_url( $att, 'medium_large' ) : '';
							?>
							<label class="meta-form__photo">
								<span class="meta-form__ph"><?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt=""><?php else : ?><span>Wybierz zdjęcie</span><?php endif; ?></span>
								<b><?php echo esc_html( $label ); ?></b>
								<input type="file" name="psl_file_<?php echo esc_attr( $k ); ?>" accept="image/jpeg,image/png,image/webp">
							</label>
						<?php endforeach; ?>
					</div>
					<h3>Wyniki</h3>
					<div class="psl-row"><?php psl_meta_field_html( 'kg', $id ); psl_meta_field_html( 'cm', $id ); psl_meta_field_html( 'time', $id ); ?></div>
					<?php psl_meta_checks_html( $id ); ?>
					<?php psl_meta_field_html( 'effect', $id ); ?>
					<h3>Historia (nieobowiązkowa)</h3>
					<?php psl_meta_field_html( 'gen', $id ); psl_meta_field_html( 'story1', $id ); psl_meta_field_html( 'story2', $id ); ?>
					<p class="psl-f psl-f--order"><label for="psl_order">Kolejność (1 = najwyżej, trzy pierwsze widać na stronie głównej)</label><input type="number" min="0" id="psl_order" name="psl_order" value="<?php echo (int) ( $id ? get_post_field( 'menu_order', $id ) : count( psl_items( 'psl_meta' ) ) + 1 ); ?>"></p>
					<div class="meta-form__foot">
						<button class="btn" type="submit"><?php echo $id ? 'Zapisz zmiany' : 'Opublikuj na stronie'; ?></button>
						<a class="text-link" href="<?php echo esc_url( psl_meta_front_url() ); ?>">Anuluj</a>
						<?php if ( $id && current_user_can( 'delete_post', $id ) ) : ?>
							<details><summary>Usuń</summary><button class="btn btn--outline btn--sm" type="submit" name="psl_delete" value="1" formnovalidate>Tak, przenieś do kosza</button></details>
						<?php endif; ?>
					</div>
				</form>
				<script>
				document.querySelectorAll('.meta-form input[type=file]').forEach(function (i) {
					i.addEventListener('change', function () {
						if (!i.files[0]) { return; }
						var img = document.createElement('img');
						img.alt = '';
						img.src = URL.createObjectURL(i.files[0]);
						i.parentNode.querySelector('.meta-form__ph').replaceChildren(img);
					});
				});
				document.querySelector('.meta-form').addEventListener('submit', function () {
					var b = this.querySelector('.meta-form__foot > .btn');
					setTimeout(function () { b.disabled = true; b.textContent = 'Zapisuję…'; }, 0);
				});
				</script>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Zapis formularza ze strony.
 */
add_action( 'admin_post_psl_meta_front', function () {
	$id   = isset( $_POST['psl_id'] ) ? absint( $_POST['psl_id'] ) : 0;
	$back = function ( $msg, $what = '' ) {
		wp_safe_redirect( add_query_arg( 'psl_msg', $msg, $what ? add_query_arg( 'edytuj', $what, psl_meta_front_url() ) : psl_meta_front_url() ) . '#edycja' );
		exit;
	};
	check_admin_referer( 'psl_meta_front_' . $id, 'psl_front_nonce' );
	if ( ! psl_meta_front_can( $id ) ) {
		wp_die( 'Brak uprawnień.', '', array( 'response' => 403 ) );
	}
	if ( $id && ! empty( $_POST['psl_delete'] ) ) {
		if ( ! current_user_can( 'delete_post', $id ) ) {
			wp_die( 'Brak uprawnień.', '', array( 'response' => 403 ) );
		}
		wp_trash_post( $id );
		$back( 'usun' );
	}
	$name = isset( $_POST['psl_name'] ) ? sanitize_text_field( wp_unslash( $_POST['psl_name'] ) ) : '';
	if ( '' === $name ) {
		$back( 'imie', $id ? $id : 'new' );
	}
	$post = array(
		'post_type'   => 'psl_meta',
		'post_status' => 'publish',
		'post_title'  => wp_slash( $name ),
		'menu_order'  => isset( $_POST['psl_order'] ) ? absint( $_POST['psl_order'] ) : 0,
	);
	if ( $id ) {
		$post['ID'] = $id;
		wp_update_post( $post );
	} else {
		$id = wp_insert_post( $post );
		if ( ! $id ) {
			wp_die( 'Nie udało się zapisać. Spróbuj ponownie.' );
		}
	}
	psl_meta_save_fields( $id );

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$failed = false;
	foreach ( array( 'before' => 'przed', 'after' => 'po' ) as $k => $label ) {
		$key = 'psl_file_' . $k;
		if ( empty( $_FILES[ $key ]['name'] ) ) {
			continue;
		}
		$att = media_handle_upload( $key, $id, array( 'post_title' => wp_slash( $name . ' – ' . $label ) ), array(
			'test_form' => false,
			'mimes'     => array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ),
		) );
		if ( is_wp_error( $att ) ) {
			$failed = true;
		} else {
			update_post_meta( $id, '_psl_' . $k, $att );
		}
	}
	if ( $failed ) {
		$back( 'plik', $id );
	}
	if ( ! get_post_meta( $id, '_psl_before', true ) || ! get_post_meta( $id, '_psl_after', true ) ) {
		$back( 'foto', $id );
	}
	$back( 'ok' );
} );

/**
 * Za duże pliki: PHP odrzuca całe żądanie (pusty $_POST), więc wracamy z wyjaśnieniem zamiast białej strony.
 */
add_action( 'admin_init', function () {
	$len = isset( $_SERVER['CONTENT_LENGTH'] ) ? (int) $_SERVER['CONTENT_LENGTH'] : 0;
	$ref = (string) wp_get_raw_referer();
	if ( 'admin-post.php' === $GLOBALS['pagenow'] && ! $_POST && $len > 0 && 0 === strpos( $ref, psl_meta_front_url() ) && psl_meta_front_can() ) { // phpcs:ignore
		wp_safe_redirect( add_query_arg( 'psl_msg', 'duzo', remove_query_arg( 'psl_msg', $ref ) ) . '#edycja' );
		exit;
	}
} );

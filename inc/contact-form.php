<?php
/**
 * Contact form with GDPR (RODO) consent.
 * Messages are stored in the admin ("Wiadomości") and e-mailed to the site owner.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Private post type for messages.
 */
function psl_register_message_cpt() {
	register_post_type( 'psl_message', array(
		'labels'          => array(
			'name'          => 'Wiadomości',
			'singular_name' => 'Wiadomość',
			'menu_name'     => 'Wiadomości',
			'all_items'     => 'Wszystkie wiadomości',
			'edit_item'     => 'Wiadomość',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 26,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'psl_register_message_cpt' );

/**
 * Columns in admin list.
 */
add_filter( 'manage_psl_message_posts_columns', function ( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => 'Od',
		'psl_email' => 'E-mail',
		'psl_page'  => 'Strona',
		'date'      => 'Data',
	);
} );
add_action( 'manage_psl_message_posts_custom_column', function ( $col, $post_id ) {
	if ( 'psl_email' === $col ) {
		$e = get_post_meta( $post_id, '_psl_email', true );
		echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>';
	}
	if ( 'psl_page' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_psl_source', true ) );
	}
}, 10, 2 );

/**
 * Render the form.
 *
 * @param string $variant 'dark' (white text on green) or 'light'.
 */
function psl_contact_form( $variant = 'dark' ) {
	$status = isset( $_GET['kontakt'] ) ? sanitize_key( wp_unslash( $_GET['kontakt'] ) ) : '';
	$privacy = get_privacy_policy_url();
	ob_start();
	?>
	<form class="psl-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="psl_contact">
		<input type="hidden" name="psl_source" value="<?php echo esc_attr( wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) ); ?>">
		<?php wp_nonce_field( 'psl_contact', 'psl_nonce' ); ?>
		<input type="hidden" name="psl_ts" value="<?php echo esc_attr( time() ); ?>">
		<div class="hp" aria-hidden="true"><label>Strona www <input type="text" name="psl_website" tabindex="-1" autocomplete="off"></label></div>

		<label class="screen-reader-text" for="psl-name-<?php echo esc_attr( $variant ); ?>">Imię i nazwisko</label>
		<input id="psl-name-<?php echo esc_attr( $variant ); ?>" type="text" name="psl_name" placeholder="Imię i nazwisko*" required maxlength="120" autocomplete="name">

		<label class="screen-reader-text" for="psl-email-<?php echo esc_attr( $variant ); ?>">Adres e-mail</label>
		<input id="psl-email-<?php echo esc_attr( $variant ); ?>" type="email" name="psl_email" placeholder="Adres email*" required maxlength="160" autocomplete="email">

		<label class="screen-reader-text" for="psl-msg-<?php echo esc_attr( $variant ); ?>">Twoja wiadomość</label>
		<textarea id="psl-msg-<?php echo esc_attr( $variant ); ?>" name="psl_message" placeholder="Twoja wiadomość*" required maxlength="5000" rows="1"></textarea>

		<p class="req-note">Wszystkie pola oznaczone * są wymagane.</p>

		<label class="psl-consent">
			<input type="checkbox" name="psl_consent" value="1" required>
			<span>Wyrażam zgodę na przetwarzanie moich danych osobowych podanych w formularzu przez podmiot gospodarczy w celu przesyłania wiadomości i otrzymywania odpowiedzi na wiadomości.<?php if ( $privacy ) : ?> Szczegóły w <a href="<?php echo esc_url( $privacy ); ?>">polityce prywatności</a>.<?php endif; ?></span>
		</label>

		<button type="submit" class="btn btn-submit">Wyślij zapytanie</button>

		<?php if ( 'ok' === $status ) : ?>
			<div class="form-notice form-notice--ok" role="status">Dziękuję za wiadomość! Odpowiem najszybciej, jak to możliwe.</div>
		<?php elseif ( 'brak-zgody' === $status ) : ?>
			<div class="form-notice form-notice--err" role="alert">Aby wysłać wiadomość, zaznacz zgodę na przetwarzanie danych osobowych.</div>
		<?php elseif ( 'blad' === $status ) : ?>
			<div class="form-notice form-notice--err" role="alert">Uzupełnij poprawnie wszystkie wymagane pola (imię i nazwisko, adres e-mail, wiadomość).</div>
		<?php elseif ( 'spam' === $status ) : ?>
			<div class="form-notice form-notice--err" role="alert">Nie udało się wysłać wiadomości. Odśwież stronę i spróbuj ponownie.</div>
		<?php endif; ?>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Handle submission.
 */
function psl_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'kontakt', $back );
	$back = preg_replace( '/#.*$/', '', $back );
	$go   = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'kontakt', $status, $back ) . '#kontakt' );
		exit;
	};

	if ( ! isset( $_POST['psl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['psl_nonce'] ) ), 'psl_contact' ) ) {
		$go( 'spam' );
	}
	// Honeypot + minimum fill time (3 s).
	$ts = isset( $_POST['psl_ts'] ) ? (int) $_POST['psl_ts'] : 0;
	if ( ! empty( $_POST['psl_website'] ) || ( $ts && time() - $ts < 3 ) ) {
		$go( 'ok' ); // pretend success for bots.
	}

	$name    = isset( $_POST['psl_name'] ) ? sanitize_text_field( wp_unslash( $_POST['psl_name'] ) ) : '';
	$email   = isset( $_POST['psl_email'] ) ? sanitize_email( wp_unslash( $_POST['psl_email'] ) ) : '';
	$message = isset( $_POST['psl_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['psl_message'] ) ) : '';
	$source  = isset( $_POST['psl_source'] ) ? sanitize_text_field( wp_unslash( $_POST['psl_source'] ) ) : '';
	$consent = ! empty( $_POST['psl_consent'] );

	if ( ! $consent ) {
		$go( 'brak-zgody' );
	}
	if ( '' === $name || ! is_email( $email ) || '' === trim( $message ) ) {
		$go( 'blad' );
	}

	// Simple rate limit: 5 messages / 10 min per IP.
	$ip_key = 'psl_rl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$go( 'spam' );
	}
	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$post_id = wp_insert_post( array(
		'post_type'    => 'psl_message',
		'post_status'  => 'private',
		'post_title'   => $name,
		'post_content' => $message,
	) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_psl_email', $email );
		update_post_meta( $post_id, '_psl_source', $source );
		update_post_meta( $post_id, '_psl_consent', current_time( 'mysql' ) . ' – zgoda RODO zaznaczona' );
	}

	$to = psl_opt( 'email' ) ? psl_opt( 'email' ) : get_option( 'admin_email' );
	$subject = sprintf( '[Poczuj się lekko] Nowa wiadomość od %s', $name );
	$body    = "Imię i nazwisko: {$name}\nE-mail: {$email}\nStrona: {$source}\nZgoda RODO: tak\n\nWiadomość:\n{$message}\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	wp_mail( $to, $subject, $body, $headers );

	$go( 'ok' );
}
add_action( 'admin_post_psl_contact', 'psl_handle_contact' );
add_action( 'admin_post_nopriv_psl_contact', 'psl_handle_contact' );

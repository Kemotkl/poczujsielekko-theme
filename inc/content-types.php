<?php
/**
 * Editable lists for Ola: Opinie, Metamorfozy, FAQ (simple admin screens).
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types.
 */
add_action( 'init', function () {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'hierarchical'        => false,
	);
	register_post_type( 'psl_opinion', array_merge( $common, array(
		'labels'        => array(
			'name'               => 'Opinie',
			'singular_name'      => 'Opinia',
			'menu_name'          => 'Opinie',
			'add_new'            => 'Dodaj opinię',
			'add_new_item'       => 'Dodaj opinię',
			'edit_item'          => 'Edytuj opinię',
			'new_item'           => 'Nowa opinia',
			'search_items'       => 'Szukaj opinii',
			'not_found'          => 'Brak opinii',
			'not_found_in_trash' => 'Brak opinii w koszu',
			'all_items'          => 'Wszystkie opinie',
		),
		'menu_icon'     => 'dashicons-format-quote',
		'menu_position' => 26,
		'supports'      => array( 'title', 'editor', 'page-attributes' ),
	) ) );
	register_post_type( 'psl_meta', array_merge( $common, array(
		'labels'        => array(
			'name'               => 'Metamorfozy',
			'singular_name'      => 'Metamorfoza',
			'menu_name'          => 'Metamorfozy',
			'add_new'            => 'Dodaj metamorfozę',
			'add_new_item'       => 'Dodaj metamorfozę',
			'edit_item'          => 'Edytuj metamorfozę',
			'new_item'           => 'Nowa metamorfoza',
			'search_items'       => 'Szukaj metamorfoz',
			'not_found'          => 'Brak metamorfoz',
			'not_found_in_trash' => 'Brak metamorfoz w koszu',
			'all_items'          => 'Wszystkie metamorfozy',
		),
		'menu_icon'     => 'dashicons-images-alt2',
		'menu_position' => 27,
		'supports'      => array( 'title', 'page-attributes' ),
	) ) );
	register_post_type( 'psl_faq', array_merge( $common, array(
		'labels'        => array(
			'name'               => 'Pytania (FAQ)',
			'singular_name'      => 'Pytanie',
			'menu_name'          => 'Pytania (FAQ)',
			'add_new'            => 'Dodaj pytanie',
			'add_new_item'       => 'Dodaj pytanie',
			'edit_item'          => 'Edytuj pytanie',
			'new_item'           => 'Nowe pytanie',
			'search_items'       => 'Szukaj pytań',
			'not_found'          => 'Brak pytań',
			'not_found_in_trash' => 'Brak pytań w koszu',
			'all_items'          => 'Wszystkie pytania',
		),
		'menu_icon'     => 'dashicons-editor-help',
		'menu_position' => 28,
		'supports'      => array( 'title', 'editor', 'page-attributes' ),
	) ) );
} );

/**
 * Plain editor (no block editor) for these short items.
 */
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array( 'psl_opinion', 'psl_meta', 'psl_faq', 'psl_cert' ), true ) ? false : $use;
}, 10, 2 );

/**
 * Friendlier title placeholders.
 */
add_filter( 'enter_title_here', function ( $text, $post ) {
	$map = array(
		'psl_opinion' => 'Imię i opis, np. Anna, Menedżer marketingu, 35',
		'psl_meta'    => 'Imię, np. Angelika',
		'psl_cert'    => 'Nazwa certyfikatu, np. Dietetyka kliniczna – kurs',
		'psl_faq'     => 'Pytanie, np. Masz ciągłą ochotę na słodycze?',
	);
	return isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : $text;
}, 10, 2 );

/**
 * Hint above the editor.
 */
add_action( 'edit_form_after_title', function ( $post ) {
	$hints = array(
		'psl_opinion' => 'Wpisz poniżej treść opinii (bez cudzysłowów). Kolejność ustawisz w polu „Kolejność” po prawej (mniejsza liczba = wyżej).',
		'psl_faq'     => 'Wpisz poniżej odpowiedź na pytanie. Pierwsze pytanie na liście jest od razu rozwinięte.',
		'psl_meta'    => 'Wpisz powyżej imię, uzupełnij pola poniżej i kliknij „Opublikuj” po prawej. Kolejność ustawisz w polu „Kolejność” (mniejsza liczba = wyżej).',
	);
	if ( isset( $hints[ $post->post_type ] ) ) {
		echo '<p class="psl-hint">' . esc_html( $hints[ $post->post_type ] ) . '</p>';
	}
} );

/**
 * Metamorphosis fields.
 */
function psl_meta_fields() {
	return array(
		'kg'   => array( 'Wynik w kg (zielone kółko)', 'np. -15 kg' ),
		'cm'   => array( 'Wynik w cm (pomarańczowe kółko)', 'np. -75 cm – puste = strzałka' ),
		'time' => array( 'Czas metamorfozy', 'np. 8 mies.' ),
		'gen'  => array( 'Imię w nagłówku historii (kogo?)', 'np. Weroniki → „Poznaj historię Weroniki”' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'psl_meta_box', 'Metamorfoza krok po kroku', 'psl_meta_box_html', 'psl_meta', 'normal', 'high' );
} );

/**
 * Dłuższe teksty: krótki opis na karcie i historia na podstronie Metamorfozy.
 */
function psl_meta_textareas() {
	return array(
		'effect' => array( 'Krótki opis na karcie', 'np. Po ciąży znów jest wysportowana i lżejsza o 15 kg.', 3 ),
		'story1' => array( 'Historia – obok zdjęcia „przed”', 'Skąd startowała ta osoba? Z czym przyszła? Nowa linia = nowy akapit.', 7 ),
		'story2' => array( 'Historia – obok zdjęcia „po”', 'Jak przebiegała współpraca i co udało się osiągnąć?', 7 ),
	);
}

/**
 * Jedno pole metamorfozy (panel i formularz na stronie).
 */
function psl_meta_field_html( $k, $post_id ) {
	$inputs = psl_meta_fields();
	$areas  = psl_meta_textareas();
	$v      = $post_id ? get_post_meta( $post_id, '_psl_' . $k, true ) : '';
	$f      = isset( $inputs[ $k ] ) ? $inputs[ $k ] : $areas[ $k ];
	$attr   = 'id="psl_' . esc_attr( $k ) . '" name="psl_' . esc_attr( $k ) . '" placeholder="' . esc_attr( $f[1] ) . '"';
	echo '<p class="psl-f psl-f--' . esc_attr( $k ) . '"><label for="psl_' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label>';
	if ( isset( $inputs[ $k ] ) ) {
		echo '<input type="text" ' . $attr . ' value="' . esc_attr( $v ) . '">'; // phpcs:ignore
	} else {
		echo '<textarea rows="' . (int) $f[2] . '" ' . $attr . '>' . esc_textarea( $v ) . '</textarea>'; // phpcs:ignore
	}
	echo '</p>';
}

function psl_meta_checks_html( $post_id ) {
	foreach ( array(
		'time_on' => array( 'Pokaż czas metamorfozy na stronie', ! $post_id || '0' !== get_post_meta( $post_id, '_psl_time_on', true ) ),
		'ongoing' => array( 'Współpraca nadal trwa (zamiast „Po” pokaże się „W trakcie współpracy”)', $post_id && '1' === get_post_meta( $post_id, '_psl_ongoing', true ) ),
	) as $k => $f ) {
		echo '<p class="psl-f"><label class="psl-check"><input type="checkbox" name="psl_' . esc_attr( $k ) . '" value="1"' . checked( true, $f[1], false ) . '> ' . esc_html( $f[0] ) . '</label></p>';
	}
}

/**
 * Zapis tekstów i pól wyboru z $_POST (uprawnienia i nonce sprawdza wywołujący).
 */
function psl_meta_save_fields( $post_id ) {
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( array_keys( psl_meta_fields() ) as $k ) {
		if ( isset( $_POST[ 'psl_' . $k ] ) ) {
			update_post_meta( $post_id, '_psl_' . $k, sanitize_text_field( wp_unslash( $_POST[ 'psl_' . $k ] ) ) );
		}
	}
	foreach ( array_keys( psl_meta_textareas() ) as $k ) {
		if ( isset( $_POST[ 'psl_' . $k ] ) ) {
			update_post_meta( $post_id, '_psl_' . $k, sanitize_textarea_field( wp_unslash( $_POST[ 'psl_' . $k ] ) ) );
		}
	}
	foreach ( array( 'time_on', 'ongoing' ) as $k ) {
		update_post_meta( $post_id, '_psl_' . $k, empty( $_POST[ 'psl_' . $k ] ) ? '0' : '1' );
	}
	// phpcs:enable
}

function psl_meta_box_html( $post ) {
	wp_nonce_field( 'psl_meta_save', 'psl_meta_nonce' );
	$field = function ( $k ) use ( $post ) {
		psl_meta_field_html( $k, $post->ID );
	};
	?>
	<style>
		.psl-meta-images,.psl-row{display:flex;flex-wrap:wrap;gap:20px}
		.psl-step{font-size:15px;margin:26px 0 10px;padding-top:18px;border-top:1px solid #dcdcde}
		.psl-step:first-of-type{border:0;margin-top:6px;padding-top:0}
		.psl-img-field{width:210px}
		.psl-img-preview{width:210px;height:280px;margin:8px 0;border:2px dashed #c3c4c7;border-radius:10px;overflow:hidden;display:grid;place-items:center;background:#f6f7f7;color:#646970}
		.psl-img-preview img{width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block}
		.psl-f{margin:0 0 14px;flex:1 1 200px}
		.psl-f label{display:block;font-weight:600;margin-bottom:5px}
		.psl-f label.psl-check{font-weight:400;margin:0}
		.psl-f input[type=text],.psl-f textarea{width:100%}
	</style>
	<h3 class="psl-step">1. Zdjęcia „przed” i „po”</h3>
	<div class="psl-meta-images">
		<?php
		foreach ( array( 'before' => 'Zdjęcie „przed”', 'after' => 'Zdjęcie „po”' ) as $k => $label ) {
			$id  = (int) get_post_meta( $post->ID, '_psl_' . $k, true );
			$src = $id ? wp_get_attachment_image_url( $id, 'medium_large' ) : '';
			echo '<div class="psl-img-field">';
			echo '<strong>' . esc_html( $label ) . '</strong>';
			echo '<div class="psl-img-preview">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '<span>Brak zdjęcia</span>' ) . '</div>';
			echo '<input type="hidden" name="psl_' . esc_attr( $k ) . '" value="' . (int) $id . '">';
			echo '<button type="button" class="button psl-img-pick">Dodaj lub zmień zdjęcie</button> ';
			echo '<button type="button" class="button-link psl-img-remove"' . ( $id ? '' : ' hidden' ) . '>Usuń</button>';
			echo '</div>';
		}
		?>
	</div>
	<p class="description">Najlepiej pionowe. Kadr w ramce jest taki sam jak na stronie. Metamorfoza pokaże się, gdy są oba zdjęcia.</p>

	<h3 class="psl-step">2. Karta: wyniki i krótki opis</h3>
	<div class="psl-row"><?php $field( 'kg' ); $field( 'cm' ); $field( 'time' ); ?></div>
	<?php
	psl_meta_checks_html( $post->ID );
	$field( 'effect' );
	?>

	<h3 class="psl-step">3. Historia na podstronie „Metamorfozy” (nieobowiązkowa)</h3>
	<?php
	$field( 'gen' );
	$field( 'story1' );
	$field( 'story2' );
	?>
	<p class="description">Link „Poznaj moją historię” pojawi się na karcie, gdy wpiszesz historię. Puste pola po prostu się nie pokazują.</p>
	<?php
}

add_action( 'save_post_psl_meta', function ( $post_id ) {
	if ( ! isset( $_POST['psl_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['psl_meta_nonce'] ), 'psl_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'before', 'after' ) as $k ) {
		if ( isset( $_POST[ 'psl_' . $k ] ) ) {
			update_post_meta( $post_id, '_psl_' . $k, absint( $_POST[ 'psl_' . $k ] ) );
		}
	}
	psl_meta_save_fields( $post_id );
} );

/**
 * Media picker script for metamorphosis images.
 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'psl_meta' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script( 'jquery-core', "jQuery(function($){\$(document).on('click','.psl-img-pick',function(e){e.preventDefault();var box=\$(this).closest('.psl-img-field');var f=wp.media({title:'Wybierz zdjęcie',button:{text:'Użyj tego zdjęcia'},library:{type:'image'},multiple:false});f.on('select',function(){var a=f.state().get('selection').first().toJSON();var u=(a.sizes&&a.sizes.medium_large?a.sizes.medium_large.url:a.url);box.find('input').val(a.id);box.find('.psl-img-preview').html('<img src=\"'+u+'\" alt=\"\">');box.find('.psl-img-remove').prop('hidden',false);});f.open();});\$(document).on('click','.psl-img-remove',function(e){e.preventDefault();var box=\$(this).closest('.psl-img-field');box.find('input').val('0');box.find('.psl-img-preview').html('<span>Brak zdjęcia</span>');\$(this).prop('hidden',true);});});" );
} );

/**
 * List columns: thumbnail for metamorphoses, excerpt for opinions/FAQ.
 */
add_filter( 'manage_psl_meta_posts_columns', function ( $cols ) {
	return array( 'cb' => $cols['cb'], 'psl_img' => 'Zdjęcia', 'title' => 'Imię', 'psl_effect' => 'Efekt', 'menu_order' => 'Kolejność' );
} );
add_action( 'manage_psl_meta_posts_custom_column', function ( $col, $id ) {
	if ( 'psl_img' === $col ) {
		foreach ( array( 'before', 'after' ) as $k ) {
			$a = (int) get_post_meta( $id, '_psl_' . $k, true );
			if ( $a ) {
				echo wp_get_attachment_image( $a, array( 48, 48 ), false, array( 'style' => 'width:48px;height:48px;object-fit:cover;border-radius:6px;margin-right:4px' ) );
			}
		}
	} elseif ( 'psl_effect' === $col ) {
		echo esc_html( trim( get_post_meta( $id, '_psl_effect', true ) . ' · ' . get_post_meta( $id, '_psl_kg', true ), ' ·' ) );
	} elseif ( 'menu_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
	}
}, 10, 2 );
foreach ( array( 'psl_opinion', 'psl_faq' ) as $psl_type ) {
	add_filter( 'manage_' . $psl_type . '_posts_columns', function ( $cols ) use ( $psl_type ) {
		return array( 'cb' => $cols['cb'], 'title' => 'psl_faq' === $psl_type ? 'Pytanie' : 'Autor', 'psl_text' => 'psl_faq' === $psl_type ? 'Odpowiedź' : 'Treść', 'menu_order' => 'Kolejność' );
	} );
	add_action( 'manage_' . $psl_type . '_posts_custom_column', function ( $col, $id ) {
		if ( 'psl_text' === $col ) {
			echo esc_html( wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $id ) ), 22 ) );
		} elseif ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	}, 10, 2 );
}

/**
 * Admin lists sorted by order.
 */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'psl_opinion', 'psl_meta', 'psl_faq', 'psl_cert' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
	}
} );

/**
 * Fetch items of a type (published, ordered).
 */
function psl_items( $type ) {
	return get_posts( array(
		'post_type'        => $type,
		'post_status'      => 'publish',
		'numberposts'      => 50,
		'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'suppress_filters' => false,
	) );
}

/**
 * One-time: move current hard-coded opinions, metamorphoses and FAQ into the editable lists.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'psl_lists_seeded_v1' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'psl_lists_seeded_v1', 1 );
	if ( ! psl_items( 'psl_opinion' ) ) {
		foreach ( psl_default_testimonials() as $i => $t ) {
			wp_insert_post( array( 'post_type' => 'psl_opinion', 'post_status' => 'publish', 'post_title' => $t[1], 'post_content' => $t[0], 'menu_order' => $i + 1 ) );
		}
	}
	if ( ! psl_items( 'psl_faq' ) ) {
		$i = 0;
		foreach ( psl_default_faq() as $q => $a ) {
			wp_insert_post( array( 'post_type' => 'psl_faq', 'post_status' => 'publish', 'post_title' => $q, 'post_content' => $a, 'menu_order' => ++$i ) );
		}
	}
	if ( ! psl_items( 'psl_meta' ) && function_exists( 'psl_import_image' ) ) {
		foreach ( psl_default_metamorphoses() as $i => $m ) {
			$id = wp_insert_post( array( 'post_type' => 'psl_meta', 'post_status' => 'publish', 'post_title' => $m['name'], 'menu_order' => $i + 1 ) );
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_psl_before', psl_import_image( $m['before'], $m['name'] . ' – przed' ) );
				update_post_meta( $id, '_psl_after', psl_import_image( $m['after'], $m['name'] . ' – po' ) );
				update_post_meta( $id, '_psl_effect', $m['effect'] );
				update_post_meta( $id, '_psl_time', $m['time'] );
				update_post_meta( $id, '_psl_kg', str_replace( 'kg', ' kg', $m['kg'] ) );
			}
		}
	}
} );

/**
 * Warn when a metamorphosis lacks one of the photos (it is then hidden on the site).
 */
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'psl_meta' !== $post->post_type || 'auto-draft' === $post->post_status ) {
		return;
	}
	if ( ! get_post_meta( $post->ID, '_psl_before', true ) || ! get_post_meta( $post->ID, '_psl_after', true ) ) {
		echo '<div class="notice notice-warning inline" style="margin:12px 0"><p><b>Ta metamorfoza nie wyświetla się na stronie</b> – dodaj oba zdjęcia: „przed” i „po” (poniżej), a potem kliknij „Zaktualizuj”.</p></div>';
	}
} );
add_filter( 'display_post_states', function ( $states, $post ) {
	if ( 'psl_meta' === $post->post_type && ( ! get_post_meta( $post->ID, '_psl_before', true ) || ! get_post_meta( $post->ID, '_psl_after', true ) ) ) {
		$states['psl_noimg'] = 'brak zdjęć – niewidoczna';
	}
	return $states;
}, 10, 2 );

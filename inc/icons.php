<?php
/**
 * Inline SVG icons.
 *
 * @package psl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function psl_icon( $name ) {
	$icons = array(
		'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8.5V6.6c0-.9.6-1.1 1-1.1h2.6V1.6L14 1.6c-4 0-4.9 3-4.9 4.9v2H6.8v4h2.3V22.4h4.9V12.5h3.3l.4-4z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 0C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.2 4.4 2.6 6.8 7 7 1.2.1 1.6.1 4.9.1s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.2-4.4-2.6-6.8-7-7C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 100 12.4 6.2 6.2 0 000-12.4zM12 16a4 4 0 110-8 4 4 0 010 8zm6.4-11.8a1.4 1.4 0 100 2.9 1.4 1.4 0 000-2.9z"/></svg>',
		'tiktok'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.6 6.7a4.8 4.8 0 01-3.8-4.2V2h-3.4v13.6a2.9 2.9 0 11-2-2.7V9.4a6.3 6.3 0 105.4 6.2V8.7a8.2 8.2 0 004.8 1.5V6.8z"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6z"/></svg>',
		'mail'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4.2l-8 5-8-5V6l8 5 8-5z"/></svg>',
		'phone'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 006.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 013 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>',
		'pin'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 00-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/></svg>',
		'card'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 14H4v-6h16zm0-10H4V6h16z"/></svg>',
		'bag'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 7h-2a4 4 0 00-8 0H6a2 2 0 00-2 2l-1 11a2 2 0 002 2h14a2 2 0 002-2L20 9a2 2 0 00-2-2zm-6-3a2 2 0 012 2h-4a2 2 0 012-2z"/></svg>',
		'menu'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/></svg>',
		'close'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.4L17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/></svg>',
		'edit'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>',
		'calendar'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
		'arrow'     => '<svg viewBox="0 0 24 24" aria-hidden="true" width="14" height="14" style="display:inline;vertical-align:-2px" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Illustration: ready diets (clipboard with apple & scale).
 */
function psl_illustration_diets() {
	return '<svg viewBox="0 0 150 130" aria-hidden="true"><ellipse cx="75" cy="122" rx="60" ry="6" fill="#000" opacity=".06"/><path d="M18 96c-10-14 2-30 18-26-4 10 0 20 8 26z" fill="#7aa35a"/><path d="M128 96c10-14-2-30-18-26 4 10 0 20-8 26z" fill="#5f8c45"/><rect x="40" y="14" width="76" height="98" rx="6" fill="#b85a3a"/><rect x="46" y="22" width="64" height="84" rx="3" fill="#fff"/><rect x="62" y="8" width="32" height="14" rx="4" fill="#f2c14e"/><g stroke="#8fd3f0" stroke-width="3" stroke-linecap="round"><path d="M70 38h32M70 50h32M70 62h32M70 74h32M70 86h32"/></g><path d="M38 108h44l-4-14H42z" fill="#2f8f8a"/><circle cx="60" cy="101" r="3" fill="#fff"/><circle cx="60" cy="74" r="15" fill="#d6332a"/><path d="M60 59c2-6 8-8 12-6-2 5-7 7-12 6z" fill="#5f8c45"/><path d="M60 60v-6" stroke="#6b3d1f" stroke-width="2.5"/></svg>';
}

/**
 * Illustration: diet ebooks (book with chef hat & pen).
 */
function psl_illustration_ebooks() {
	return '<svg viewBox="0 0 150 130" aria-hidden="true"><ellipse cx="80" cy="122" rx="58" ry="6" fill="#000" opacity=".06"/><path d="M118 104c14-6 18-26 6-34-2 14-8 24-20 30z" fill="#6d9b4c"/><rect x="50" y="12" width="66" height="96" rx="6" fill="#f5a623"/><rect x="50" y="12" width="10" height="96" rx="3" fill="#e08e0b"/><path d="M96 104v16l5-4 5 4v-16z" fill="#d6332a"/><path d="M72 68h26v8H72z" fill="#fff"/><path d="M85 44a9 9 0 00-16 6 7 7 0 004 12h24a7 7 0 004-12 9 9 0 00-16-6z" fill="#fff"/><rect x="26" y="14" width="10" height="84" rx="4" fill="#1f8e8f"/><path d="M26 98h10l-5 14z" fill="#f2c14e"/><rect x="26" y="26" width="10" height="5" fill="#0f6d6e"/></svg>';
}

/**
 * Line icons (stroke) used by the 2026 layout.
 */
function psl_line_icon( $name, $size = 24, $sw = 1.6 ) {
	$p = array(
		'hand'   => '<path d="M12 21c-4-2-7-5-7-9 0-3 2-5 4-5 1.5 0 2.5 1 3 2 .5-1 1.5-2 3-2 2 0 4 2 4 5 0 4-3 7-7 9Z"/><path d="M12 9v8"/>',
		'apple'  => '<path d="M12 7c-2-1.5-6-1-6.5 3.5C5 15 8 20 10 20c1 0 1.3-.5 2-.5s1 .5 2 .5c2 0 5-5 4.5-9.5C18 6 14 5.5 12 7Z"/><path d="M12 7c0-2 1-3.5 3-4"/>',
		'heart'  => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z"/>',
		'sprout' => '<path d="M12 21v-9"/><path d="M12 12C12 8 9 5 4 5c0 4 3 7 8 7Z"/><path d="M12 12c0-3 2.5-6 7-6 0 3.5-2.5 6-7 6Z"/>',
		'clip'   => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="M8.5 11h7M8.5 14h7M8.5 17h4"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'  => '<path d="m5 12 4.5 4.5L19 7"/>',
		'plus'   => '<path d="M12 5v14M5 12h14"/>',
		'cart'   => '<path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
		'cart-add' => '<circle cx="9.5" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/><path d="M2.5 3.5h2.2l2.4 11.6a1 1 0 0 0 1 .8h9.1a1 1 0 0 0 1-.8L20 7.5H5.6"/><path d="M12.5 9.2v4.2M10.4 11.3h4.2"/>',
		'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
		'up'     => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'star'   => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3Z" fill="currentColor" stroke="none"/>',
		'x'      => '<path d="M7 7l10 10M17 7 7 17"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return '<svg class="ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $sw ) . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/**
 * Decorative sage branch (soft, rounded leaves like the e-book graphics).
 */
function psl_leaf_deco( $class = '' ) {
	static $n = 0;
	$n++;
	$svg = '<svg class="leaf-deco %CLASS%" viewBox="0 0 200 260" aria-hidden="true" focusable="false"><defs><linearGradient id="pslLeafA%ID%" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7E9A6F"/><stop offset="1" stop-color="#B5C7A5"/></linearGradient><linearGradient id="pslLeafB%ID%" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#93AE82"/><stop offset="1" stop-color="#C9D6BC"/></linearGradient></defs><path d="M100 255Q92 130 150 12" stroke="#7D9470" stroke-width="2.6" fill="none" stroke-linecap="round"/><g transform="translate(99.3 210.2) rotate(-136.2)"><path d="M0 0C11.5 -19.3 36.8 -17.4 46.0 0C36.8 17.4 11.5 19.3 0 0Z" fill="url(#pslLeafB%ID%)"/><path d="M2 0Q23.0 1.5 40.5 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(100.3 190.5) rotate(-37.7)"><path d="M0 0C11.0 -18.5 35.2 -16.6 44.0 0C35.2 16.6 11.0 18.5 0 0Z" fill="url(#pslLeafA%ID%)"/><path d="M2 0Q22.0 -1.5 38.7 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(103.5 161.0) rotate(-130.1)"><path d="M0 0C10.5 -17.6 33.6 -15.9 42.0 0C33.6 15.9 10.5 17.6 0 0Z" fill="url(#pslLeafB%ID%)"/><path d="M2 0Q21.0 1.5 37.0 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(107.1 139.0) rotate(-31.3)"><path d="M0 0C10.0 -16.8 32.0 -15.1 40.0 0C32.0 15.1 10.0 16.8 0 0Z" fill="url(#pslLeafA%ID%)"/><path d="M2 0Q20.0 -1.5 35.2 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(112.9 112.4) rotate(-123.9)"><path d="M0 0C9.2 -15.5 29.6 -14.0 37.0 0C29.6 14.0 9.2 15.5 0 0Z" fill="url(#pslLeafB%ID%)"/><path d="M2 0Q18.5 1.5 32.6 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(118.2 93.0) rotate(-25.5)"><path d="M0 0C8.8 -14.7 28.0 -13.2 35.0 0C28.0 13.2 8.8 14.7 0 0Z" fill="url(#pslLeafA%ID%)"/><path d="M2 0Q17.5 -1.5 30.8 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(126.0 69.0) rotate(-118.6)"><path d="M0 0C7.5 -12.6 24.0 -11.3 30.0 0C24.0 11.3 7.5 12.6 0 0Z" fill="url(#pslLeafB%ID%)"/><path d="M2 0Q15.0 1.5 26.4 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(132.2 52.3) rotate(-20.6)"><path d="M0 0C6.8 -11.3 21.6 -10.2 27.0 0C21.6 10.2 6.8 11.3 0 0Z" fill="url(#pslLeafA%ID%)"/><path d="M2 0Q13.5 -1.5 23.8 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(140.1 33.3) rotate(-114.3)"><path d="M0 0C5.5 -9.2 17.6 -8.3 22.0 0C17.6 8.3 5.5 9.2 0 0Z" fill="url(#pslLeafB%ID%)"/><path d="M2 0Q11.0 1.5 19.4 0" stroke="#EEF2E6" stroke-width="1" fill="none" opacity=".7" stroke-linecap="round"/></g><g transform="translate(150.0 12.0) rotate(-63.8)"><path d="M0 0C5 -8 16 -6.4 20 0C16 6.4 5 8 0 0Z" fill="url(#pslLeafB%ID%)"/></g></svg>';
	return str_replace( array( '%CLASS%', '%ID%' ), array( esc_attr( $class ), (string) $n ), $svg );
}

/**
 * Larger line-art icons (48×48) for benefits and help cards.
 */
function psl_art_icon( $name, $size = 40, $sw = 1.8 ) {
	$p = array(
		'clipboard'  => '<path d="M17 8h-5a3 3 0 0 0-3 3v30a3 3 0 0 0 3 3h24a3 3 0 0 0 3-3V11a3 3 0 0 0-3-3h-5"/><rect x="17" y="4.5" width="14" height="7" rx="2"/><path d="m15 20 2 2 3.5-3.5M24 20.5h9M15 29l2 2 3.5-3.5M24 29.5h9M15.5 38h.01M24 38h6"/>',
		'tape'       => '<path d="M12 7H8.5A2.5 2.5 0 0 0 6 9.5v21A2.5 2.5 0 0 0 8.5 33H25"/><path d="M24 7h3.5A2.5 2.5 0 0 1 30 9.5V14"/><rect x="12" y="4" width="12" height="6" rx="1.8"/><path d="m10.5 16 1.6 1.6 3-3M18 16h7M10.5 23.5l1.6 1.6 3-3M18 23.5h5"/><path d="M42.5 9.5 39 6 29 16l-1 4.5 4.5-1Z"/><path d="m36.5 8.5 3.5 3.5"/><circle cx="35" cy="35" r="8"/><circle cx="35" cy="35" r="2.5"/><path d="M35 43H6v-5h21.5"/><path d="M10 43v-2M14 43v-2.6M18 43v-2M22 43v-2.6M26 43v-2"/>',
		'medical'    => '<path d="M10 8H7.5A2.5 2.5 0 0 0 5 10.5v29A2.5 2.5 0 0 0 7.5 42h17a2.5 2.5 0 0 0 2.5-2.5V30"/><path d="M22 8h2.5A2.5 2.5 0 0 1 27 10.5V13"/><rect x="10" y="5" width="12" height="6" rx="1.8"/><path d="M16 17v8M12 21h8M10 31h10M10 36h7"/><path d="M31 5h-1.5a1.5 1.5 0 0 0-1.5 1.5V14a6 6 0 0 0 12 0V6.5A1.5 1.5 0 0 0 38.5 5H37"/><path d="M34 20v10a7 7 0 0 0 7 7"/><circle cx="41" cy="33" r="4"/><circle cx="41" cy="33" r="1.2"/>',
		'glucometer' => '<rect x="8" y="10" width="22" height="32" rx="5"/><rect x="12" y="14" width="14" height="10" rx="1.5"/><path d="M15 21l2-3 2 2 3-4"/><circle cx="15" cy="31" r="1.8"/><circle cx="23" cy="31" r="1.8"/><path d="M16 37h6"/><path d="M16 10V5h6v5"/><path d="M38 16c-3 4-5 6.5-5 9a5 5 0 0 0 10 0c0-2.5-2-5-5-9Z"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return '<svg class="ico ico--art" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $sw ) . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

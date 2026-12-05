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

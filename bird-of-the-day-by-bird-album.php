<?php
/**
 * Plugin Name:       Bird of the Day by Bird Album
 * Plugin URI:        https://birdalbum.com/developers/
 * Description:       Shows a card with today's bird from Bird Album: an AI-generated illustration and the bird's name in one of 15 languages. Block and shortcode [birdalbum_botd].
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Bird Album
 * Author URI:        https://birdalbum.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bird-of-the-day-by-bird-album
 *
 * @package BirdOfTheDayByBirdAlbum
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The card is an image served by birdalbum.com (https://birdalbum.com/today.svg). It changes every day at
 * 00:00 UTC on its own, so this plugin makes no server-side requests, stores nothing and works with page caching.
 */

// Language code => URL prefix on birdalbum.com.
const BIRDALBUM_BOTD_LANGS = array(
	'en'      => '',
	'zh-Hans' => 'zh',
	'zh-Hant' => 'zh-hant',
	'ja'      => 'ja',
	'ko'      => 'ko',
	'de'      => 'de',
	'fr'      => 'fr',
	'es'      => 'es',
	'pt-BR'   => 'pt-br',
	'it'      => 'it',
	'nl'      => 'nl',
	'ru'      => 'ru',
	'sv'      => 'sv',
	'da'      => 'da',
	'pl'      => 'pl',
);

/**
 * Picks one of the 15 card languages. An empty value means the site language; anything unknown means English.
 *
 * @param string $lang Language code such as "ja" or "zh-Hant", or empty.
 * @return string
 */
function birdalbum_botd_lang( $lang ) {
	$s = strtolower( str_replace( '_', '-', $lang ? (string) $lang : get_locale() ) );
	foreach ( array_keys( BIRDALBUM_BOTD_LANGS ) as $code ) {
		if ( strtolower( $code ) === $s ) {
			return $code;
		}
	}
	if ( 0 === strpos( $s, 'zh' ) ) {
		return preg_match( '/hant|tw|hk|mo/', $s ) ? 'zh-Hant' : 'zh-Hans';
	}
	$base = strtok( $s, '-' );
	if ( 'pt' === $base ) {
		return 'pt-BR';
	}
	return array_key_exists( $base, BIRDALBUM_BOTD_LANGS ) ? $base : 'en';
}

/**
 * Card HTML, shared by the shortcode and the block.
 *
 * @param array  $atts    Optional "lang" and "theme" (light, dark or auto).
 * @param string $wrapper Extra attributes for the wrapper element (from the block editor).
 * @return string
 */
function birdalbum_botd_render( $atts, $wrapper = 'class="bird-of-the-day-birdalbum"' ) {
	$atts   = shortcode_atts(
		array(
			'lang'  => '',
			'theme' => 'auto',
		),
		$atts,
		'birdalbum_botd'
	);
	$lang   = birdalbum_botd_lang( $atts['lang'] );
	$theme  = in_array( $atts['theme'], array( 'light', 'dark', 'auto' ), true ) ? $atts['theme'] : 'auto';
	$prefix = BIRDALBUM_BOTD_LANGS[ $lang ];
	$image  = add_query_arg(
		array(
			'lang'  => $lang,
			'theme' => $theme,
		),
		'https://birdalbum.com/today.svg'
	);
	// Opens today's species page on birdalbum.com.
	$link = 'https://birdalbum.com/' . ( $prefix ? $prefix . '/' : '' ) . 'today/';

	$html = sprintf(
		'<a href="%1$s"><img src="%2$s" width="495" height="195" alt="%3$s" loading="lazy" decoding="async" style="max-width:100%%;height:auto"></a>',
		esc_url( $link ),
		esc_url( $image ),
		esc_attr__( 'Bird of the day from Bird Album', 'bird-of-the-day-by-bird-album' )
	);

	if ( get_option( 'birdalbum_botd_credit' ) ) {
		$html .= '<br><small>' . sprintf(
			/* translators: %s: link to Bird Album */
			esc_html__( 'Daily bird from %s', 'bird-of-the-day-by-bird-album' ),
			'<a href="https://birdalbum.com/">Bird Album</a>'
		) . '</small>';
	}

	return '<div ' . $wrapper . '>' . $html . '</div>';
}

add_shortcode(
	'birdalbum_botd',
	function ( $atts ) {
		return birdalbum_botd_render( $atts );
	}
);

/**
 * Registers the block (its editor script needs no build step).
 */
function birdalbum_botd_register_block() {
	register_block_type(
		__DIR__ . '/block',
		array(
			'render_callback' => function ( $attributes ) {
				return birdalbum_botd_render( $attributes, get_block_wrapper_attributes( array( 'class' => 'bird-of-the-day-birdalbum' ) ) );
			},
		)
	);
}
add_action( 'init', 'birdalbum_botd_register_block' );

/**
 * Optional credit link, off by default: Settings > Reading.
 */
function birdalbum_botd_settings() {
	register_setting(
		'reading',
		'birdalbum_botd_credit',
		array(
			'type'              => 'boolean',
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	add_settings_field(
		'birdalbum_botd_credit',
		esc_html__( 'Bird of the Day', 'bird-of-the-day-by-bird-album' ),
		function () {
			printf(
				'<label><input type="checkbox" name="birdalbum_botd_credit" value="1" %1$s> %2$s</label>',
				checked( get_option( 'birdalbum_botd_credit' ), true, false ),
				esc_html__( 'Show a "Daily bird from Bird Album" link under the card', 'bird-of-the-day-by-bird-album' )
			);
		},
		'reading'
	);
}
add_action( 'admin_init', 'birdalbum_botd_settings' );

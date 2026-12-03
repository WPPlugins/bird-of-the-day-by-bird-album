<?php
/**
 * Removes the plugin's only option.
 *
 * @package BirdOfTheDayByBirdAlbum
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'birdalbum_botd_credit' );

<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * Removes the one option the plugin stores, so nothing is left behind.
 *
 * @package Crossly
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'crossly_publishable_key' );

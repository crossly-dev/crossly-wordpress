<?php
/**
 * Dependencies and version of block/editor.js.
 *
 * Written by hand because the editor script has no build step. WordPress
 * reads this file when block.json names `file:./editor.js`.
 *
 * @package Crossly
 */

defined( 'ABSPATH' ) || exit;

return array(
	'dependencies' => array(
		'wp-block-editor',
		'wp-blocks',
		'wp-components',
		'wp-element',
		'wp-i18n',
		'wp-server-side-render',
	),
	'version'      => '0.2.2',
);

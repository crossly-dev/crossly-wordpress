/**
 * Editor side of the Crossly Catalog block.
 *
 * Plain JavaScript on purpose: no JSX, no bundler, no build step. It uses the
 * `wp.*` globals WordPress already ships; the handles are listed in
 * editor.asset.php.
 *
 * The block's name, title, icon and attributes come from block.json, which
 * PHP registers. This file only adds what the editor needs: the two settings
 * in the sidebar and a preview. The preview is the server's own output
 * (`crossly_render_block` in crossly.php), so escaping and sanitising happen
 * in one place and the editor cannot drift from the page.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

	var BLOCK_NAME = 'crossly/catalog';

	/** Digits only: the server accepts a whole number above zero. */
	function onlyDigits( value ) {
		return String( value || '' ).replace( /[^0-9]/g, '' );
	}

	function Edit( props ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;

		var settings = el(
			InspectorControls,
			{ key: 'settings' },
			el(
				PanelBody,
				{ title: __( 'Catalog', 'crossly' ), initialOpen: true },
				el( TextControl, {
					label: __( 'How many listings', 'crossly' ),
					help: __(
						'Leave empty to use the Crossly default.',
						'crossly'
					),
					type: 'number',
					min: 1,
					value: attributes.limit,
					onChange: function ( value ) {
						setAttributes( { limit: onlyDigits( value ) } );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( TextControl, {
					label: __( 'Only listings matching', 'crossly' ),
					help: __(
						'Optional search text, for example "denim".',
						'crossly'
					),
					value: attributes.query,
					onChange: function ( value ) {
						setAttributes( { query: value } );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} )
			)
		);

		// A caption that is always there, so the block can be seen and
		// selected even when the preview under it is empty or still loading.
		var caption = el(
			'p',
			{
				key: 'caption',
				style: { margin: '0 0 8px', fontSize: '12px', opacity: 0.7 },
			},
			__( 'Crossly Catalog', 'crossly' )
		);

		// Disabled: a click in the editor should select the block, not
		// follow something inside the preview.
		var preview = el(
			Disabled,
			{ key: 'preview' },
			el( ServerSideRender, {
				block: BLOCK_NAME,
				attributes: {
					limit: attributes.limit,
					query: attributes.query,
				},
			} )
		);

		return el( 'div', useBlockProps(), settings, caption, preview );
	}

	wp.blocks.registerBlockType( BLOCK_NAME, {
		edit: Edit,
		// Rendered by PHP on every page view; nothing is saved into the post.
		save: function () {
			return null;
		},
	} );
} )( window.wp );

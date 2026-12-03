( function ( blocks, element, blockEditor, components, i18n, ServerSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var TD = 'bird-of-the-day-by-bird-album';
	var LANGS = [
		[ '', __( 'Site language', TD ) ],
		[ 'en', 'English' ], [ 'zh-Hans', '简体中文' ], [ 'zh-Hant', '繁體中文' ], [ 'ja', '日本語' ], [ 'ko', '한국어' ],
		[ 'de', 'Deutsch' ], [ 'fr', 'Français' ], [ 'es', 'Español' ], [ 'pt-BR', 'Português (Brasil)' ], [ 'it', 'Italiano' ],
		[ 'nl', 'Nederlands' ], [ 'ru', 'Русский' ], [ 'sv', 'Svenska' ], [ 'da', 'Dansk' ], [ 'pl', 'Polski' ],
	];

	blocks.registerBlockType( 'birdalbum/bird-of-the-day', {
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Card', TD ) },
						el( components.SelectControl, {
							label: __( 'Language of the bird name', TD ),
							value: a.lang,
							options: LANGS.map( function ( l ) {
								return { value: l[ 0 ], label: l[ 1 ] };
							} ),
							onChange: function ( v ) {
								props.setAttributes( { lang: v } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Colors', TD ),
							value: a.theme,
							options: [
								{ value: 'auto', label: __( 'Follow the visitor’s light or dark mode', TD ) },
								{ value: 'light', label: __( 'Light', TD ) },
								{ value: 'dark', label: __( 'Dark', TD ) },
							],
							onChange: function ( v ) {
								props.setAttributes( { theme: v } );
							},
						} )
					)
				),
				el( components.Disabled, null, el( ServerSideRender, { block: 'birdalbum/bird-of-the-day', attributes: a } ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender );

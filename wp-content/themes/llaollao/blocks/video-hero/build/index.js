/**
 * Editor del bloque "Video hero" (compilado a mano; equivale a src/index.js).
 * Escrito con wp.element.createElement para no depender del build de wp-scripts.
 */
( function ( wp ) {
	var registerBlockType = wp.blocks.registerBlockType;
	var be = wp.blockEditor;
	var useBlockProps = be.useBlockProps;
	var InnerBlocks = be.InnerBlocks;
	var InspectorControls = be.InspectorControls;
	var MediaUpload = be.MediaUpload;
	var MediaUploadCheck = be.MediaUploadCheck;
	var PanelBody = wp.components.PanelBody;
	var Button = wp.components.Button;
	var TextControl = wp.components.TextControl;
	var __ = wp.i18n.__;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;

	var ALLOWED_BLOCKS = [ 'core/heading', 'core/paragraph', 'core/buttons' ];
	var TEMPLATE = [
		[ 'core/heading', { level: 1, placeholder: __( 'Título del hero…', 'bisiesto' ) } ],
	];

	registerBlockType( 'bisiesto/video-hero', {
		edit: function ( props ) {
			var a = props.attributes;
			var setAttributes = props.setAttributes;
			var videoUrl = a.videoUrl;
			var videoId = a.videoId;
			var videoMobileUrl = a.videoMobileUrl;
			var videoMobileId = a.videoMobileId;
			var posterUrl = a.posterUrl;
			var posterId = a.posterId;
			var posterAlt = a.posterAlt;

			var blockProps = useBlockProps( { className: 'video-hero' } );

			var videoPanel = el(
				PanelBody,
				{ title: __( 'Vídeo (escritorio)', 'bisiesto' ), initialOpen: true },
				el(
					MediaUploadCheck,
					null,
					el( MediaUpload, {
						onSelect: function ( media ) {
							setAttributes( { videoUrl: media.url, videoId: media.id } );
						},
						allowedTypes: [ 'video' ],
						value: videoId,
						render: function ( o ) {
							return el(
								'div',
								{ style: { display: 'flex', flexDirection: 'column', gap: 8 } },
								videoUrl &&
									el( 'video', {
										src: videoUrl,
										muted: true,
										controls: true,
										style: { width: '100%', borderRadius: 4 },
									} ),
								el(
									Button,
									{ onClick: o.open, variant: videoUrl ? 'secondary' : 'primary' },
									videoUrl ? __( 'Cambiar vídeo', 'bisiesto' ) : __( 'Seleccionar vídeo', 'bisiesto' )
								),
								videoUrl &&
									el(
										Button,
										{
											onClick: function () {
												setAttributes( { videoUrl: '', videoId: undefined } );
											},
											variant: 'link',
											isDestructive: true,
										},
										__( 'Eliminar vídeo', 'bisiesto' )
									)
							);
						},
					} )
				),
				el( TextControl, {
					label: __( 'O pega una URL externa (Bunny)', 'bisiesto' ),
					help: __( 'URL directa del MP4 (p. ej. de Bunny: https://vz-xxxx.b-cdn.net/ID/play_720p.mp4).', 'bisiesto' ),
					type: 'url',
					value: videoUrl || '',
					onChange: function ( v ) {
						setAttributes( { videoUrl: v, videoId: undefined } );
					},
				} )
			);

			var videoMobilePanel = el(
				PanelBody,
				{ title: __( 'Vídeo (móvil, opcional)', 'bisiesto' ), initialOpen: false },
				el(
					'p',
					{ style: { marginTop: 0 } },
					__( 'Si lo dejas vacío, se usa el mismo vídeo que en escritorio.', 'bisiesto' )
				),
				el(
					MediaUploadCheck,
					null,
					el( MediaUpload, {
						onSelect: function ( media ) {
							setAttributes( { videoMobileUrl: media.url, videoMobileId: media.id } );
						},
						allowedTypes: [ 'video' ],
						value: videoMobileId,
						render: function ( o ) {
							return el(
								'div',
								{ style: { display: 'flex', flexDirection: 'column', gap: 8 } },
								videoMobileUrl &&
									el( 'video', {
										src: videoMobileUrl,
										muted: true,
										controls: true,
										style: { width: '100%', borderRadius: 4 },
									} ),
								el(
									Button,
									{ onClick: o.open, variant: videoMobileUrl ? 'secondary' : 'primary' },
									videoMobileUrl
										? __( 'Cambiar vídeo de móvil', 'bisiesto' )
										: __( 'Seleccionar vídeo de móvil', 'bisiesto' )
								),
								videoMobileUrl &&
									el(
										Button,
										{
											onClick: function () {
												setAttributes( { videoMobileUrl: '', videoMobileId: undefined } );
											},
											variant: 'link',
											isDestructive: true,
										},
										__( 'Eliminar vídeo de móvil', 'bisiesto' )
									)
							);
						},
					} )
				),
				el( TextControl, {
					label: __( 'O pega una URL externa (Bunny)', 'bisiesto' ),
					help: __( 'URL directa del MP4 (p. ej. de Bunny: https://vz-xxxx.b-cdn.net/ID/play_720p.mp4).', 'bisiesto' ),
					type: 'url',
					value: videoMobileUrl || '',
					onChange: function ( v ) {
						setAttributes( { videoMobileUrl: v, videoMobileId: undefined } );
					},
				} )
			);

			var posterPanel = el(
				PanelBody,
				{ title: __( 'Portada (opcional)', 'bisiesto' ), initialOpen: false },
				el(
					'p',
					{ style: { marginTop: 0 } },
					__( 'Si la dejas vacía, se usa el primer frame del vídeo.', 'bisiesto' )
				),
				el(
					MediaUploadCheck,
					null,
					el( MediaUpload, {
						onSelect: function ( media ) {
							setAttributes( {
								posterUrl: media.url,
								posterId: media.id,
								posterAlt: media.alt || '',
							} );
						},
						allowedTypes: [ 'image' ],
						value: posterId,
						render: function ( o ) {
							return el(
								'div',
								{ style: { display: 'flex', flexDirection: 'column', gap: 8 } },
								posterUrl &&
									el( 'img', {
										src: posterUrl,
										alt: posterAlt,
										style: { width: '100%', borderRadius: 4 },
									} ),
								el(
									Button,
									{ onClick: o.open, variant: posterUrl ? 'secondary' : 'primary' },
									posterUrl ? __( 'Cambiar portada', 'bisiesto' ) : __( 'Seleccionar portada', 'bisiesto' )
								),
								posterUrl &&
									el(
										Button,
										{
											onClick: function () {
												setAttributes( { posterUrl: '', posterId: undefined, posterAlt: '' } );
											},
											variant: 'link',
											isDestructive: true,
										},
										__( 'Eliminar portada', 'bisiesto' )
									)
							);
						},
					} )
				)
			);

			var canvas = el(
				'div',
				blockProps,
				videoUrl &&
					el( 'video', {
						className: 'video-hero__video',
						src: videoUrl,
						muted: true,
						loop: true,
						playsInline: true,
						poster: posterUrl || undefined,
					} ),
				posterUrl &&
					el( 'img', { className: 'video-hero__poster', src: posterUrl, alt: posterAlt } ),
				el(
					'div',
					{ className: 'video-hero__content' },
					el( InnerBlocks, { allowedBlocks: ALLOWED_BLOCKS, template: TEMPLATE } )
				)
			);

			return el(
				Fragment,
				null,
				el( InspectorControls, null, videoPanel, videoMobilePanel, posterPanel ),
				canvas
			);
		},

		// Bloque dinámico: el vídeo/portada los pinta render.php; solo persistimos InnerBlocks.
		save: function () {
			return el( InnerBlocks.Content );
		},
	} );
} )( window.wp );

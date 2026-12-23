/* Native, locked Gutenberg sections. Only loaded for the Printing test copy. */
( function ( wp, config ) {
	'use strict';
	const { createElement: el, Fragment, useState, useLayoutEffect, useRef } = wp.element;
	const { RichText, MediaUpload, MediaUploadCheck, useBlockProps, InspectorControls, BlockControls } = wp.blockEditor;
	const { PanelBody, TextControl, ToolbarGroup, ToolbarButton, Button, Modal } = wp.components;
	const labels = [ 'Printing headline', 'Introduction', 'Print process', 'Pricing', 'Quote details',
		'Case studies', 'Our work · photos', 'What we do', 'Delivery', 'Why Stateart', 'Questions',
		'Journal', 'Other services', 'Contact' ];
	const nodes = config.parts.map( part => {
		const template = document.createElement( 'template' );
		template.innerHTML = part.markup.trim();
		return template.content.firstElementChild;
	} );

	// Keep the theme stylesheet in the isolated Gutenberg content document.
	function mountStyles( doc ) {
		if ( doc === document || doc.getElementById( 'sa-print-style-0' ) ) return;
		doc.body.classList.add( 'ready', 'inner', 'service-page', 'sa-print-editor' );
		config.styles.forEach( ( href, i ) => {
			const link = doc.createElement( 'link' );
			link.id = 'sa-print-style-' + i;
			link.rel = 'stylesheet';
			link.href = href;
			doc.head.appendChild( link );
		} );
	}
	const style = document.createElement( 'style' );
	style.textContent = '.editor-post-publish-button,.editor-post-publish-panel__toggle,.editor-post-publish-button__button{display:none!important}';
	document.head.appendChild( style );

	function attributes( node ) {
		const props = {};
		for ( const { name, value } of node.attributes ) {
			if ( name === 'style' ) {
				props.style = {};
				for ( const prop of node.style ) props.style[prop.replace( /-([a-z])/g, ( _, c ) => c.toUpperCase() )] = node.style.getPropertyValue( prop );
			} else if ( name === 'class' ) {
				props.className = value.split( ' ' ).includes( 'rv' ) ? value + ' in' : value;
			} else if ( name === 'srcset' ) props.srcSet = value;
			else if ( ! name.startsWith( 'on' ) ) props[name] = value;
		}
		return props;
	}

	function Edit( { attributes: attrs, setAttributes, isSelected } ) {
		const { part, values = {}, media = {} } = attrs;
		const model = config.parts[part];
		const root = nodes[part];
		const ref = useRef();
		const [ link, setLink ] = useState( null );
		const [ showURL, setShowURL ] = useState( false );
		const [ photo, setPhoto ] = useState( null );
		const blockProps = useBlockProps( { ref, className: root?.className || '', 'data-print-section': part } );
		useLayoutEffect( () => {
			if ( ref.current ) mountStyles( ref.current.ownerDocument );
		}, [] );
		if ( ! root ) return el( 'div', blockProps, 'Printing preview unavailable.' );
		const read = key => values[key] ?? model.defaults[key] ?? '';
		const patch = updates => {
			const next = { ...values };
			for ( const [ key, value ] of Object.entries( updates ) ) {
				if ( value === model.defaults[key] ) delete next[key];
				else next[key] = value;
			}
			return next;
		};
		const change = ( key, value ) => setAttributes( { values: patch( { [key]: value } ) } );
		function render( node, index ) {
			if ( node.nodeType === 3 ) return node.nodeValue;
			if ( node.nodeType !== 1 ) return null;
			const { run, image, link: target, alt } = node.dataset;
			if ( run ) {
				const value = read( run );
				return el( RichText, {
					key: run, tagName: 'span', className: 'sa-run', allowedFormats: [],
					'aria-label': model.defaults[run].slice( 0, 65 ), placeholder: 'Type text…',
					value: value.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' ),
					disableLineBreaks: true,
					onChange: html => change( run, wp.richText.getTextContent( wp.richText.create( { html } ) ) ),
					onFocus: () => { setLink( node.closest( 'a' )?.dataset.link || null ); setPhoto( null ); }
				} );
			}
			const props = { ...attributes( node ), key: index };
			if ( image ) {
				const picture = { ...props, alt: read( alt ), loading: 'eager' };
				if ( media[image] ) {
					picture.src = read( image );
					delete picture.srcSet;
					delete picture.sizes;
				}
				return el( MediaUploadCheck, { key: image, fallback: el( 'img', picture ) },
					el( MediaUpload, {
						allowedTypes: [ 'image' ], value: media[image], multiple: false,
						title: 'Replace Printing image',
						onSelect: file => {
							if ( file?.id && file.url ) setAttributes( {
								media: { ...media, [image]: file.id },
								values: patch( { [image]: file.url, [alt]: file.alt ?? '' } )
							} );
						},
						render: ( { open } ) => {
							const replace = e => {
								e.preventDefault();
								setPhoto( image ); setLink( null ); open();
							};
							return el( 'img', { ...picture, role: 'button', tabIndex: 0, title: 'Replace image',
								'aria-label': 'Replace image · ' + read( alt ), onClick: replace,
								onKeyDown: e => { if ( [ 'Enter', ' ' ].includes( e.key ) ) replace( e ); }
							} );
						}
					} )
				);
			}
			if ( node.localName === 'a' || node.localName === 'button' ) {
				delete props.href;
				props.onClick = e => {
					e.preventDefault();
					if ( target && ! node.hasAttribute( 'data-lb' ) ) setLink( target );
				};
			}
			if ( node.localName === 'br' ) return el( 'br', props );
			return el( node.localName, props, ...Array.from( node.childNodes, render ) );
		}
		const pair = model.photos[photo];
		const resetPhoto = () => {
			const next = { ...media };
			delete next[photo];
			setAttributes( { media: next, values: patch( { [photo]: model.defaults[photo], [pair.alt]: model.defaults[pair.alt] } ) } );
		};
		const linkField = () => el( TextControl, { label: 'Link URL', value: read( link ), type: 'text', onChange: value => change( link, value ) } );
		const inspector = isSelected && ( link || pair ) && el( InspectorControls, {},
			el( PanelBody, { title: link ? 'Link' : 'Printing image' }, link && linkField(),
				pair && el( TextControl, { label: 'Alternative text', value: read( pair.alt ), onChange: value => change( pair.alt, value ) } ),
				pair && el( Button, { variant: 'secondary', onClick: resetPhoto }, 'Restore original image' ) ) );
		const tools = el( BlockControls, {}, el( ToolbarGroup, {},
			link && el( ToolbarButton, { icon: 'admin-links', label: 'Edit link', onClick: () => setShowURL( true ) } ),
			pair && media[photo] && el( ToolbarButton, { icon: 'image-rotate', label: 'Restore original image', onClick: resetPhoto } ),
			part !== 6 && el( ToolbarButton, { icon: 'format-gallery', label: 'Go to Printing photos', onClick: () => {
				ref.current.ownerDocument.querySelector( '.svc-work' )?.scrollIntoView( { block: 'start' } );
			} } ) ) );
		return el( Fragment, {}, tools, inspector,
			showURL && link && el( Modal, { title: 'Edit link', onRequestClose: () => setShowURL( false ) }, linkField(),
				el( Button, { variant: 'primary', onClick: () => setShowURL( false ) }, 'Done' ) ),
			el( 'section', { ...attributes( root ), ...blockProps }, ...Array.from( root.childNodes, render ) ) );
	}

	wp.blocks.registerBlockType( config.block.name, {
		...config.block, edit: Edit, save: () => null,
		__experimentalLabel: attrs => labels[attrs.part] || 'Printing section'
	} );
} )( window.wp, window.saPrintDraft );

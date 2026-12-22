/* Gutenberg canvas only. Public rendering stays in the theme. */
( function ( wp, config ) {
	'use strict';
	if ( ! config?.markup || ! config.block?.name ) return;
	const { createElement: el, Fragment, useState, useLayoutEffect, useRef } = wp.element;
	const { RichText, MediaUpload, MediaUploadCheck, useBlockProps, InspectorControls, BlockControls } = wp.blockEditor;
	const { PanelBody, TextControl, ToolbarGroup, ToolbarButton, Button, Modal } = wp.components;
	const { defaults, calculator } = config;
	const metaKey = '_stateart_editor_values';
	const owns = ( obj, key ) => !! key && Object.prototype.hasOwnProperty.call( obj, key );
	const field = key => owns( defaults, key ) ? key : null;
	const base = new URL( config.assetBase || ( calculator ? '/calculator/' : '/' ), location.origin );

	// Parse once in an inert document. Never insert imported markup into the editor.
	const template = document.createElement( 'template' );
	template.innerHTML = config.markup;
	const main = template.content.querySelector( 'main' );
	if ( ! main ) return;

	const allowed = new Set( ( 'main section article div span header footer nav aside address time h1 h2 h3 h4 h5 h6 p ' +
		'br hr b i em strong mark small sup sub u s del ins code pre blockquote cite ol ul li dl dt dd figure figcaption ' +
		'picture img video a button details summary table caption thead tbody tfoot tr td th label input textarea select ' +
		'option output svg g rect path circle line polyline polygon ellipse' ).split( ' ' ) );
	const discarded = 'script,style,noscript,template,object,embed,iframe,link,meta,source,canvas,base';
	const attrNames = new Set( ( 'id title lang dir width height role alt viewBox fill d stroke x y x1 x2 y1 y2 rx ry ' +
		'cx cy r points transform placeholder min max step data-t data-lb data-group data-project data-filter data-brief ' +
		'data-nav data-run data-image data-poster data-alt data-link data-stateart-reel' ).split( ' ' ) );
	function assetURL( value ) {
		if ( ! value ) return undefined;
		try {
			const url = new URL( value, base );
			if ( /^https?:$/.test( url.protocol ) && ! url.username && ! url.password ) return url.href;
		} catch {}
		return undefined;
	}
	function attributes( node ) {
		const props = {};
		for ( const { name, value } of node.attributes ) {
			if ( name === 'class' ) props.className = node.classList.contains( 'rv' ) ? value + ' in' : value;
			else if ( name === 'style' ) {
				const style = {};
				for ( const key of node.style ) {
					const raw = node.style.getPropertyValue( key );
					if ( key === '--scene' ) {
						const src = assetURL( raw.match( /^url\(["']?([^'")]+)["']?\)$/ )?.[1] );
						if ( src && new URL( src ).origin === location.origin ) style[key] = 'url("' + src + '")';
					} else if ( /^(?:margin[\w-]*|padding[\w-]*|background|color|display|font-weight|object-fit|max-width|width|height|text-align)$/.test( key )
						&& ! /url|image-set|expression|\\|none/i.test( raw ) ) {
						style[key.replace( /-([a-z])/g, ( _, char ) => char.toUpperCase() )] = raw;
					}
				}
				props.style = style;
			} else if ( name === 'aria-hidden' && node.querySelector( '[data-run],[data-image],[data-poster]' ) ) continue;
			else if ( attrNames.has( name ) || name.startsWith( 'aria-' ) ) props[name] = value;
			else if ( name === 'stroke-width' ) props.strokeWidth = value;
			else if ( name === 'colspan' ) props.colSpan = Number( value );
			else if ( name === 'rowspan' ) props.rowSpan = Number( value );
		}
		return props;
	}

	function imageKeys( node ) {
		const image = field( node.dataset.image ) || field( node.dataset.poster );
		const alt = field( node.dataset.alt );
		const target = field( node.closest( 'a' )?.dataset.link );
		const lightbox = target && image && defaults[target] === defaults[image] ? target : null;
		return { image, alt, lightbox, link: lightbox ? null : target };
	}
	const parts = Array.from( main.children ).filter( node => ! node.matches( discarded ) ).map( ( root, part ) => {
		const keys = new Set();
		const controls = [ root, ...root.querySelectorAll( '[data-run],[data-image],[data-poster],[data-alt],[data-link]' ) ];
		for ( const node of controls ) {
			for ( const name of [ 'run', 'image', 'poster', 'alt', 'link' ] ) {
				const id = field( node.dataset[name] );
				if ( ! id ) continue;
				keys.add( id );
				if ( name === 'image' || name === 'poster' ) keys.add( 'media_' + id );
			}
		}
		const heading = root.querySelector( 'h1,h2,h3' ) || root;
		const title = Array.from( heading.querySelectorAll( '[data-run]' ), n => defaults[n.dataset.run] ).slice( 0, 2 ).join( ' ' );
		const label = ( root.getAttribute( 'aria-label' ) || title || root.id || root.classList[0] || 'Section ' + ( part + 1 ) ).slice( 0, 70 );
		return { root, keys, label, part };
	} );
	if ( ! parts.length ) return;
	// The animated ticker repeats each pass on the site. Edit one static pass
	// in Gutenberg, then save its matching copies in the same undo step.
	const repeats = new Map();
	for ( const track of main.querySelectorAll( '.ticker-track' ) ) {
		const passes = Array.from( track.querySelectorAll( '.tk-pass' ), node =>
			Array.from( node.querySelectorAll( '[data-run]' ), n => n.dataset.run ) );
		for ( const [ index, key ] of ( passes[0] || [] ).entries() ) {
			repeats.set( key, passes.slice( 1 ).map( pass => pass[index] ).filter( other => field( other ) && defaults[other] === defaults[key] ) );
		}
	}

	// Scope all CSS to Gutenberg's iframe. Disable animation before any theme CSS can paint.
	function mountStyles( doc ) {
		if ( doc === document || doc.getElementById( 'sa-visual-motion' ) ) return;
		const fixed = doc.createElement( 'style' );
		fixed.id = 'sa-visual-motion';
		fixed.textContent = 'body.sa-visual-editor,body.sa-visual-editor *,body.sa-visual-editor *::before,' +
			'body.sa-visual-editor *::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}';
		doc.head.appendChild( fixed );
		doc.documentElement.classList.add( 'ready' );
		doc.body.classList.add( 'sa-visual-editor', 'ready', ...main.classList );
		if ( calculator ) doc.body.classList.add( 'sa-calculator' );
		const classes = Array.isArray( config.bodyClasses ) ? config.bodyClasses : String( config.bodyClasses || '' ).split( /\s+/ );
		for ( const cls of classes ) if ( cls && ! /\s/.test( cls ) ) doc.body.classList.add( cls );
		const styles = config.styles || [];
		for ( const [ index, href ] of styles.entries() ) {
			if ( index === styles.length - 1 && config.extraCss ) {
				const inline = doc.createElement( 'style' );
				inline.textContent = config.extraCss;
				doc.head.appendChild( inline );
			}
			const sheet = doc.createElement( 'link' );
			sheet.rel = 'stylesheet';
			sheet.href = href;
			doc.head.appendChild( sheet );
		}
	}

	// Merge into the latest record on each event, including while the Media Library is open.
	function patch( updates ) {
		const store = wp.data.select( 'core/editor' );
		if ( Number( store.getCurrentPostId() ) !== Number( config.id ) ) return;
		const meta = store.getEditedPostAttribute( 'meta' ) || {};
		const values = { ...meta[metaKey] };
		for ( const [key, value] of Object.entries( updates ) ) {
			for ( const other of repeats.get( key ) || [] ) updates[other] = value;
		}
		for ( const [ key, value ] of Object.entries( updates ) ) {
			if ( ! field( key ) && ! ( key.startsWith( 'media_' ) && field( key.slice( 6 ) ) ) ) continue;
			if ( value === null || value === defaults[key] ) delete values[key];
			else values[key] = String( value );
		}
		wp.data.dispatch( 'core/editor' ).editPost( { meta: { ...meta, [metaKey]: values } } );
	}

	function Edit( { attributes: attrs, isSelected } ) {
		const model = parts[attrs.part];
		const root = model?.root;
		const ref = useRef();
		const [ selection, setSelection ] = useState( {} );
		const [ showURL, setShowURL ] = useState( false );
		const { link, image, alt, lightbox, run } = selection;
		// Project only this section's values so large galleries stay still when another section changes.
		const values = wp.data.useSelect( select => {
			const all = select( 'core/editor' ).getEditedPostAttribute( 'meta' )?.[metaKey] || {};
			const current = {};
			for ( const key of model?.keys || [] ) if ( owns( all, key ) ) current[key] = all[key];
			return current;
		}, [ model ] );
		const blockProps = useBlockProps( { ref, className: root?.getAttribute( 'class' ) || '',
			'data-sa-section': attrs.part, 'data-sa-id': root?.id || undefined } );
		useLayoutEffect( () => {
			if ( ref.current ) mountStyles( ref.current.ownerDocument );
		}, [] );
		if ( ! root ) return el( 'div', blockProps, 'This section is unavailable. Reload the page.' );
		const read = key => String( values[key] ?? defaults[key] ?? '' );
		const change = ( key, value ) => patch( { [key]: value } );
		function photoControl( node, props ) {
			const keys = imageKeys( node );
			const key = keys.image;
			const src = assetURL( key ? read( key ) : node.getAttribute( 'src' ) || node.getAttribute( 'poster' ) );
			const picture = { ...props, src, alt: keys.alt ? read( keys.alt ) : props.alt || '', loading: 'lazy', decoding: 'async' };
			const fallback = el( 'img', picture );
			if ( ! key ) return fallback;
			return el( MediaUploadCheck, { key, fallback },
				el( MediaUpload, {
					allowedTypes: [ 'image' ], value: Number( values['media_' + key] ) || undefined, multiple: false,
					title: 'Replace image',
					onSelect: file => {
						const url = assetURL( file?.url );
						if ( ! file?.id || ! url ) return;
						const updates = { [key]: url, ['media_' + key]: file.id };
						if ( keys.alt ) updates[keys.alt] = file.alt || '';
						if ( keys.lightbox ) updates[keys.lightbox] = url;
						patch( updates );
					},
					render: ( { open } ) => {
						const replace = e => {
							e.preventDefault();
							setSelection( keys );
							open();
						};
						return el( 'img', { ...picture, role: 'button', tabIndex: 0, title: 'Replace image',
							'aria-label': 'Replace image · ' + ( picture.alt || model.label ), onClick: replace,
							onKeyDown: e => { if ( [ 'Enter', ' ' ].includes( e.key ) ) replace( e ); }
						} );
					}
				} )
			);
		}

		function render( node, index, outer = false ) {
			if ( node.nodeType === 3 ) return node.nodeValue;
			if ( node.nodeType !== 1 || node.matches( discarded ) ) return null;
			const tag = node.localName;
			const text = field( node.dataset.run );
			if ( text ) {
				return el( RichText, {
					key: text, tagName: 'span', className: 'sa-run', allowedFormats: [],
					'aria-label': defaults[text].slice( 0, 65 ), placeholder: 'Type text…',
					value: read( text ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' ),
					disableLineBreaks: true,
					onChange: html => change( text, wp.richText.getTextContent( wp.richText.create( { html } ) ) ),
					onFocus: () => setSelection( { run: text, link: field( node.closest( 'a' )?.dataset.link ) } )
				} );
			}
			const props = { ...attributes( node ), key: index, ...( outer ? blockProps : {} ) };
			if ( tag === 'img' || tag === 'video' ) return photoControl( node, props );
			if ( tag === 'br' || tag === 'hr' ) return el( tag, props );
			if ( tag === 'input' ) return node.type === 'hidden' ? null : el( 'input', { ...props, type: node.type === 'number' ? 'number' : 'text',
				disabled: true, defaultValue: node.type === 'password' ? '' : node.value } );
			if ( tag === 'textarea' ) return el( 'textarea', { ...props, disabled: true } );
			if ( tag === 'select' ) props.disabled = true;
			if ( tag === 'a' || tag === 'button' ) {
				if ( tag === 'button' ) props.type = 'button';
				props.onClick = e => {
					e.preventDefault();
					if ( ! e.target.closest( '[data-image],[data-poster],.sa-run' ) && field( node.dataset.link ) ) {
						setSelection( { link: node.dataset.link } );
					}
				};
			}
			// Keep all answers and translations visible. Summary labels edit in place; the icon toggles.
			if ( tag === 'details' ) props.open = true;
			if ( tag === 'summary' ) props.onClick = e => { if ( e.target.closest( '.sa-run' ) ) e.preventDefault(); };
			const safeTag = allowed.has( tag ) ? tag : 'div';
			return el( safeTag, props, ...Array.from( node.childNodes, ( child, i ) => render( child, i ) ) );
		}

		const resetPhoto = () => {
			const updates = { [image]: null, ['media_' + image]: null };
			if ( alt ) updates[alt] = null;
			if ( lightbox ) updates[lightbox] = null;
			patch( updates );
		};
		const linkField = () => el( TextControl, { label: 'Link URL', value: read( link ), onChange: value => change( link, value ) } );
		const reset = ( key, label ) => key && owns( values, key ) && el( Button,
			{ variant: 'secondary', onClick: () => change( key, null ) }, label );
		const inspector = isSelected && ( link || image || run ) && el( InspectorControls, {},
			el( PanelBody, { title: image ? 'Image' : 'Content' },
				reset( run, 'Restore original text' ),
				link && linkField(), reset( link, 'Restore original link' ),
				alt && el( TextControl, { label: 'Alternative text', value: read( alt ), onChange: value => change( alt, value ) } ),
				image && el( Button, { variant: 'secondary', onClick: resetPhoto }, 'Restore original image' ) ) );
		const tools = el( BlockControls, {}, el( ToolbarGroup, {},
			link && el( ToolbarButton, { icon: 'admin-links', label: 'Edit link', onClick: () => setShowURL( true ) } ),
			image && owns( values, image ) && el( ToolbarButton, { icon: 'image-rotate', label: 'Restore original image', onClick: resetPhoto } ),
			main.querySelector( 'img[data-image]' ) && el( ToolbarButton, { icon: 'format-gallery', label: 'Go to photos', onClick: () => {
				ref.current.ownerDocument.querySelector( '[data-sa-section] img[data-image]' )?.scrollIntoView( { block: 'center', behavior: 'instant' } );
			} } ) ) );
		const standalone = root.matches( 'img,video,input,br,hr,[data-run]' );
		return el( Fragment, {}, tools, inspector,
			showURL && link && el( Modal, { title: 'Edit link', onRequestClose: () => setShowURL( false ) }, linkField(),
				el( Button, { variant: 'primary', onClick: () => setShowURL( false ) }, 'Done' ) ),
			standalone ? el( 'div', blockProps, render( root, 0 ) ) : render( root, 0, true ) );
	}

	wp.blocks.registerBlockType( config.block.name, {
		...config.block, edit: Edit, save: () => null,
		__experimentalLabel: attrs => parts[attrs.part]?.label || 'Stateart section'
	} );
	window.saVisualSections = parts.map( ( { part, label } ) => ( { part, label } ) );
} )( window.wp, window.saVisualEditor );

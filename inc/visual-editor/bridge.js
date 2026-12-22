/* Expose virtual template blocks only to this Gutenberg editing session. */
( function ( wp, config, sections ) {
	'use strict';
	if ( ! config || ! sections?.length ) return;
	const { id, postType, restBase, nativeLink } = config;
	const blockMarkup = sections.map( ( { part } ) =>
		'<!-- wp:stateart/visual-section ' + JSON.stringify( { part } ) + ' /-->'
	).join( '\n\n' );
	const endpoint = '/wp/v2/' + restBase + '/' + id;
	function project( record ) {
		if ( record?.id !== id || record.type !== postType || typeof record.content?.raw !== 'string' ) return record;
		// WP serializes an empty associative array as []. Compare like with
		// like when the last local edit is reverted, including SEO fields.
		const overrides = record.meta?._stateart_editor_values;
		const meta = Array.isArray( overrides ) && ! overrides.length
			? { ...record.meta, _stateart_editor_values: {} }
			: record.meta;
		return { ...record, meta, content: { ...record.content, raw: blockMarkup } };
	}
	// Cover both the core REST preload middleware and subsequent native saves.
	// Never send projected block data to WordPress as authored content.
	wp.apiFetch.use( async ( options, next ) => {
		const url = options.path || options.url || '';
		const path = url.split( '?' )[0].replace( /\/$/, '' );
		const current = path === endpoint || path.endsWith( '/wp-json' + endpoint );
		const autosave = path === endpoint + '/autosaves' || path.endsWith( '/wp-json' + endpoint + '/autosaves' );
		if ( ! current && ! autosave ) return next( options );
		if ( options.data && typeof options.data === 'object' && Object.hasOwn( options.data, 'content' ) ) {
			const data = { ...options.data };
			delete data.content;
			options = { ...options, data };
		}
		const response = await next( options );
		if ( ! current || ! response ) return response;
		if ( typeof response.clone === 'function' && response.ok ) {
			const record = await response.clone().json();
			const projected = project( record );
			if ( projected === record ) return response;
			const headers = new Headers( response.headers );
			headers.delete( 'content-length' );
			return new Response( JSON.stringify( projected ), { status: response.status, headers } );
		}
		return project( response );
	} );

	const { createElement: el } = wp.element;
	const { TextControl, ExternalLink } = wp.components;
	const { PluginDocumentSettingPanel } = wp.editor;
	function PageOptions() {
		const values = wp.data.useSelect( select => select( 'core/editor' ).getEditedPostAttribute( 'meta' )?._stateart_editor_values, [] ) || {};
		const update = ( key, value ) => {
			const store = wp.data.select( 'core/editor' );
			if ( store.getCurrentPostId() !== id ) return;
			const meta = store.getEditedPostAttribute( 'meta' ) || {};
			const changes = { ...meta._stateart_editor_values };
			if ( value ) changes[key] = value;
			else delete changes[key];
			wp.data.dispatch( 'core/editor' ).editPost( { meta: { ...meta, _stateart_editor_values: changes } } );
		};
		const input = ( key, label ) => el( TextControl, {
			key, label, value: values[key] || '', onChange: value => update( key, value )
		} );
		return el( PluginDocumentSettingPanel, { name: 'stateart-page', title: 'Stateart page options', initialOpen: false },
			! config.calculator && input( 'seo_title', 'SEO title override' ),
			! config.calculator && input( 'seo_description', 'Meta description override' ),
			el( ExternalLink, { href: nativeLink }, 'Original content and field list' ) );
	}
	if ( PluginDocumentSettingPanel ) wp.plugins.registerPlugin( 'stateart-page-options', { render: PageOptions } );
} )( window.wp, window.saVisualEditor, window.saVisualSections );

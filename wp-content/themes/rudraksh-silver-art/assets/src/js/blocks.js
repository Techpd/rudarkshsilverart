/**
 * RSA Gutenberg Blocks — Editor UI
 * Block attribute definitions are passed from PHP via RSA_BLOCK_DEFS (wp_localize_script).
 * Each block gets a live server-side preview + InspectorControls sidebar.
 */
(function () {
	'use strict';

	var blocks      = wp.blocks;
	var el          = wp.element.createElement;
	var Fragment    = wp.element.Fragment;
	var blockEditor = wp.blockEditor;
	var components  = wp.components;
	var SSR         = wp.serverSideRender;

	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps     = blockEditor.useBlockProps;
	var MediaUpload       = blockEditor.MediaUpload;
	var MediaUploadCheck  = blockEditor.MediaUploadCheck;

	var PanelBody    = components.PanelBody;
	var PanelRow     = components.PanelRow;
	var TextControl  = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var ToggleControl  = components.ToggleControl;
	var RangeControl   = components.RangeControl;
	var SelectControl  = components.SelectControl;
	var Button         = components.Button;

	// Block attribute definitions from PHP (includes attributes/supports per block)
	var PHP_DEFS = (typeof RSA_BLOCK_DEFS !== 'undefined') ? RSA_BLOCK_DEFS : {};

	// ── Field renderer ──────────────────────────────────────────────────
	function renderField( field, attrs, setAttrs ) {
		var key = field.key;
		var val = attrs[ key ];

		switch ( field.type ) {
			case 'text':
				return el( TextControl, {
					label: field.label,
					help:  field.help,
					value: val || '',
					onChange: function( v ) { var o = {}; o[key] = v; setAttrs(o); },
				} );

			case 'textarea':
				return el( TextareaControl, {
					label: field.label,
					help:  field.help,
					value: val || '',
					onChange: function( v ) { var o = {}; o[key] = v; setAttrs(o); },
				} );

			case 'toggle':
				return el( ToggleControl, {
					label:   field.label,
					help:    field.help,
					checked: !! val,
					onChange: function( v ) { var o = {}; o[key] = v; setAttrs(o); },
				} );

			case 'range':
				return el( RangeControl, {
					label:    field.label,
					value:    val || field.min || 1,
					min:      field.min || 1,
					max:      field.max || 20,
					onChange: function( v ) { var o = {}; o[key] = v; setAttrs(o); },
				} );

			case 'select':
				return el( SelectControl, {
					label:    field.label,
					value:    val || ( field.options[0] || {} ).value || '',
					options:  field.options,
					onChange: function( v ) { var o = {}; o[key] = v; setAttrs(o); },
				} );

			case 'image':
				return el( PanelRow, null,
					el( 'div', { style: { width: '100%' } },
						el( 'p', { style: { fontWeight: 600, marginBottom: '6px', fontSize: '11px', textTransform: 'uppercase' } }, field.label ),
						val && val.url && el( 'img', {
							src: val.url, alt: '',
							style: { width: '100%', maxHeight: '140px', objectFit: 'cover', borderRadius: '4px', marginBottom: '8px', display: 'block' },
						} ),
						el( MediaUploadCheck, null,
							el( MediaUpload, {
								onSelect: function( m ) {
									var o = {}; o[key] = { id: m.id, url: m.url, alt: m.alt || '' }; setAttrs(o);
								},
								allowedTypes: [ 'image' ],
								value: val && val.id,
								render: function( ref ) {
									return el( Button, {
										variant:  val && val.url ? 'secondary' : 'primary',
										onClick:  ref.open,
										style:    { width: '100%', justifyContent: 'center', marginBottom: val && val.url ? '4px' : '0' },
									}, val && val.url ? 'Change Image' : 'Upload Image' );
								},
							} )
						),
						val && val.url && el( Button, {
							isDestructive: true, variant: 'link',
							onClick: function() { var o = {}; o[key] = {}; setAttrs(o); },
							style: { fontSize: '11px' },
						}, 'Remove' )
					)
				);

			default:
				return null;
		}
	}

	// ── Edit function factory ───────────────────────────────────────────
	function makeEdit( blockName, groups ) {
		return function Edit( props ) {
			var attributes  = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps  = useBlockProps( { style: { padding: 0 } } );

			return el( Fragment, null,
				el( InspectorControls, null,
					groups.map( function( group, gi ) {
						return el( PanelBody, { key: gi, title: group.title, initialOpen: gi === 0 },
							group.fields.map( function( field, fi ) {
								return el( 'div', { key: fi, style: { marginBottom: '8px' } },
									renderField( field, attributes, setAttributes )
								);
							} )
						);
					} )
				),
				el( 'div', blockProps,
					el( SSR, { block: 'rudraksh/' + blockName, attributes: attributes } )
				)
			);
		};
	}

	// ── Per-block InspectorControls definitions ─────────────────────────
	var DEFS = {
		'hero-banner': [
			{ title: 'Content', fields: [
				{ type: 'text',     key: 'badge',             label: 'Badge Text' },
				{ type: 'text',     key: 'heading',           label: 'Heading' },
				{ type: 'textarea', key: 'subheading',        label: 'Sub-heading' },
				{ type: 'text',     key: 'primaryBtnText',    label: 'Primary Button Text' },
				{ type: 'text',     key: 'primaryBtnUrl',     label: 'Primary Button URL' },
				{ type: 'text',     key: 'secondaryBtnText',  label: 'Secondary Button Text' },
				{ type: 'text',     key: 'secondaryBtnUrl',   label: 'Secondary Button URL' },
			] },
			{ title: 'Background', fields: [
				{ type: 'image', key: 'backgroundImage', label: 'Background Image' },
				{ type: 'text',  key: 'minHeight',       label: 'Min Height (e.g. 100vh)' },
			] },
			{ title: 'Settings', fields: [
				{ type: 'select', key: 'contentAlign', label: 'Content Align', options: [
					{ value: 'center', label: 'Center' },
					{ value: 'left',   label: 'Left' },
					{ value: 'right',  label: 'Right' },
				] },
				{ type: 'toggle', key: 'showScrollIndicator', label: 'Show Scroll Indicator' },
				{ type: 'toggle', key: 'showWhatsapp',        label: 'Show WhatsApp Button' },
			] },
		],
		'about-section': [
			{ title: 'Content', fields: [
				{ type: 'text',     key: 'badge',            label: 'Badge Text' },
				{ type: 'text',     key: 'heading',          label: 'Heading' },
				{ type: 'textarea', key: 'description',      label: 'Description' },
				{ type: 'text',     key: 'primaryBtnText',   label: 'Primary Button Text' },
				{ type: 'text',     key: 'primaryBtnUrl',    label: 'Primary Button URL' },
				{ type: 'text',     key: 'secondaryBtnText', label: 'Secondary Button Text' },
				{ type: 'text',     key: 'secondaryBtnUrl',  label: 'Secondary Button URL' },
			] },
			{ title: 'Images', fields: [
				{ type: 'image', key: 'image',          label: 'Main Image' },
				{ type: 'image', key: 'secondaryImage', label: 'Secondary Image (overlay)' },
			] },
			{ title: 'Layout', fields: [
				{ type: 'select', key: 'imagePosition', label: 'Image Position', options: [
					{ value: 'left',  label: 'Image Left' },
					{ value: 'right', label: 'Image Right' },
				] },
			] },
		],
		'image-with-content': [
			{ title: 'Content', fields: [
				{ type: 'text',     key: 'badge',       label: 'Badge Text' },
				{ type: 'text',     key: 'heading',     label: 'Heading' },
				{ type: 'textarea', key: 'description', label: 'Description' },
				{ type: 'text',     key: 'btnText',     label: 'Button Text' },
				{ type: 'text',     key: 'btnUrl',      label: 'Button URL' },
			] },
			{ title: 'Image', fields: [
				{ type: 'image',  key: 'image',         label: 'Image' },
				{ type: 'select', key: 'imagePosition', label: 'Image Position', options: [
					{ value: 'left',  label: 'Left' },
					{ value: 'right', label: 'Right' },
				] },
			] },
		],
		'product-showcase': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Display', fields: [
				{ type: 'range',  key: 'postsPerPage', label: 'Products to Show', min: 3, max: 12 },
				{ type: 'select', key: 'columns',      label: 'Columns', options: [
					{ value: '3', label: '3 Columns' },
					{ value: '4', label: '4 Columns' },
					{ value: '2', label: '2 Columns' },
				] },
				{ type: 'toggle', key: 'showFilter', label: 'Show Category Filter' },
				{ type: 'toggle', key: 'showBadge',  label: 'Show Product Badges' },
			] },
		],
		'cta-banner': [
			{ title: 'Content', fields: [
				{ type: 'text',     key: 'badge',      label: 'Badge Text' },
				{ type: 'text',     key: 'heading',    label: 'Heading' },
				{ type: 'textarea', key: 'subheading', label: 'Sub-heading' },
				{ type: 'text',     key: 'btn1Text',   label: 'Button 1 Text' },
				{ type: 'text',     key: 'btn1Url',    label: 'Button 1 URL' },
				{ type: 'text',     key: 'btn2Text',   label: 'Button 2 Text' },
			] },
			{ title: 'Background', fields: [
				{ type: 'image', key: 'bgImage',  label: 'Background Image' },
				{ type: 'text',  key: 'bgColor',  label: 'Background Color (hex)' },
			] },
		],
		'statistics-counter': [
			{ title: 'Section Header', fields: [
				{ type: 'text', key: 'sectionTitle', label: 'Section Title' },
			] },
			{ title: 'Style', fields: [
				{ type: 'text', key: 'bgColor',   label: 'Background Color (hex)' },
				{ type: 'text', key: 'textColor', label: 'Text Color (hex)' },
			] },
		],
		'testimonial-slider': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Settings', fields: [
				{ type: 'range',  key: 'postsPerPage', label: 'Testimonials to Load', min: 3, max: 20 },
				{ type: 'toggle', key: 'autoplay',     label: 'Autoplay Slider' },
				{ type: 'toggle', key: 'showRating',   label: 'Show Star Rating' },
			] },
		],
		'faq-accordion': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Settings', fields: [
				{ type: 'range',  key: 'postsPerPage', label: 'FAQs to Show', min: 3, max: 20 },
				{ type: 'toggle', key: 'openFirst',    label: 'Open First Item by Default' },
				{ type: 'toggle', key: 'showSchema',   label: 'Add FAQ Schema Markup' },
			] },
		],
		'whatsapp-cta': [
			{ title: 'Content', fields: [
				{ type: 'textarea', key: 'text',    label: 'Text Content' },
				{ type: 'text',     key: 'btnText', label: 'Button Text' },
				{ type: 'text',     key: 'message', label: 'Pre-filled WhatsApp Message' },
			] },
			{ title: 'Style', fields: [
				{ type: 'text', key: 'bgColor',   label: 'Background Color (hex)' },
				{ type: 'text', key: 'textColor', label: 'Text Color (hex)' },
			] },
		],
		'video-showcase': [
			{ title: 'Content', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
				{ type: 'text',     key: 'videoUrl',        label: 'YouTube / Video URL' },
				{ type: 'text',     key: 'badge',           label: 'Badge Text' },
			] },
			{ title: 'Thumbnail', fields: [
				{ type: 'image', key: 'thumbnail', label: 'Video Thumbnail' },
			] },
		],
		'gallery-masonry': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Settings', fields: [
				{ type: 'range',  key: 'postsPerPage',   label: 'Images to Show', min: 4, max: 24 },
				{ type: 'toggle', key: 'enableLightbox', label: 'Enable Lightbox' },
			] },
		],
		'team-section': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Display', fields: [
				{ type: 'range',  key: 'postsPerPage', label: 'Members to Show', min: 2, max: 12 },
				{ type: 'select', key: 'columns',      label: 'Columns', options: [
					{ value: '4', label: '4 Columns' },
					{ value: '3', label: '3 Columns' },
					{ value: '2', label: '2 Columns' },
				] },
			] },
		],
		'awards-recognition': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Display', fields: [
				{ type: 'range', key: 'postsPerPage', label: 'Awards to Show', min: 2, max: 12 },
			] },
		],
		'inquiry-form': [
			{ title: 'Section Header', fields: [
				{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
				{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
			] },
			{ title: 'Settings', fields: [
				{ type: 'select', key: 'formType', label: 'Form Type', options: [
					{ value: 'full',   label: 'Full Inquiry Form' },
					{ value: 'simple', label: 'Simple Contact Form' },
				] },
			] },
		],
	};

	var GENERIC = [
		{ title: 'Section Header', fields: [
			{ type: 'text',     key: 'sectionTitle',    label: 'Section Title' },
			{ type: 'textarea', key: 'sectionSubtitle', label: 'Subtitle' },
		] },
		{ title: 'Spacing & Style', fields: [
			{ type: 'text', key: 'bgColor',       label: 'Background Color (hex)' },
			{ type: 'text', key: 'paddingTop',    label: 'Padding Top (e.g. 80px)' },
			{ type: 'text', key: 'paddingBottom', label: 'Padding Bottom (e.g. 80px)' },
		] },
	];

	var ALL_BLOCKS = [
		'hero-banner', 'about-section', 'image-with-content',
		'product-showcase', 'product-categories', 'collections-showcase',
		'feature-grid', 'why-choose-us', 'process-timeline',
		'statistics-counter', 'testimonial-slider', 'gallery-masonry',
		'faq-accordion', 'team-section', 'awards-recognition',
		'video-showcase', 'cta-banner', 'inquiry-form',
		'whatsapp-cta', 'rich-content', 'trust-indicators',
		'icon-grid', 'certifications', 'custom-html',
	];

	// ── Register all blocks with proper edit UI ─────────────────────────
	ALL_BLOCKS.forEach( function( name ) {
		var fullName = 'rudraksh/' + name;
		var phpDef   = PHP_DEFS[ fullName ] || {};
		var groups   = DEFS[ name ] || GENERIC;

		// If already registered (e.g. from a previous hot-reload), unregister first
		try {
			if ( blocks.getBlockType( fullName ) ) {
				blocks.unregisterBlockType( fullName );
			}
		} catch (e) {}

		try {
			blocks.registerBlockType( fullName, {
				title:      phpDef.title      || name.replace( /-/g, ' ' ).replace( /\b\w/g, function( l ) { return l.toUpperCase(); } ),
				category:   phpDef.category   || 'rudraksh-silver-art',
				icon:       phpDef.icon       || 'admin-generic',
				attributes: phpDef.attributes || {},
				supports:   Object.assign( { html: false, anchor: true }, phpDef.supports || {} ),
				edit: makeEdit( name, groups ),
				save: function() { return null; },
			} );
		} catch (e) {
			console.warn( '[RSA Blocks] Could not register ' + fullName, e );
		}
	} );

} )();

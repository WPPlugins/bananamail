/**
 * Data the PHP side passes in (see php/Admin/SettingsPage.php), read from the purpose registry.
 */
const options = window.bmail_options || {};

export const links = {
	dashboard: options.dashboard_link || '',
	templates: options.templates_link || '',
	newTemplate: options.new_template || '',
};

export const isMultisite = !! options.is_multisite;
export const hasWooCommerce = !! options.woocommerce;
export const purposes = Array.isArray( options.purposes ) ? options.purposes : [];
export const commonWildcards = Array.isArray( options.common ) ? options.common : [];
export const wildcardDefs = options.wildcard_defs || {};

export const isWooPurpose = ( purpose ) => purpose.key.indexOf( 'wc_' ) === 0;
export const isNetworkPurpose = ( purpose ) => purpose.key.indexOf( 'ms_' ) === 0;

/** [ [ groupName, [ purpose, ... ] ], ... ] in registry order. */
export function groupPurposes( list = purposes ) {
	const groups = new Map();
	list.forEach( ( purpose ) => {
		if ( ! groups.has( purpose.group ) ) {
			groups.set( purpose.group, [] );
		}
		groups.get( purpose.group ).push( purpose );
	} );
	return Array.from( groups.entries() );
}

export const tag = ( key ) => `{{${ key }}}`;

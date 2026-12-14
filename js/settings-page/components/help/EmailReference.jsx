import { __, sprintf } from '@wordpress/i18n';
import { SearchControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import {
	purposes,
	commonWildcards,
	wildcardDefs,
	groupPurposes,
	isWooPurpose,
	isNetworkPurpose,
	hasWooCommerce,
	isMultisite,
	links,
} from '../../data';
import Wildcard from './Wildcard';

const label = ( key ) => ( wildcardDefs[ key ] && wildcardDefs[ key ].label ) || key;

/** The wildcards every email offers. */
export function CommonWildcards() {
	return (
		<table className="bm-table">
			<thead>
				<tr>
					<th>{ __( 'Wildcard', 'bananamail' ) }</th>
					<th>{ __( 'What it inserts', 'bananamail' ) }</th>
				</tr>
			</thead>
			<tbody>
				{ commonWildcards.map( ( key ) => (
					<tr key={ key }>
						<td><Wildcard name={ key } /></td>
						<td>{ label( key ) }</td>
					</tr>
				) ) }
			</tbody>
		</table>
	);
}

function PurposeDetails( { purpose } ) {
	return (
		<details className="bm-purpose">
			<summary>
				<span className="bm-purpose__label">{ purpose.label }</span>
				{ purpose.recipient && <span className="bm-purpose__to">{ purpose.recipient }</span> }
				{ purpose.template && <span className="bm-status is-on">{ __( 'Has template', 'bananamail' ) }</span> }
			</summary>
			<div className="bm-purpose__body">
				<dl>
					{ purpose.trigger && (
						<>
							<dt>{ __( 'Sent when', 'bananamail' ) }</dt>
							<dd>{ purpose.trigger }</dd>
						</>
					) }
					<dt>{ __( 'Purpose key', 'bananamail' ) }</dt>
					<dd><code>{ purpose.key }</code></dd>
					{ purpose.hook && (
						<>
							<dt>{ __( 'Hook', 'bananamail' ) }</dt>
							<dd><code>{ purpose.hook }</code></dd>
						</>
					) }
					<dt>{ __( 'Template', 'bananamail' ) }</dt>
					<dd>
						{ purpose.template ? (
							<a href={ purpose.template.edit }>{ purpose.template.title }</a>
						) : (
							<>
								{ __( 'None yet, so WordPress sends its own email.', 'bananamail' ) }{ ' ' }
								<a href={ links.newTemplate }>{ __( 'Create one', 'bananamail' ) }</a>
							</>
						) }
					</dd>
				</dl>
				{ purpose.wildcards.length > 0 ? (
					<ul className="bm-wildcard-list">
						{ purpose.wildcards.map( ( key ) => (
							<li key={ key }>
								<Wildcard name={ key } /> <span>{ label( key ) }</span>
							</li>
						) ) }
					</ul>
				) : (
					<p className="bm-muted">{ __( 'Only the wildcards every email has.', 'bananamail' ) }</p>
				) }
			</div>
		</details>
	);
}

/** Every email BananaMail can replace, grouped, with its own wildcards. Filterable. */
export function EmailReference( { filter } ) {
	const [ search, setSearch ] = useState( '' );
	const needle = search.trim().toLowerCase();

	const list = purposes.filter( ( p ) => {
		if ( filter && ! filter( p ) ) {
			return false;
		}
		if ( ! needle ) {
			return true;
		}
		const haystack = [ p.label, p.group, p.recipient, p.key, p.trigger, ...p.wildcards ].join( ' ' ).toLowerCase();
		return haystack.indexOf( needle ) !== -1;
	} );

	return (
		<div className="bm-reference">
			<SearchControl
				__nextHasNoMarginBottom
				value={ search }
				onChange={ setSearch }
				label={ __( 'Search emails and wildcards', 'bananamail' ) }
				placeholder={ __( 'Search emails or wildcards, e.g. order or reset_link', 'bananamail' ) }
			/>
			{ list.length === 0 && <p className="bm-muted">{ __( 'No emails match your search.', 'bananamail' ) }</p> }
			{ groupPurposes( list ).map( ( [ group, items ] ) => (
				<div key={ group } className="bm-reference__group">
					<h4>
						{ group } <span className="bm-muted">({ items.length })</span>
					</h4>
					{ items.map( ( p ) => (
						<PurposeDetails key={ p.key } purpose={ p } />
					) ) }
				</div>
			) ) }
		</div>
	);
}

/** Notes shown above the reference about emails that only appear on some sites. */
export function ReferenceNotes() {
	const woo = purposes.filter( isWooPurpose ).length;
	return (
		<>
			{ ! isMultisite && (
				<p className="bm-note">
					{ __( 'This is a single site, so the Multisite network emails are not listed. They appear on a multisite network.', 'bananamail' ) }
				</p>
			) }
			{ woo > 0 && ! hasWooCommerce && (
				<p className="bm-note">
					{ sprintf(
						/* translators: %d: number of WooCommerce emails */
						__( 'WooCommerce is not active. Its %d emails are listed so you can prepare templates; they are used once WooCommerce is active.', 'bananamail' ),
						woo
					) }
				</p>
			) }
		</>
	);
}

export const counts = () => ( {
	all: purposes.length,
	core: purposes.filter( ( p ) => ! isWooPurpose( p ) && ! isNetworkPurpose( p ) ).length,
	network: purposes.filter( isNetworkPurpose ).length,
	woo: purposes.filter( isWooPurpose ).length,
} );

/**
 * Wildcards ({{key}} tags) for email templates.
 *
 * A wildcard is inserted as one locked chip (a rich-text object), so it can't be
 * half-formatted: bold, italic or a link applies to the whole chip. The list of
 * wildcards comes from PHP (EmailEngine::get_wildcards) via window.bananamailWildcards,
 * and is filtered by the template's "Email Purpose" select.
 */
import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';
import { BlockControls } from '@wordpress/block-editor';
import { ToolbarGroup, ToolbarDropdownMenu, SelectControl } from '@wordpress/components';
import { registerFormatType, insertObject } from '@wordpress/rich-text';
import { select } from '@wordpress/data';

export const WILDCARD_FORMAT = 'bananamail/wildcard';

const PURPOSE_FIELD_ID = 'bmail_email_purpose_field';

const wildcardIcon = (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
        <text x="12" y="16" textAnchor="middle" fontSize="11" fontFamily="monospace" fill="currentColor">{ '{ }' }</text>
    </svg>
);

function getConfig() {
    return window.bananamailWildcards || { common: {}, purposes: {} };
}

function readPurpose() {
    const field = document.getElementById( PURPOSE_FIELD_ID );
    return field ? field.value : '';
}

/** The template's current email purpose; follows changes to the Email Purpose select. */
export function useEmailPurpose() {
    const [ purpose, setPurpose ] = useState( readPurpose );
    useEffect( () => {
        const onChange = ( event ) => {
            if ( event.target && event.target.id === PURPOSE_FIELD_ID ) {
                setPurpose( event.target.value );
            }
        };
        document.addEventListener( 'change', onChange );
        // The meta box can render after the block editor.
        setPurpose( readPurpose() );
        return () => document.removeEventListener( 'change', onChange );
    }, [] );
    return purpose;
}

/**
 * Wildcards available for a purpose: { key: { label, type } }.
 * With no purpose chosen yet, every wildcard is offered.
 */
export function getWildcards( purpose ) {
    const { common = {}, purposes = {} } = getConfig();
    if ( purpose && purposes[ purpose ] ) {
        return { ...common, ...purposes[ purpose ] };
    }
    if ( purpose ) {
        return { ...common };
    }
    return Object.values( purposes ).reduce( ( all, list ) => ( { ...all, ...list } ), { ...common } );
}

function WildcardToolbar( { value, onChange } ) {
    const purpose = useEmailPurpose();
    const wildcards = getWildcards( purpose );

    const controls = Object.entries( wildcards )
        .filter( ( [ , def ] ) => def.type !== 'url' )
        .map( ( [ key, def ] ) => ( {
            title: `${ def.label } ({{${ key }}})`,
            onClick: () =>
                onChange(
                    insertObject( value, {
                        type: WILDCARD_FORMAT,
                        attributes: { key },
                        innerHTML: `{{${ key }}}`,
                    } )
                ),
        } ) );

    if ( ! controls.length ) {
        return null;
    }

    return (
        <BlockControls group="other">
            <ToolbarGroup>
                <ToolbarDropdownMenu
                    icon={ wildcardIcon }
                    label={ __( 'Insert wildcard', 'bananamail' ) }
                    controls={ controls }
                />
            </ToolbarGroup>
        </BlockControls>
    );
}

export function registerWildcardFormat() {
    if ( select( 'core/rich-text' ).getFormatType( WILDCARD_FORMAT ) ) {
        return;
    }
    registerFormatType( WILDCARD_FORMAT, {
        title: __( 'Wildcard', 'bananamail' ),
        tagName: 'span',
        className: 'bm-wildcard',
        attributes: { key: 'data-bm-key' },
        contentEditable: false,
        edit: WildcardToolbar,
    } );
}

/**
 * For link fields (e.g. the Button URL): pick a link wildcard such as {{reset_link}}.
 */
export function LinkWildcardControl( { url, onChange } ) {
    const purpose = useEmailPurpose();
    const links = Object.entries( getWildcards( purpose ) ).filter( ( [ , def ] ) => def.type === 'url' );
    if ( ! links.length ) {
        return null;
    }
    const current = links.find( ( [ key ] ) => url === `{{${ key }}}` );
    return (
        <SelectControl
            __nextHasNoMarginBottom
            __next40pxDefaultSize
            label={ __( 'Link to', 'bananamail' ) }
            value={ current ? current[ 0 ] : '' }
            options={ [
                { label: __( 'Custom URL', 'bananamail' ), value: '' },
                ...links.map( ( [ key, def ] ) => ( { label: `${ def.label } ({{${ key }}})`, value: key } ) ),
            ] }
            onChange={ ( key ) => onChange( key ? `{{${ key }}}` : '' ) }
            help={ __( 'Wildcard links are filled in when the email is sent.', 'bananamail' ) }
        />
    );
}

import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    BlockControls,
    BlockVerticalAlignmentToolbar,
    InnerBlocks,
} from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import attributesToStyles from '../attributesToStyles';
import { PANELS } from '../shared/constants';
import { ColorControls, LengthControl, SpacingControls } from '../shared/controls';

// The toolbar uses 'center'; email HTML uses 'middle'.
const toToolbar = ( v ) => ( v === 'middle' ? 'center' : v );
const fromToolbar = ( v ) => ( v === 'center' ? 'middle' : v || 'top' );

export default function Edit( { attributes, setAttributes, clientId } ) {
    const { width, valign } = attributes;

    const hasInnerBlocks = useSelect(
        ( select ) => select( 'core/block-editor' ).getBlocks( clientId ).length > 0,
        [ clientId ]
    );
    const blockProps = useBlockProps();

    return (
        <>
            <BlockControls>
                <BlockVerticalAlignmentToolbar
                    value={ toToolbar( valign ) }
                    onChange={ ( v ) => setAttributes( { valign: fromToolbar( v ) } ) }
                />
            </BlockControls>
            <InspectorControls>
                <PanelBody title={ PANELS.size } initialOpen={ true }>
                    <LengthControl
                        label={ __( 'Width', 'bananamail' ) }
                        value={ width }
                        onChange={ ( v ) => setAttributes( { width: v } ) }
                    />
                </PanelBody>
                <PanelBody title={ PANELS.color } initialOpen={ false }>
                    <ColorControls attributes={ attributes } setAttributes={ setAttributes } text={ false } />
                </PanelBody>
                <PanelBody title={ PANELS.spacing } initialOpen={ false }>
                    <SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
            </InspectorControls>

            <td { ...blockProps } valign={ valign } style={ attributesToStyles( attributes, 'column', 'object' ) }>
                { ! hasInnerBlocks && (
                    <span style={ { fontSize: '12px', color: '#666' } }>
                        { __( 'Empty Column — add content blocks', 'bananamail' ) }
                    </span>
                ) }
                <InnerBlocks
                    allowedBlocks={ [ 'bananamail/heading', 'bananamail/paragraph', 'bananamail/image', 'bananamail/button' ] }
                />
            </td>
        </>
    );
}

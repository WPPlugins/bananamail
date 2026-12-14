import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, InnerBlocks } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import attributesToStyles from '../attributesToStyles';
import { PANELS, RANGES } from '../shared/constants';
import { ColorControls, PxRangeControl } from '../shared/controls';

export default function Edit( { attributes, setAttributes, clientId } ) {
    const { backgroundColor, height } = attributes;

    const hasInnerBlocks = useSelect(
        ( select ) => select( 'core/block-editor' ).getBlocks( clientId ).length > 0,
        [ clientId ]
    );
    const blockProps = useBlockProps();

    return (
        <>
            <InspectorControls>
                <PanelBody title={ PANELS.size } initialOpen={ true }>
                    <PxRangeControl
                        label={ __( 'Height (px)', 'bananamail' ) }
                        value={ height }
                        onChange={ ( v ) => setAttributes( { height: v || undefined } ) }
                        range={ RANGES.height }
                        help={ __( '0 means automatic height.', 'bananamail' ) }
                    />
                </PanelBody>
                <PanelBody title={ PANELS.color } initialOpen={ false }>
                    <ColorControls attributes={ attributes } setAttributes={ setAttributes } text={ false } />
                </PanelBody>
            </InspectorControls>

            <tr
                { ...blockProps }
                role="presentation"
                height={ height || undefined }
                style={ attributesToStyles( { backgroundColor, height }, 'row', 'object' ) }
            >
                { ! hasInnerBlocks && (
                    <td style={ { textAlign: 'center', color: '#666', fontSize: '13px', padding: '8px 0' } }>
                        { __( 'Empty Row — add Column blocks here', 'bananamail' ) }
                    </td>
                ) }
                <InnerBlocks
                    allowedBlocks={ [ 'bananamail/column' ] }
                    templateLock={ false }
                    renderAppender={ () => <InnerBlocks.ButtonBlockAppender /> }
                />
            </tr>
        </>
    );
}

import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    BlockControls,
    BlockAlignmentToolbar,
    InnerBlocks,
    MediaUpload,
    MediaUploadCheck,
} from '@wordpress/block-editor';
import { PanelBody, Button, BaseControl, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useInstanceId } from '@wordpress/compose';
import attributesToStyles from '../attributesToStyles';
import { PANELS } from '../shared/constants';
import { ColorControls, LengthControl, SpacingControls } from '../shared/controls';
import { sectionStyleAttributes } from './save';

export default function Edit( { attributes, setAttributes, clientId } ) {
    const { backgroundColor, backgroundImage, width, align } = attributes;

    const hasInnerBlocks = useSelect(
        ( select ) => select( 'core/block-editor' ).getBlocks( clientId ).length > 0,
        [ clientId ]
    );
    const blockProps = useBlockProps();
    const bgImageId = useInstanceId( Edit, 'bananamail-section-bg-image' );

    return (
        <>
            <BlockControls>
                <BlockAlignmentToolbar
                    value={ align }
                    controls={ [ 'left', 'center', 'right' ] }
                    onChange={ ( v ) => setAttributes( { align: v || 'left' } ) }
                />
            </BlockControls>
            <InspectorControls>
                <PanelBody title={ PANELS.size } initialOpen={ true }>
                    <LengthControl
                        label={ __( 'Width', 'bananamail' ) }
                        value={ width }
                        onChange={ ( v ) => setAttributes( { width: v } ) }
                        help={ __( 'A number is px; 600 is the standard email width. You can also use a percentage (e.g. 100%).', 'bananamail' ) }
                    />
                </PanelBody>
                <PanelBody title={ PANELS.color } initialOpen={ false }>
                    <ColorControls attributes={ attributes } setAttributes={ setAttributes } text={ false } />
                    <BaseControl
                        id={ bgImageId }
                        label={ __( 'Background image', 'bananamail' ) }
                        help={ __( 'Optional. The background color is kept as a fallback.', 'bananamail' ) }
                        __nextHasNoMarginBottom
                    >
                        <MediaUploadCheck>
                            <MediaUpload
                                onSelect={ ( media ) => setAttributes( { backgroundImage: media.url } ) }
                                allowedTypes={ [ 'image' ] }
                                render={ ( { open } ) => (
                                    <div style={ { marginBottom: 8 } }>
                                        <Button variant="secondary" onClick={ open }>
                                            { backgroundImage ? __( 'Replace image', 'bananamail' ) : __( 'Select image', 'bananamail' ) }
                                        </Button>
                                        { backgroundImage && (
                                            <Button variant="link" onClick={ () => setAttributes( { backgroundImage: '' } ) }>
                                                { __( 'Remove', 'bananamail' ) }
                                            </Button>
                                        ) }
                                    </div>
                                ) }
                            />
                        </MediaUploadCheck>
                        <TextControl
                            __nextHasNoMarginBottom
                            __next40pxDefaultSize
                            label={ __( 'Or paste image URL', 'bananamail' ) }
                            value={ backgroundImage }
                            onChange={ ( v ) => setAttributes( { backgroundImage: v } ) }
                        />
                    </BaseControl>
                </PanelBody>
                <PanelBody title={ PANELS.spacing } initialOpen={ false }>
                    <SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
            </InspectorControls>

            <table
                { ...blockProps }
                role="presentation"
                width={ width }
                border="0"
                cellPadding="0"
                cellSpacing="0"
                align={ align }
                background={ backgroundImage || undefined }
                bgcolor={ backgroundColor || undefined }
                style={ attributesToStyles( sectionStyleAttributes( attributes ), 'section', 'object' ) }
            >
                <tbody>
                    { ! hasInnerBlocks && (
                        <tr>
                            <td style={ { padding: '10px 0', textAlign: 'center', color: '#6b6b6b', fontSize: '13px' } }>
                                <strong>{ __( 'Empty Section', 'bananamail' ) }</strong>
                                <div style={ { fontSize: '12px' } }>{ __( 'Add Row blocks here to structure content.', 'bananamail' ) }</div>
                            </td>
                        </tr>
                    ) }
                    <InnerBlocks
                        allowedBlocks={ [ 'bananamail/row' ] }
                        templateLock={ false }
                        renderAppender={ InnerBlocks.ButtonBlockAppender }
                    />
                </tbody>
            </table>
        </>
    );
}

import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    MediaUpload,
    MediaUploadCheck,
    InspectorControls,
    BlockControls,
    BlockAlignmentToolbar,
} from '@wordpress/block-editor';
import { PanelBody, Button, TextareaControl } from '@wordpress/components';
import attributesToStyles from '../attributesToStyles';
import { PANELS, RANGES } from '../shared/constants';
import { PxRangeControl, BorderControls, SpacingControls } from '../shared/controls';
import { imageStyleAttributes } from './save';

export default function Edit( { attributes, setAttributes } ) {
    const { url, alt, width, height, maxWidth, align } = attributes;
    const blockProps = useBlockProps( { style: { textAlign: align } } );

    const picker = ( label, variant ) => (
        <MediaUploadCheck>
            <MediaUpload
                onSelect={ ( media ) => setAttributes( { url: media.url, alt: media.alt || alt } ) }
                allowedTypes={ [ 'image' ] }
                render={ ( { open } ) => (
                    <Button variant={ variant } onClick={ open }>
                        { label }
                    </Button>
                ) }
            />
        </MediaUploadCheck>
    );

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
                    <TextareaControl
                        __nextHasNoMarginBottom
                        label={ __( 'Alt text', 'bananamail' ) }
                        value={ alt }
                        onChange={ ( v ) => setAttributes( { alt: v } ) }
                        help={ __( 'Shown when images are blocked, and read by screen readers.', 'bananamail' ) }
                    />
                    <PxRangeControl
                        label={ __( 'Width (px)', 'bananamail' ) }
                        value={ width }
                        onChange={ ( v ) => setAttributes( { width: v } ) }
                        range={ RANGES.imageSize }
                        reset={ 300 }
                    />
                    <PxRangeControl
                        label={ __( 'Height (px)', 'bananamail' ) }
                        value={ height }
                        onChange={ ( v ) => setAttributes( { height: v || undefined } ) }
                        range={ RANGES.imageSize }
                        help={ __( '0 keeps the original proportions.', 'bananamail' ) }
                    />
                    <PxRangeControl
                        label={ __( 'Max width (px)', 'bananamail' ) }
                        value={ maxWidth }
                        onChange={ ( v ) => setAttributes( { maxWidth: v || undefined } ) }
                        range={ RANGES.imageSize }
                        help={ __( '0 means no limit.', 'bananamail' ) }
                    />
                    { url && picker( __( 'Replace image', 'bananamail' ), 'secondary' ) }
                </PanelBody>
                <PanelBody title={ PANELS.border } initialOpen={ false }>
                    <BorderControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.spacing } initialOpen={ false }>
                    <SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                { url ? (
                    <img src={ url } alt={ alt } style={ attributesToStyles( imageStyleAttributes( attributes ), 'image', 'object' ) } />
                ) : (
                    picker( __( 'Select Image', 'bananamail' ), 'primary' )
                ) }
            </div>
        </>
    );
}


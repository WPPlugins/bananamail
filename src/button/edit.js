import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    InspectorControls,
    BlockControls,
    AlignmentToolbar,
    RichText,
    URLInputButton,
} from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import attributesToStyles from '../attributesToStyles';
import { LinkWildcardControl } from '../shared/wildcards';
import { PANELS } from '../shared/constants';
import {
    LengthControl,
    TypographyControls,
    ColorControls,
    BorderControls,
    SpacingControls,
} from '../shared/controls';

export default function Edit( { attributes, setAttributes } ) {
    const { url, text, textAlign, width, target } = attributes;
    const blockProps = useBlockProps( { style: { textAlign } } );

    return (
        <>
            <BlockControls>
                <AlignmentToolbar value={ textAlign } onChange={ ( v ) => setAttributes( { textAlign: v || 'left' } ) } />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={ PANELS.size } initialOpen={ true }>
                    <LengthControl
                        label={ __( 'Width', 'bananamail' ) }
                        value={ width }
                        onChange={ ( v ) => setAttributes( { width: v } ) }
                        help={ __( 'Leave empty to fit the text. A number is px (e.g. 200); you can also use a percentage (e.g. 100%).', 'bananamail' ) }
                    />
                    <LinkWildcardControl url={ url } onChange={ ( v ) => setAttributes( { url: v } ) } />
                    <ToggleControl
                        __nextHasNoMarginBottom
                        label={ __( 'Open link in new tab', 'bananamail' ) }
                        checked={ target === '_blank' }
                        onChange={ ( on ) => setAttributes( { target: on ? '_blank' : '' } ) }
                    />
                </PanelBody>
                <PanelBody title={ PANELS.typography } initialOpen={ false }>
                    <TypographyControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.color } initialOpen={ false }>
                    <ColorControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.border } initialOpen={ false }>
                    <BorderControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.spacing } initialOpen={ false }>
                    <SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
            </InspectorControls>

            <div { ...blockProps }>
                <RichText
                    tagName="a"
                    value={ text }
                    onChange={ ( v ) => setAttributes( { text: v } ) }
                    placeholder={ __( 'Button text…', 'bananamail' ) }
                    allowedFormats={ [ 'core/bold', 'core/italic', 'bananamail/wildcard' ] }
                    style={ attributesToStyles( attributes, 'button', 'object' ) }
                />
                <URLInputButton url={ url } onChange={ ( v ) => setAttributes( { url: v } ) } />
            </div>
        </>
    );
}

import { __ } from '@wordpress/i18n';
import {
    useBlockProps,
    RichText,
    BlockControls,
    InspectorControls,
    AlignmentToolbar,
    HeadingLevelDropdown,
} from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import attributesToStyles from '../attributesToStyles';
import { PANELS } from '../shared/constants';
import { TypographyControls, ColorControls, SpacingControls } from '../shared/controls';

export default function Edit( { attributes, setAttributes } ) {
    const { content, level, textAlign } = attributes;
    const blockProps = useBlockProps( { style: attributesToStyles( attributes, 'heading', 'object' ) } );

    return (
        <>
            <BlockControls>
                <HeadingLevelDropdown value={ level } onChange={ ( v ) => setAttributes( { level: v } ) } />
                <AlignmentToolbar value={ textAlign } onChange={ ( v ) => setAttributes( { textAlign: v || 'left' } ) } />
            </BlockControls>

            <InspectorControls>
                <PanelBody title={ PANELS.typography } initialOpen={ true }>
                    <TypographyControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.color } initialOpen={ false }>
                    <ColorControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
                <PanelBody title={ PANELS.spacing } initialOpen={ false }>
                    <SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
                </PanelBody>
            </InspectorControls>

            <RichText
                { ...blockProps }
                tagName={ `h${ level }` }
                value={ content }
                onChange={ ( v ) => setAttributes( { content: v } ) }
                placeholder={ __( 'Heading text…', 'bananamail' ) }
            />
        </>
    );
}

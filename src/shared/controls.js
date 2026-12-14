/**
 * Shared inspector controls. Every block builds its settings from these so the
 * same kind of setting always has the same control, label, unit and range.
 */
import { __ } from '@wordpress/i18n';
import {
    BaseControl,
    ColorPalette,
    RangeControl,
    SelectControl,
    TextControl,
    ToggleControl,
} from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { EMAIL_COLORS, SAFE_FONTS, FONT_WEIGHTS, BORDER_STYLES, RANGES } from './constants';

/** A labelled colour picker with the shared email palette. */
export function ColorControl( { label, value, onChange } ) {
    const id = useInstanceId( ColorControl, 'bananamail-color-control' );
    return (
        <BaseControl id={ id } label={ label } __nextHasNoMarginBottom>
            <ColorPalette
                colors={ EMAIL_COLORS }
                value={ value }
                onChange={ ( color ) => onChange( color || '' ) }
            />
        </BaseControl>
    );
}

/** A px slider; clearing it resets to `reset`. */
export function PxRangeControl( { label, value, onChange, range, reset = 0, help } ) {
    return (
        <RangeControl
            __nextHasNoMarginBottom
            __next40pxDefaultSize
            label={ label }
            help={ help }
            value={ value }
            onChange={ ( v ) => onChange( v === undefined ? reset : Number( v ) ) }
            allowReset
            resetFallbackValue={ reset }
            { ...range }
        />
    );
}

/** Width or similar length: a number means px, or a percentage / auto. */
export function LengthControl( { label, value, onChange, help } ) {
    return (
        <TextControl
            __nextHasNoMarginBottom
            __next40pxDefaultSize
            label={ label }
            value={ value ?? '' }
            onChange={ ( v ) => onChange( String( v ).trim() ) }
            help={ help ?? __( 'A number is px (e.g. 600). You can also use a percentage (e.g. 100%).', 'bananamail' ) }
        />
    );
}

/** Padding on four sides, stored as paddingTop/Right/Bottom/Left numbers (px). */
export function SpacingControls( { attributes, setAttributes } ) {
    const sides = [
        [ 'paddingTop', __( 'Padding top (px)', 'bananamail' ) ],
        [ 'paddingRight', __( 'Padding right (px)', 'bananamail' ) ],
        [ 'paddingBottom', __( 'Padding bottom (px)', 'bananamail' ) ],
        [ 'paddingLeft', __( 'Padding left (px)', 'bananamail' ) ],
    ];
    return sides.map( ( [ key, label ] ) => (
        <PxRangeControl
            key={ key }
            label={ label }
            value={ attributes[ key ] }
            onChange={ ( v ) => setAttributes( { [ key ]: v } ) }
            range={ RANGES.spacing }
        />
    ) );
}

/** Text and background colour. */
export function ColorControls( { attributes, setAttributes, text = true, background = true } ) {
    return (
        <>
            { text && (
                <ColorControl
                    label={ __( 'Text color', 'bananamail' ) }
                    value={ attributes.color }
                    onChange={ ( color ) => setAttributes( { color } ) }
                />
            ) }
            { background && (
                <ColorControl
                    label={ __( 'Background color', 'bananamail' ) }
                    value={ attributes.backgroundColor }
                    onChange={ ( backgroundColor ) => setAttributes( { backgroundColor } ) }
                />
            ) }
        </>
    );
}

/**
 * Font family, size, line height, weight, italic, underline, letter spacing.
 * Attributes: fontFamily, fontSize (px), lineHeight (unitless), fontWeight
 * ('400' | '700'), fontStyle ('' | 'italic'), textDecoration ('' | 'none' |
 * 'underline'), letterSpacing (px).
 */
export function TypographyControls( { attributes, setAttributes } ) {
    const { fontFamily, fontSize, lineHeight, fontWeight, fontStyle, textDecoration, letterSpacing } = attributes;
    const fonts = SAFE_FONTS.some( ( f ) => f.value === fontFamily ) || ! fontFamily
        ? SAFE_FONTS
        : [ ...SAFE_FONTS, { label: fontFamily, value: fontFamily } ];

    return (
        <>
            <SelectControl
                __nextHasNoMarginBottom
                __next40pxDefaultSize
                label={ __( 'Font family', 'bananamail' ) }
                value={ fontFamily }
                options={ fonts }
                onChange={ ( v ) => setAttributes( { fontFamily: v } ) }
            />
            <PxRangeControl
                label={ __( 'Font size (px)', 'bananamail' ) }
                value={ fontSize }
                onChange={ ( v ) => setAttributes( { fontSize: v } ) }
                range={ RANGES.fontSize }
                reset={ 16 }
            />
            <RangeControl
                __nextHasNoMarginBottom
                __next40pxDefaultSize
                label={ __( 'Line height', 'bananamail' ) }
                help={ __( 'Multiple of the font size, e.g. 1.4', 'bananamail' ) }
                value={ lineHeight }
                onChange={ ( v ) => setAttributes( { lineHeight: v === undefined ? 1.4 : Number( v ) } ) }
                allowReset
                resetFallbackValue={ 1.4 }
                { ...RANGES.lineHeight }
            />
            <SelectControl
                __nextHasNoMarginBottom
                __next40pxDefaultSize
                label={ __( 'Font weight', 'bananamail' ) }
                value={ fontWeight }
                options={ FONT_WEIGHTS }
                onChange={ ( v ) => setAttributes( { fontWeight: v } ) }
            />
            <ToggleControl
                __nextHasNoMarginBottom
                label={ __( 'Italic', 'bananamail' ) }
                checked={ fontStyle === 'italic' }
                onChange={ ( on ) => setAttributes( { fontStyle: on ? 'italic' : '' } ) }
            />
            <ToggleControl
                __nextHasNoMarginBottom
                label={ __( 'Underline', 'bananamail' ) }
                checked={ textDecoration === 'underline' }
                onChange={ ( on ) => setAttributes( { textDecoration: on ? 'underline' : '' } ) }
            />
            <PxRangeControl
                label={ __( 'Letter spacing (px)', 'bananamail' ) }
                value={ letterSpacing }
                onChange={ ( v ) => setAttributes( { letterSpacing: v } ) }
                range={ RANGES.letterSpacing }
            />
        </>
    );
}

/** Border width, style, colour and radius. */
export function BorderControls( { attributes, setAttributes } ) {
    const { borderWidth, borderStyle, borderColor, borderRadius } = attributes;
    return (
        <>
            <PxRangeControl
                label={ __( 'Border width (px)', 'bananamail' ) }
                value={ borderWidth }
                onChange={ ( v ) => setAttributes( { borderWidth: v } ) }
                range={ RANGES.borderWidth }
            />
            <SelectControl
                __nextHasNoMarginBottom
                __next40pxDefaultSize
                label={ __( 'Border style', 'bananamail' ) }
                value={ borderStyle }
                options={ BORDER_STYLES }
                onChange={ ( v ) => setAttributes( { borderStyle: v } ) }
            />
            <ColorControl
                label={ __( 'Border color', 'bananamail' ) }
                value={ borderColor }
                onChange={ ( v ) => setAttributes( { borderColor: v } ) }
            />
            <PxRangeControl
                label={ __( 'Border radius (px)', 'bananamail' ) }
                value={ borderRadius }
                onChange={ ( v ) => setAttributes( { borderRadius: v } ) }
                range={ RANGES.borderRadius }
            />
        </>
    );
}

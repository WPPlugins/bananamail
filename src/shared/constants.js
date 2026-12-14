import { __ } from '@wordpress/i18n';

/** One palette for every colour setting (text, background, border). */
export const EMAIL_COLORS = [
    { name: __( 'White', 'bananamail' ), color: '#ffffff' },
    { name: __( 'Light gray', 'bananamail' ), color: '#f7f7f7' },
    { name: __( 'Gray', 'bananamail' ), color: '#cccccc' },
    { name: __( 'Mid gray', 'bananamail' ), color: '#666666' },
    { name: __( 'Dark gray', 'bananamail' ), color: '#333333' },
    { name: __( 'Near black', 'bananamail' ), color: '#222222' },
    { name: __( 'Black', 'bananamail' ), color: '#000000' },
    { name: __( 'Blue', 'bananamail' ), color: '#0073aa' },
    { name: __( 'Red', 'bananamail' ), color: '#d63638' },
];

/** Fonts that render the same in all major email clients. */
export const SAFE_FONTS = [
    { label: 'Arial', value: 'Arial, Helvetica, sans-serif' },
    { label: 'Georgia', value: 'Georgia, Times, serif' },
    { label: 'Tahoma', value: 'Tahoma, Verdana, sans-serif' },
    { label: 'Times New Roman', value: '"Times New Roman", Times, serif' },
    { label: 'Trebuchet MS', value: '"Trebuchet MS", Arial, sans-serif' },
    { label: 'Verdana', value: 'Verdana, Geneva, sans-serif' },
    { label: 'Courier New', value: '"Courier New", Courier, monospace' },
];

export const FONT_WEIGHTS = [
    { label: __( 'Normal', 'bananamail' ), value: '400' },
    { label: __( 'Bold', 'bananamail' ), value: '700' },
];

export const BORDER_STYLES = [
    { label: __( 'Solid', 'bananamail' ), value: 'solid' },
    { label: __( 'Dashed', 'bananamail' ), value: 'dashed' },
    { label: __( 'Dotted', 'bananamail' ), value: 'dotted' },
];

/** Ranges used by every control of the same kind. */
export const RANGES = {
    spacing: { min: 0, max: 100, step: 1 },
    fontSize: { min: 10, max: 64, step: 1 },
    lineHeight: { min: 1, max: 2.5, step: 0.05 },
    letterSpacing: { min: -2, max: 10, step: 0.5 },
    borderWidth: { min: 0, max: 10, step: 1 },
    borderRadius: { min: 0, max: 50, step: 1 },
    height: { min: 0, max: 1000, step: 1 },
    imageSize: { min: 0, max: 800, step: 1 },
};

/** Panel titles, always in this order: Size, Typography, Color, Border, Spacing. */
export const PANELS = {
    size: __( 'Size', 'bananamail' ),
    typography: __( 'Typography', 'bananamail' ),
    color: __( 'Color', 'bananamail' ),
    border: __( 'Border', 'bananamail' ),
    spacing: __( 'Spacing', 'bananamail' ),
};

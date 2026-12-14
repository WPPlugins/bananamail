/**
 * Turns block attributes into inline CSS for email output.
 *
 * Conventions (shared by every block):
 * - Lengths are stored as numbers in px; the unit is added here. A string
 *   that is only digits ("600") is treated as px, anything else ("100%",
 *   "auto") is written as is.
 * - lineHeight is unitless (a multiple of the font size).
 * - Empty values (undefined, null, '') are skipped, never written as `prop: ;`.
 *
 * @param {Object} attrs  Block attributes (or a subset of them).
 * @param {string} block  Block slug, kept for block-specific rules.
 * @param {string} format 'css' returns a style string for save(),
 *                        'object' returns a camelCase object for the editor.
 */
export default function attributesToStyles( attrs, block, format = 'object' ) {
    const rules = [];
    const add = ( prop, value ) => {
        if ( ! isEmpty( value ) ) {
            rules.push( [ prop, String( value ) ] );
        }
    };

    // Spacing
    add( 'padding-top', toLength( attrs.paddingTop ) );
    add( 'padding-right', toLength( attrs.paddingRight ) );
    add( 'padding-bottom', toLength( attrs.paddingBottom ) );
    add( 'padding-left', toLength( attrs.paddingLeft ) );

    // Size
    add( 'width', toLength( attrs.width ) );
    add( 'max-width', toLength( attrs.maxWidth ) );
    add( 'height', toLength( attrs.height ) );
    add( 'display', attrs.display );
    add( 'vertical-align', attrs.valign );

    // Color
    add( 'background-color', attrs.backgroundColor );
    add( 'color', attrs.color );

    // Border: only when there is a visible width.
    if ( Number( attrs.borderWidth ) > 0 ) {
        add(
            'border',
            `${ toLength( attrs.borderWidth ) } ${ attrs.borderStyle || 'solid' } ${ attrs.borderColor || 'currentColor' }`
        );
    }
    add( 'border-radius', toLength( attrs.borderRadius ) );

    // Typography
    add( 'font-family', attrs.fontFamily );
    add( 'font-size', toLength( attrs.fontSize ) );
    add( 'line-height', attrs.lineHeight );
    add( 'font-weight', attrs.fontWeight );
    add( 'font-style', attrs.fontStyle );
    add( 'text-decoration', attrs.textDecoration );
    add( 'letter-spacing', toLength( attrs.letterSpacing ) );
    add( 'text-align', attrs.textAlign );

    // Explicit margin reset keeps Outlook and Gmail from adding their own;
    // a centred block is centred with auto side margins.
    add( 'margin', attrs.align === 'center' ? '0 auto' : '0' );

    if ( format === 'css' ) {
        return rules.map( ( [ prop, value ] ) => `${ prop }:${ value }` ).join( ';' );
    }

    const style = {};
    for ( const [ prop, value ] of rules ) {
        style[ prop.replace( /-([a-z])/g, ( m, c ) => c.toUpperCase() ) ] = value;
    }
    return style;
}

function isEmpty( value ) {
    return value === undefined || value === null || value === '';
}

export function toLength( value ) {
    if ( isEmpty( value ) ) {
        return undefined;
    }
    if ( typeof value === 'number' ) {
        return `${ value }px`;
    }
    const str = String( value ).trim();
    return /^-?\d+(\.\d+)?$/.test( str ) ? `${ str }px` : str;
}

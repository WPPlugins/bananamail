import { useBlockProps } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    const { url, alt, width, height, align } = attributes;

    if ( ! url ) {
        return null;
    }

    return (
        <div { ...useBlockProps.save( { style: { textAlign: align } } ) }>
            <img
                src={ url }
                alt={ alt }
                width={ width || undefined }
                height={ height || undefined }
                style={ attributesToStyles( imageStyleAttributes( attributes ), 'image', 'css' ) }
            />
        </div>
    );
}

/** Image styles: everything except `align`, which the wrapper's text-align handles. */
export function imageStyleAttributes( { align, ...rest } ) {
    return rest;
}

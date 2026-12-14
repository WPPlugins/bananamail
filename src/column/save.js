import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    const { width, valign, backgroundColor } = attributes;

    return (
        <td
            { ...useBlockProps.save() }
            width={ width || undefined }
            valign={ valign }
            bgcolor={ backgroundColor || undefined }
            style={ attributesToStyles( attributes, 'column', 'css' ) }
        >
            <InnerBlocks.Content />
        </td>
    );
}

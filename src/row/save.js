import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    const { backgroundColor, height } = attributes;

    return (
        <tr
            { ...useBlockProps.save() }
            role="presentation"
            height={ height || undefined }
            bgcolor={ backgroundColor || undefined }
            style={ attributesToStyles( { backgroundColor, height }, 'row', 'css' ) }
        >
            <InnerBlocks.Content />
        </tr>
    );
}

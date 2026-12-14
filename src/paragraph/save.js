import { useBlockProps, RichText } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    return (
        <RichText.Content
            { ...useBlockProps.save() }
            tagName="p"
            value={ attributes.content }
            style={ attributesToStyles( attributes, 'paragraph', 'css' ) }
        />
    );
}

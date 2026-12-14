import { useBlockProps, RichText } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    const { url, text, textAlign, target, rel } = attributes;

    return (
        <div { ...useBlockProps.save( { style: { textAlign } } ) }>
            <RichText.Content
                tagName="a"
                value={ text }
                href={ url || undefined }
                target={ target || undefined }
                rel={ target ? rel : undefined }
                style={ attributesToStyles( attributes, 'button', 'css' ) }
            />
        </div>
    );
}

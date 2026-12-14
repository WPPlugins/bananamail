import { useBlockProps, RichText } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

export default function save( { attributes } ) {
    const { content, level } = attributes;

    return (
        <RichText.Content
            { ...useBlockProps.save() }
            tagName={ `h${ level }` }
            value={ content }
            style={ attributesToStyles( attributes, 'heading', 'css' ) }
        />
    );
}

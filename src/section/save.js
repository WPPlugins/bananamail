import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import attributesToStyles from '../attributesToStyles';

/** The attributes that become inline CSS on the section table. */
export function sectionStyleAttributes( { paddingTop, paddingRight, paddingBottom, paddingLeft, backgroundColor, align } ) {
    return { paddingTop, paddingRight, paddingBottom, paddingLeft, backgroundColor, align };
}

export default function save( { attributes } ) {
    const { backgroundColor, backgroundImage, width, align } = attributes;

    return (
        <table
            { ...useBlockProps.save() }
            role="presentation"
            width={ width }
            border="0"
            cellPadding="0"
            cellSpacing="0"
            align={ align }
            background={ backgroundImage || undefined }
            bgcolor={ backgroundColor || undefined }
            style={ attributesToStyles( sectionStyleAttributes( attributes ), 'section', 'css' ) }
        >
            <tbody>
                <InnerBlocks.Content />
            </tbody>
        </table>
    );
}

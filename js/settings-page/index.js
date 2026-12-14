import { createRoot } from '@wordpress/element';
import Settings from './Settings';

const root = document.getElementById( 'banana-mail-settings' );
if ( root ) {
	createRoot( root ).render( <Settings /> );
}

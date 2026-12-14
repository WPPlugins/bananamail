import { useState, useEffect } from '@wordpress/element';
import Sidebar from './components/Sidebar';
import Dashboard from './pages/Dashboard';
import Help from './pages/Help';
import './settings.scss';

const SCREENS = [ 'welcome', 'help' ];

/** The open screen lives in the URL (&tab=help) so a link can open Help directly. */
function readTab() {
	const tab = new URLSearchParams( window.location.search ).get( 'tab' );
	return SCREENS.includes( tab ) ? tab : 'welcome';
}

function Settings() {
	const [ screen, setScreen ] = useState( readTab );

	useEffect( () => {
		const url = new URL( window.location.href );
		if ( screen === 'welcome' ) {
			url.searchParams.delete( 'tab' );
		} else {
			url.searchParams.set( 'tab', screen );
		}
		window.history.replaceState( null, '', url );
		window.scrollTo( 0, 0 );
	}, [ screen ] );

	return (
		<div className="bm-settings">
			<Sidebar screen={ screen } onChange={ setScreen } />
			<main className="bm-settings__main">
				{ screen === 'welcome' && <Dashboard openHelp={ () => setScreen( 'help' ) } /> }
				{ screen === 'help' && <Help /> }
			</main>
		</div>
	);
}

export default Settings;

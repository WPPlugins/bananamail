import { __ } from '@wordpress/i18n';
import { Dashicon } from '@wordpress/components';
import { Icon, home, help } from '@wordpress/icons';
import { links } from '../data';

const ITEMS = [
	{ id: 'welcome', icon: home, label: __( 'Welcome', 'bananamail' ) },
	{ id: 'help', icon: help, label: __( 'Help', 'bananamail' ) },
];

const DESCRIPTIONS = {
	welcome: __( 'Design the emails your site sends with blocks, and see which emails already use your templates.', 'bananamail' ),
	help: __( 'How templates, email purposes, wildcards and subjects work, with a reference for every email.', 'bananamail' ),
};

function Sidebar( { screen, onChange } ) {
	return (
		<nav className="bm-sidebar" aria-label={ __( 'BananaMail', 'bananamail' ) }>
			<a className="bm-sidebar__back" href={ links.dashboard }>
				<Dashicon icon="wordpress" /> { __( 'Back to Dashboard', 'bananamail' ) }
			</a>
			<h1 className="bm-sidebar__title">{ __( 'BananaMail', 'bananamail' ) }</h1>
			<p className="bm-sidebar__description">{ DESCRIPTIONS[ screen ] }</p>
			<ul className="bm-sidebar__menu">
				{ ITEMS.map( ( item ) => (
					<li key={ item.id }>
						<button
							type="button"
							className={ screen === item.id ? 'is-active' : '' }
							aria-current={ screen === item.id ? 'page' : undefined }
							onClick={ () => onChange( item.id ) }
						>
							<Icon icon={ item.icon } /> { item.label }
						</button>
					</li>
				) ) }
				<li>
					<a href={ links.templates }>
						<Dashicon icon="email" /> { __( 'Email templates', 'bananamail' ) }
					</a>
				</li>
			</ul>
		</nav>
	);
}

export default Sidebar;

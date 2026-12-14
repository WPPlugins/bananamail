import { __, sprintf } from '@wordpress/i18n';
import { Button } from '@wordpress/components';
import { links, purposes, groupPurposes, isWooPurpose, hasWooCommerce } from '../data';

/** Per group: how many emails have a published template, with links to them. */
function Coverage() {
	const visible = purposes.filter( ( p ) => hasWooCommerce || ! isWooPurpose( p ) );
	const done = visible.filter( ( p ) => p.template ).length;

	return (
		<section className="bm-card bm-coverage">
			<header className="bm-card__header">
				<h2>{ __( 'Your emails', 'bananamail' ) }</h2>
				<p>
					{ sprintf(
						/* translators: 1: emails with a template, 2: all emails */
						__( '%1$d of %2$d emails use a BananaMail template. The rest are sent as WordPress sends them.', 'bananamail' ),
						done,
						visible.length
					) }
				</p>
			</header>
			{ groupPurposes( visible ).map( ( [ group, list ] ) => (
				<details key={ group } className="bm-coverage__group">
					<summary>
						<span>{ group }</span>
						<span className="bm-coverage__count">
							{ list.filter( ( p ) => p.template ).length } / { list.length }
						</span>
					</summary>
					<ul>
						{ list.map( ( p ) => (
							<li key={ p.key }>
								<span className="bm-coverage__label">
									{ p.label }
									{ p.recipient && <small>{ p.recipient }</small> }
								</span>
								{ p.template ? (
									<a className="bm-status is-on" href={ p.template.edit }>
										{ p.template.title }
									</a>
								) : (
									<span className="bm-status">{ __( 'WordPress default', 'bananamail' ) }</span>
								) }
							</li>
						) ) }
					</ul>
				</details>
			) ) }
		</section>
	);
}

function Dashboard( { openHelp } ) {
	return (
		<div className="bm-page">
			<div className="bm-hero">
				<h1>{ __( 'Design the emails your site sends, with blocks', 'bananamail' ) }</h1>
				<p>
					{ __( 'Build a template from email-safe blocks, choose which email it replaces, and BananaMail sends your design instead of the plain-text email. Emails without a template are left alone.', 'bananamail' ) }
				</p>
				<div className="bm-hero__actions">
					<Button variant="primary" href={ links.newTemplate }>
						{ __( 'Create a template', 'bananamail' ) }
					</Button>
					<Button variant="secondary" href={ links.templates }>
						{ __( 'All templates', 'bananamail' ) }
					</Button>
					<Button variant="tertiary" onClick={ openHelp }>
						{ __( 'Read the help', 'bananamail' ) }
					</Button>
				</div>
			</div>

			<ol className="bm-steps">
				<li>
					<h3>{ __( 'Design', 'bananamail' ) }</h3>
					<p>{ __( 'Add a template and lay it out with Section, Row and Column, then add Heading, Paragraph, Image and Button blocks.', 'bananamail' ) }</p>
				</li>
				<li>
					<h3>{ __( 'Choose the email', 'bananamail' ) }</h3>
					<p>{ __( 'In the Email Purpose box, pick the email the template replaces, such as Password reset request, and set a subject if you like.', 'bananamail' ) }</p>
				</li>
				<li>
					<h3>{ __( 'Personalise', 'bananamail' ) }</h3>
					<p>{ __( 'Insert wildcards like {{user_displayname}} or {{reset_link}}. They are filled in when the email is sent.', 'bananamail' ) }</p>
				</li>
				<li>
					<h3>{ __( 'Publish', 'bananamail' ) }</h3>
					<p>{ __( 'The next time that email is sent, it uses your design. Unpublish the template to go back to the default.', 'bananamail' ) }</p>
				</li>
			</ol>

			<Coverage />
		</div>
	);
}

export default Dashboard;

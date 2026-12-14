/**
 * The Help articles. Each one: id (anchor), section (sidebar heading), title, body.
 * Lists of emails and wildcards come from the purpose registry, so they match this site.
 */
import { __ } from '@wordpress/i18n';
import { links, isWooPurpose, isNetworkPurpose } from '../../data';
import Wildcard from './Wildcard';
import { CommonWildcards, EmailReference, ReferenceNotes, counts } from './EmailReference';

const START = __( 'Getting started', 'bananamail' );
const DESIGN = __( 'Designing emails', 'bananamail' );
const EMAILS = __( 'Emails', 'bananamail' );
const DEV = __( 'Developers', 'bananamail' );

const Code = ( { children } ) => (
	<pre className="bm-code">
		<code>{ children }</code>
	</pre>
);

const articles = [
	{
		id: 'how-it-works',
		section: START,
		title: __( 'How BananaMail works', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'WordPress, WooCommerce and other plugins send plain emails: password resets, new account welcomes, order confirmations and many more. BananaMail lets you replace any of them with a design you build in the block editor.', 'bananamail' ) }</p>
				<ul>
					<li>{ __( 'A template is a design plus an Email Purpose: the one email it replaces.', 'bananamail' ) }</li>
					<li>{ __( 'Every email has its own template. There is no catch-all template, so an email without a template is sent exactly as before.', 'bananamail' ) }</li>
					<li>{ __( 'When the email is sent, BananaMail fills the wildcards in your design with real values (the user’s name, the reset link, the order total) and sends it as HTML through wp_mail().', 'bananamail' ) }</li>
					<li>{ __( 'BananaMail does not send email itself and does not contact any outside service. Delivery still goes through your site and any SMTP plugin you use.', 'bananamail' ) }</li>
				</ul>
				<p>{ __( 'Only administrators can see this screen and create or edit templates, because templates change emails such as password resets.', 'bananamail' ) }</p>
			</>
		),
	},
	{
		id: 'first-template',
		section: START,
		title: __( 'Create your first template', 'bananamail' ),
		body: () => (
			<>
				<ol>
					<li>
						{ __( 'Go to Bmail > Add New Template.', 'bananamail' ) }{ ' ' }
						<a href={ links.newTemplate }>{ __( 'Open it now', 'bananamail' ) }</a>
					</li>
					<li>{ __( 'Give the template a title. Only you see it; it is not the email subject.', 'bananamail' ) }</li>
					<li>{ __( 'Add a Section block, then Rows and Columns inside it, and put your Heading, Paragraph, Image and Button blocks in the columns. You can also start from one of the BananaMail patterns in the block inserter.', 'bananamail' ) }</li>
					<li>{ __( 'In the Email Purpose box beside the editor, choose the email this template replaces. The box then shows who receives that email, when it is sent and which wildcards it offers.', 'bananamail' ) }</li>
					<li>{ __( 'Optionally type a subject. Leave it empty to keep the subject WordPress uses.', 'bananamail' ) }</li>
					<li>{ __( 'Add wildcards with the Insert wildcard button in the block toolbar.', 'bananamail' ) }</li>
					<li>{ __( 'Publish. The next time that email is sent, it uses your design.', 'bananamail' ) }</li>
				</ol>
				<p>
					{ __( 'To test, trigger the email yourself. For example, choose Password reset request, publish, then use “Lost your password?” on the login screen with your own account.', 'bananamail' ) }
				</p>
			</>
		),
	},
	{
		id: 'blocks',
		section: DESIGN,
		title: __( 'Email-safe blocks', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'Email clients such as Outlook and Gmail ignore most modern CSS, so BananaMail templates use their own blocks. They output table-based HTML with inline styles, which email clients display reliably.', 'bananamail' ) }</p>
				<table className="bm-table">
					<thead>
						<tr>
							<th>{ __( 'Block', 'bananamail' ) }</th>
							<th>{ __( 'Use it for', 'bananamail' ) }</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>{ __( 'Section', 'bananamail' ) }</strong></td>
							<td>{ __( 'The outer container of a part of the email, such as the header, body or footer. Sets the content width, alignment, background colour or image, and padding.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Row', 'bananamail' ) }</strong></td>
							<td>{ __( 'A horizontal line inside a Section that holds Columns. Sets the background colour and height.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Column', 'bananamail' ) }</strong></td>
							<td>{ __( 'A cell inside a Row that holds content blocks. Sets the width, vertical alignment, background colour and padding.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Heading', 'bananamail' ) }</strong></td>
							<td>{ __( 'Titles, H1 to H6.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Paragraph', 'bananamail' ) }</strong></td>
							<td>{ __( 'Body text.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Image', 'bananamail' ) }</strong></td>
							<td>{ __( 'Logos and pictures, with alignment, size and border settings. Always add alt text: many email clients block images until the reader allows them.', 'bananamail' ) }</td>
						</tr>
						<tr>
							<td><strong>{ __( 'Button', 'bananamail' ) }</strong></td>
							<td>{ __( 'A link styled as a button. Its “Link to” setting can point at a link wildcard such as {{reset_link}}.', 'bananamail' ) }</td>
						</tr>
					</tbody>
				</table>
				<p>{ __( 'The structure is always Section > Row > Column > content. For two columns side by side, add two Columns to one Row.', 'bananamail' ) }</p>
			</>
		),
	},
	{
		id: 'block-settings',
		section: DESIGN,
		title: __( 'Block settings', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'Select a block and open the Settings sidebar. Every block uses the same panels, with the same controls and units, so a setting works the same way everywhere:', 'bananamail' ) }</p>
				<ul>
					<li><strong>{ __( 'Size', 'bananamail' ) }</strong>{ ' ' }{ __( 'Width, height and alignment.', 'bananamail' ) }</li>
					<li><strong>{ __( 'Typography', 'bananamail' ) }</strong>{ ' ' }{ __( 'Font family, size (px), line height, weight, italic, underline and letter spacing. The font list only has fonts that are installed on almost every device, such as Arial, Georgia and Verdana, because email clients cannot load web fonts reliably.', 'bananamail' ) }</li>
					<li><strong>{ __( 'Color', 'bananamail' ) }</strong>{ ' ' }{ __( 'Text and background colours.', 'bananamail' ) }</li>
					<li><strong>{ __( 'Border', 'bananamail' ) }</strong>{ ' ' }{ __( 'Width, style, colour and radius (Image and Button).', 'bananamail' ) }</li>
					<li><strong>{ __( 'Spacing', 'bananamail' ) }</strong>{ ' ' }{ __( 'Padding on each side, in pixels.', 'bananamail' ) }</li>
				</ul>
				<h3>{ __( 'Design tips', 'bananamail' ) }</h3>
				<ul>
					<li>{ __( 'Keep the content around 600px wide. That is what most email clients show comfortably.', 'bananamail' ) }</li>
					<li>{ __( 'Use padding rather than empty paragraphs for space.', 'bananamail' ) }</li>
					<li>{ __( 'Put important information in text, not in images.', 'bananamail' ) }</li>
					<li>{ __( 'Use full URLs for images (the Media Library does this for you) so they load outside your site.', 'bananamail' ) }</li>
				</ul>
			</>
		),
	},
	{
		id: 'purposes',
		section: EMAILS,
		title: __( 'Email purposes', 'bananamail' ),
		body: () => {
			const c = counts();
			return (
				<>
					<p>{ __( 'The Email Purpose box decides which email a template replaces. The emails are grouped the way you would look for them:', 'bananamail' ) }</p>
					<ul>
						<li>{ __( 'WordPress: user accounts, site administration, comments, privacy requests, and updates and errors.', 'bananamail' ) } <span className="bm-muted">({ c.core })</span></li>
						<li>{ __( 'Multisite network: signups, welcome emails, new sites, network admin email changes, site deletion and invitations. Listed on multisite networks only.', 'bananamail' ) } { c.network > 0 && <span className="bm-muted">({ c.network })</span> }</li>
						<li>{ __( 'WooCommerce: every WooCommerce email, plus emails that other WooCommerce extensions register.', 'bananamail' ) } <span className="bm-muted">({ c.woo })</span></li>
					</ul>
					<h3>{ __( 'Which template is used', 'bananamail' ) }</h3>
					<ul>
						<li>{ __( 'Only published templates are used. Drafts are safe to work on.', 'bananamail' ) }</li>
						<li>{ __( 'If two published templates have the same purpose, the one modified most recently is used.', 'bananamail' ) }</li>
						<li>{ __( 'To go back to the default email, unpublish or delete the template, or clear its Email Purpose.', 'bananamail' ) }</li>
					</ul>
					<p>{ __( 'The Welcome screen shows which emails already use a template.', 'bananamail' ) }</p>
				</>
			);
		},
	},
	{
		id: 'subjects',
		section: EMAILS,
		title: __( 'Email subjects', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'Each template has an optional Email subject field in the Email Purpose box.', 'bananamail' ) }</p>
				<ul>
					<li>{ __( 'Empty: the email keeps the subject WordPress or the plugin gives it.', 'bananamail' ) }</li>
					<li>{ __( 'Filled in: your subject is used instead. Wildcards work here too, as plain text.', 'bananamail' ) }</li>
				</ul>
				<p>
					{ __( 'To add to the original subject rather than replace it, use', 'bananamail' ) } <Wildcard name="email_subject" />{ ', ' }
					{ __( 'for example:', 'bananamail' ) }
				</p>
				<Code>{ '[{{site_name}}] {{email_subject}}' }</Code>
			</>
		),
	},
	{
		id: 'wildcards',
		section: EMAILS,
		title: __( 'Wildcards', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'A wildcard is a name in double curly brackets, such as {{user_displayname}}. When the email is sent, BananaMail replaces it with the value for that email.', 'bananamail' ) }</p>
				<h3>{ __( 'Adding wildcards', 'bananamail' ) }</h3>
				<ul>
					<li>{ __( 'In a Heading, Paragraph or Button, click Insert wildcard ({ }) in the block toolbar. The menu lists only the wildcards of the email chosen in Email Purpose, so choose the purpose first.', 'bananamail' ) }</li>
					<li>{ __( 'The wildcard is added as one chip. Bold, italic or a link applies to the whole chip.', 'bananamail' ) }</li>
					<li>{ __( 'For links, select the Button and use its “Link to” setting to pick a link wildcard such as {{reset_link}} or {{order_url}}.', 'bananamail' ) }</li>
					<li>{ __( 'You can also type a wildcard by hand, in any block or in the subject.', 'bananamail' ) }</li>
				</ul>
				<h3>{ __( 'Wildcards in every email', 'bananamail' ) }</h3>
				<CommonWildcards />
				<h3>{ __( 'Wrapping the original email', 'bananamail' ) }</h3>
				<p>
					<Wildcard name="email_content" />{ ' ' }
					{ __( 'inserts the text WordPress would have sent. A quick way to brand every email is a template with your logo, then {{email_content}}, then your footer.', 'bananamail' ) }
				</p>
				<h3>{ __( 'Good to know', 'bananamail' ) }</h3>
				<ul>
					<li>{ __( 'Values are made safe for email: text is escaped, links are checked, and HTML values such as an order table are cleaned.', 'bananamail' ) }</li>
					<li>{ __( 'A wildcard the email does not offer, or a misspelt one, is left empty. Check the spelling if something is missing.', 'bananamail' ) }</li>
					<li>{ __( 'Some values only exist for some emails. For example {{reset_link}} is in password emails, and {{order_total}} in WooCommerce order emails.', 'bananamail' ) }</li>
				</ul>
				<p>{ __( 'The next article lists the wildcards of each email.', 'bananamail' ) }</p>
			</>
		),
	},
	{
		id: 'reference',
		section: EMAILS,
		title: __( 'Emails and their wildcards', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'Every email BananaMail can replace on this site: who receives it, and the wildcards it offers on top of the ones every email has. Open an email to see its details.', 'bananamail' ) }</p>
				<ReferenceNotes />
				<EmailReference />
			</>
		),
	},
	{
		id: 'woocommerce',
		section: EMAILS,
		title: __( 'WooCommerce emails', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'Each WooCommerce email is its own purpose, such as New order (to the store admin), Processing order and Completed order (to the customer), Refunded order, Customer note, and the account emails. Emails that WooCommerce extensions add show up in the list too.', 'bananamail' ) }</p>
				<ul>
					<li>{ __( 'Your template replaces the whole WooCommerce email, including its header and footer. WooCommerce > Settings > Emails still decides whether an email is sent and to whom.', 'bananamail' ) }</li>
					<li>{ __( 'Order emails offer order wildcards such as {{order_number}}, {{order_date}}, {{order_total}}, {{billing_address}} and {{order_items}}, a ready-made table of the products, quantities and prices.', 'bananamail' ) }</li>
					<li>{ __( '{{email_content}} contains the email WooCommerce built, with its own styling. For a consistent look, build the email from order wildcards instead.', 'bananamail' ) }</li>
				</ul>
				<EmailReference filter={ isWooPurpose } />
			</>
		),
	},
	{
		id: 'multisite',
		section: EMAILS,
		title: __( 'Multisite networks', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'On a multisite network, BananaMail also lists the network emails: account and site signups, welcome emails, new site notices, network admin email changes, site deletion and invitations to join a site.', 'bananamail' ) }</p>
				<ul>
					<li>{ __( 'Templates belong to the site they are created on, so create a template on each site whose emails you want to change. Signup and network admin emails are usually sent from the main site, so create those templates there.', 'bananamail' ) }</li>
					<li>{ __( 'Network emails offer wildcards such as {{site_title}}, {{new_site_url}}, {{activate_link}} and {{user_role}}.', 'bananamail' ) }</li>
				</ul>
				<EmailReference filter={ isNetworkPurpose } />
			</>
		),
	},
	{
		id: 'filters',
		section: DEV,
		title: __( 'Filters for developers', 'bananamail' ),
		body: () => (
			<>
				<p>{ __( 'BananaMail is built on one list of email purposes. Every filter below changes that list or the values sent with an email.', 'bananamail' ) }</p>

				<h3><code>bananamail_placeholders</code>, <code>bananamail_placeholders_{ '{purpose}' }</code></h3>
				<p>{ __( 'Change or add wildcard values when an email is sent. Both receive the values, the purpose key and the user (or null).', 'bananamail' ) }</p>
				<Code>{ `add_filter( 'bananamail_placeholders_wp_password_reset', function ( $data, $purpose, $user ) {
    $data['support_url'] = home_url( '/support/' );
    return $data;
}, 10, 3 );` }</Code>

				<h3><code>bananamail_wildcard_groups</code>, <code>bananamail_wildcards</code></h3>
				<p>{ __( 'Make a wildcard appear in the editor’s Insert wildcard menu and in this Help. bananamail_wildcard_groups adds it to a group, so every purpose that uses the group offers it, and its type (text, url or html) sets how the value is escaped. bananamail_wildcards edits the final list per purpose; wildcards added only there are escaped by name: keys ending in _url or _link as links, the rest as text.', 'bananamail' ) }</p>
				<Code>{ `add_filter( 'bananamail_wildcards', function ( $wildcards ) {
    $wildcards['purposes']['wp_password_reset']['support_url'] = [
        'label' => __( 'Support page', 'my-plugin' ),
        'type'  => 'url',
    ];
    return $wildcards;
} );` }</Code>

				<h3><code>bananamail_purposes</code></h3>
				<p>{ __( 'Add an email from your own plugin. Give it a group, label, recipient, the filter it is sent through and a callback that returns the wildcard values. Use style “array” when the filter passes the whole email (to, subject, message, headers) and “text” when it passes only the body.', 'bananamail' ) }</p>
				<Code>{ `add_filter( 'bananamail_purposes', function ( $purposes ) {
    $purposes['myplugin_receipt'] = [
        'group'     => __( 'My Plugin', 'my-plugin' ),
        'label'     => __( 'Payment receipt', 'my-plugin' ),
        'recipient' => __( 'Customer', 'my-plugin' ),
        'trigger'   => __( 'A payment succeeds', 'my-plugin' ),
        'style'     => 'array',            // the filter passes the wp_mail() array
        'hook'      => 'myplugin_receipt_email',
        'args'      => 2,                  // arguments the filter passes
        'wildcards' => [ 'user' ],         // wildcard groups; site + email are always added
        'data'      => function ( $args ) {
            $payment = $args[1];
            return [
                'data' => [ 'amount' => $payment->amount ],
                'user' => get_userdata( $payment->user_id ) ?: null,
            ];
        },
    ];
    return $purposes;
} );` }</Code>
				<p>{ __( 'If your emails do not go through a filter, use style “custom” and call EmailEngine::get_instance()->render_for_purpose() from your own hook. It returns the HTML, or null when the purpose has no published template.', 'bananamail' ) }</p>

				<h3><code>bananamail_capability</code></h3>
				<p>{ __( 'The capability needed to see this screen and manage templates. Default: manage_options.', 'bananamail' ) }</p>
				<Code>{ `add_filter( 'bananamail_capability', function () {
    return 'edit_others_posts';
} );` }</Code>
			</>
		),
	},
	{
		id: 'troubleshooting',
		section: DEV,
		title: __( 'Troubleshooting', 'bananamail' ),
		body: () => (
			<>
				<h3>{ __( 'My email still looks like the old one', 'bananamail' ) }</h3>
				<ul>
					<li>{ __( 'Check that the template is published, not a draft, and that its Email Purpose is the email you are testing.', 'bananamail' ) }</li>
					<li>{ __( 'Check that another published template with the same purpose was not edited more recently.', 'bananamail' ) }</li>
					<li>{ __( 'Some plugins send their own emails without going through WordPress or WooCommerce. Those can only be replaced once they are added as a purpose.', 'bananamail' ) }</li>
				</ul>
				<h3>{ __( 'A wildcard comes out empty', 'bananamail' ) }</h3>
				<p>{ __( 'Check its spelling and that the email offers it: see Emails and their wildcards. A value can also be empty for a particular email, such as a first name the user never entered.', 'bananamail' ) }</p>
				<h3>{ __( 'The email is not arriving at all', 'bananamail' ) }</h3>
				<p>{ __( 'BananaMail only changes what an email looks like, not how it is delivered. Delivery problems come from the mail setup of the site; an SMTP plugin usually fixes them.', 'bananamail' ) }</p>
			</>
		),
	},
];

export default articles;

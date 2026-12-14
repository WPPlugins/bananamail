=== BananaMail ===
Contributors: imadarshakshat
Tags: email, email templates, wp_mail, woocommerce emails, html email
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Design WordPress and WooCommerce emails with blocks, then assign each template to the email it should replace.

== Description ==

BananaMail lets you design the emails your site sends using the block editor. Build a template from email-safe blocks, pick which email it is for, and BananaMail sends your design in place of the plain-text email.

Every email gets its own template. Emails without a published template are left exactly as WordPress or WooCommerce sends them.

= Email-safe blocks =

Templates use blocks built for email clients. They output table-based HTML with inline styles:

* Section, Row and Column for layout
* Heading, Paragraph, Image and Button for content

= Emails you can replace =

* **User accounts:** new account welcome, new account notice to the admin, password reset request, password changed, account email changed, confirm new account email, application password created.
* **Site administration:** confirm new site admin email, site admin email changed.
* **Comments:** new comment on your post, comment awaiting moderation, mentioned in a note.
* **Privacy requests:** confirm request, request confirmed, personal data export ready, personal data erased.
* **Updates and errors:** recovery mode, WordPress auto-update result, plugin and theme auto-update result.
* **Multisite networks:** signup activation for users and sites, welcome emails, new site created, network admin email changes, site deletion, invitations.
* **WooCommerce:** every WooCommerce email, such as new order, processing, completed, refunded, on hold, cancelled and failed orders, invoices, customer notes, new account and password reset. Emails that other WooCommerce extensions register are picked up too.

= Wildcards =

Put wildcards such as `{{site_name}}`, `{{user_displayname}}` or `{{reset_link}}` in any block or in the subject line. BananaMail fills them in when the email is sent. The editor's "Insert wildcard" menu and the Email Purpose box list the wildcards each email offers. `{{email_content}}` inserts the message WordPress would have sent, so a template can simply wrap it in your design.

= For developers =

* `bananamail_purposes`: add or change the emails BananaMail can replace.
* `bananamail_wildcards`, `bananamail_wildcard_groups`: add wildcards.
* `bananamail_placeholders` and `bananamail_placeholders_{purpose}`: change wildcard values for an email.
* `bananamail_capability`: the capability needed to manage templates (default `manage_options`).

= Privacy =

BananaMail does not collect data, track usage or contact any external service. Templates are stored as posts on your own site, and emails are sent through your site's normal `wp_mail()`.

== Installation ==

1. Upload the `bananamail` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
2. Activate BananaMail.
3. Go to **Bmail > Add New Template** and design your email.
4. In the **Email Purpose** box, choose which email the template replaces, and optionally set a subject.
5. Publish the template. The next time that email is sent, it uses your design.

== Frequently Asked Questions ==

= Who can create and edit templates? =

Only administrators (users with the `manage_options` capability). Templates replace emails such as password resets, so other roles cannot change them. Developers can change this with the `bananamail_capability` filter.

= What happens to emails without a template? =

Nothing. They are sent exactly as before.

= Can I go back to the default email? =

Yes. Unpublish or delete the template, or clear its Email Purpose.

= Does it work without WooCommerce? =

Yes. The WooCommerce emails are listed so you can prepare templates in advance, and are used once WooCommerce is active.

= Does it send email itself? =

No. BananaMail changes the content of emails your site already sends. Delivery still goes through `wp_mail()` and any SMTP plugin you use.

== Screenshots ==

1. Design an email template with email-safe blocks in the block editor.
2. Choose which email the template replaces, set its subject, and see the wildcards it offers.
3. Insert wildcards such as the user's name or the reset link from the toolbar.
4. The BananaMail screen lists every email you can replace and explains how to get started.
5. A password reset email sent with a BananaMail template.

== Source code ==

The plugin ships with its uncompiled source. The block code is in `src/` and the admin screen is in `js/settings-page/`. To build it, run `npm install`, then `npm run build` for the blocks and `npm run settings` for the admin screen. The build uses `@wordpress/scripts`.

== Changelog ==

= 1.0.0 =
* First public release.

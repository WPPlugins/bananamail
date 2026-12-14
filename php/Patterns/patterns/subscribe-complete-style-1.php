<?php
defined( 'ABSPATH' ) || exit;

return [
    'name' => 'bananamail-templates-patterns/subscribe-complete-style-1',
    'title' => __('Subscribe Complete Style 1', 'bananamail'),
    'description' => __('Ready to use complete subscribe mail template', 'bananamail'),
    'categories' => ['bananamail-templates-patterns'],
    'keywords' => [ 'subscribe', 'subscribe mail'],
    'content' => <<<'HTML'
<!-- wp:bananamail/section {"backgroundColor":"#f3e7d5"} -->
<table class="wp-block-bananamail-section" role="presentation" width="100%" border="0" cellpadding="0" cellspacing="0" align="center" bgcolor="#f3e7d5" style="padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px;background-color:#f3e7d5;margin:0 auto"><tbody><!-- wp:bananamail/row {"backgroundColor":"#f3e7d5"} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#f3e7d5" style="background-color:#f3e7d5;margin:0"><!-- wp:bananamail/column -->
<td class="wp-block-bananamail-column" valign="top" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;vertical-align:top;margin:0"><!-- wp:bananamail/image {"width":120,"paddingBottom":24} /--></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row -->

<!-- wp:bananamail/row {"backgroundColor":"#fa7371"} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#fa7371" style="background-color:#fa7371;margin:0"><!-- wp:bananamail/column {"paddingTop":24,"paddingRight":24,"paddingBottom":24,"paddingLeft":24} -->
<td class="wp-block-bananamail-column" valign="top" style="padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px;vertical-align:top;margin:0"><!-- wp:bananamail/heading {"color":"#ffffff","fontSize":28,"lineHeight":1.14} -->
<h2 class="wp-block-bananamail-heading" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#ffffff;font-family:Arial, Helvetica, sans-serif;font-size:28px;line-height:1.14;font-weight:700;letter-spacing:0px;text-align:left;margin:0">Thank you for subscribing to &lt;Company Name&gt; business newsletter</h2>
<!-- /wp:bananamail/heading --></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row -->

<!-- wp:bananamail/row {"backgroundColor":"#ffffff"} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#ffffff" style="background-color:#ffffff;margin:0"><!-- wp:bananamail/column {"paddingTop":24,"paddingRight":24,"paddingBottom":24,"paddingLeft":24} -->
<td class="wp-block-bananamail-column" valign="top" style="padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px;vertical-align:top;margin:0"><!-- wp:bananamail/paragraph -->
<p class="wp-block-bananamail-paragraph" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#222222;font-family:Arial, Helvetica, sans-serif;font-size:16px;line-height:1.4;font-weight:400;letter-spacing:0px;text-align:left;margin:0">Hello</p>
<!-- /wp:bananamail/paragraph -->

<!-- wp:bananamail/paragraph -->
<p class="wp-block-bananamail-paragraph" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#222222;font-family:Arial, Helvetica, sans-serif;font-size:16px;line-height:1.4;font-weight:400;letter-spacing:0px;text-align:left;margin:0">We are glad to have you on board.</p>
<!-- /wp:bananamail/paragraph -->

<!-- wp:bananamail/paragraph -->
<p class="wp-block-bananamail-paragraph" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#222222;font-family:Arial, Helvetica, sans-serif;font-size:16px;line-height:1.4;font-weight:400;letter-spacing:0px;text-align:left;margin:0">We are happy to welcome you to our organisation. We started out create value for the services you use on daily basis. We are glad that you have joined us on the path to something great. We thank you for the priceless belief you have put in us.</p>
<!-- /wp:bananamail/paragraph -->

<!-- wp:bananamail/paragraph -->
<p class="wp-block-bananamail-paragraph" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#222222;font-family:Arial, Helvetica, sans-serif;font-size:16px;line-height:1.4;font-weight:400;letter-spacing:0px;text-align:left;margin:0">Keep a look out for our Tuesday newsletter, where we compile all our weekly updates for you. Have a good day</p>
<!-- /wp:bananamail/paragraph --></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row -->

<!-- wp:bananamail/row {"backgroundColor":"#f3e7d5"} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#f3e7d5" style="background-color:#f3e7d5;margin:0"><!-- wp:bananamail/column {"paddingTop":48} -->
<td class="wp-block-bananamail-column" valign="top" style="padding-top:48px;padding-right:0px;padding-bottom:0px;padding-left:0px;vertical-align:top;margin:0"><!-- wp:bananamail/paragraph {"textAlign":"center","fontSize":12} -->
<p class="wp-block-bananamail-paragraph" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#222222;font-family:Arial, Helvetica, sans-serif;font-size:12px;line-height:1.4;font-weight:400;letter-spacing:0px;text-align:center;margin:0">You are receiving this email as you have signed up for our newsletters.<br>Want to change how you receive these email?<br>You can <em><a href="#">unsubscribe</a></em> or update your <a href="#">preference</a></p>
<!-- /wp:bananamail/paragraph --></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row --></tbody></table>
<!-- /wp:bananamail/section -->
HTML
];

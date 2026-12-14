<?php
defined( 'ABSPATH' ) || exit;

return [
    'name' => 'bananamail-templates-patterns/subscribe-header-style-1',
    'title' => __('Subscribe Header Style 1', 'bananamail'),
    'description' => __('Full-width header with headline', 'bananamail'),
    'categories' => ['bananamail-templates-patterns'],
    'keywords' => ['header', 'subscribe', 'hero'],
    'content' => <<<'HTML'
<!-- wp:bananamail/section {"paddingTop":0,"paddingRight":0,"paddingBottom":0,"paddingLeft":0} -->
<table class="wp-block-bananamail-section" role="presentation" width="100%" border="0" cellpadding="0" cellspacing="0" align="center" bgcolor="#ffffff" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;background-color:#ffffff;margin:0 auto"><tbody><!-- wp:bananamail/row {"backgroundColor":"#000000","height":124} -->
<tr class="wp-block-bananamail-row" role="presentation" height="124" bgcolor="#000000" style="height:124px;background-color:#000000;margin:0"><!-- wp:bananamail/column {"width":"100%","valign":"middle"} -->
<td class="wp-block-bananamail-column" width="100%" valign="middle" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;width:100%;vertical-align:middle;margin:0"><!-- wp:bananamail/image {"width":60,"height":60} /--></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row -->

<!-- wp:bananamail/row {"backgroundColor":"#000000","height":0} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#000000" style="height:0px;background-color:#000000;margin:0"><!-- wp:bananamail/column {"width":"100%","valign":"middle"} -->
<td class="wp-block-bananamail-column" width="100%" valign="middle" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;width:100%;vertical-align:middle;margin:0"><!-- wp:bananamail/heading {"textAlign":"center","color":"#ffffff","fontSize":42,"lineHeight":1.14} -->
<h2 class="wp-block-bananamail-heading" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#ffffff;font-family:Arial, Helvetica, sans-serif;font-size:42px;line-height:1.14;font-weight:700;letter-spacing:0px;text-align:center;margin:0">THANK YOU</h2>
<!-- /wp:bananamail/heading --></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row -->

<!-- wp:bananamail/row {"backgroundColor":"#000000","height":0} -->
<tr class="wp-block-bananamail-row" role="presentation" bgcolor="#000000" style="height:0px;background-color:#000000;margin:0"><!-- wp:bananamail/column {"width":"100%","valign":"middle","paddingBottom":20} -->
<td class="wp-block-bananamail-column" width="100%" valign="middle" style="padding-top:0px;padding-right:0px;padding-bottom:20px;padding-left:0px;width:100%;vertical-align:middle;margin:0"><!-- wp:bananamail/heading {"textAlign":"center","color":"#ffffff","fontSize":36,"lineHeight":1.17} -->
<h2 class="wp-block-bananamail-heading" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;color:#ffffff;font-family:Arial, Helvetica, sans-serif;font-size:36px;line-height:1.17;font-weight:700;letter-spacing:0px;text-align:center;margin:0">FOR SUBSCRIBING TO US</h2>
<!-- /wp:bananamail/heading --></td>
<!-- /wp:bananamail/column --></tr>
<!-- /wp:bananamail/row --></tbody></table>
<!-- /wp:bananamail/section -->
HTML
];

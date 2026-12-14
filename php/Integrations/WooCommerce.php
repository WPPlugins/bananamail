<?php
namespace BananaBlocks\BananaMail\Integrations;

use BananaBlocks\BananaMail\Engine\CoreEmails;
use BananaBlocks\BananaMail\Engine\EmailEngine;

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce emails. Each WooCommerce email is its own purpose "wc_{email id}", listed
 * explicitly in core_emails() with its wildcards; emails added by WooCommerce features or
 * extensions are picked up at runtime. WooCommerce builds the email as usual; just before
 * WC_Email::send() hands it to wp_mail(), the body is replaced with the template.
 */
class WooCommerce {

    /**
     * WooCommerce's own emails: id => [ label, recipient, wildcard groups, WooCommerce trigger ].
     * Listed even when WooCommerce is inactive, so templates can be prepared in advance.
     * Every email is sent through WC_Email::send(), which BananaMail hooks with
     * woocommerce_mail_callback_params; the trigger column says what makes WooCommerce send it.
     */
    private static function core_emails() {
        $admin    = __( 'Store admin', 'bananamail' );
        $customer = __( 'Customer', 'bananamail' );
        $order    = [ 'user', 'wc_store', 'wc_order' ];
        return [
            'new_order'                         => [ __( 'New order', 'bananamail' ), $admin, $order, 'Order placed (pending to processing / on-hold / completed)' ],
            'cancelled_order'                   => [ __( 'Cancelled order', 'bananamail' ), $admin, $order, 'Order status changed to cancelled' ],
            'failed_order'                      => [ __( 'Failed order', 'bananamail' ), $admin, $order, 'Order status changed to failed' ],
            'customer_on_hold_order'            => [ __( 'Order on hold', 'bananamail' ), $customer, $order, 'Order status changed to on-hold' ],
            'customer_processing_order'         => [ __( 'Processing order', 'bananamail' ), $customer, $order, 'Order status changed to processing (paid)' ],
            'customer_completed_order'          => [ __( 'Completed order', 'bananamail' ), $customer, $order, 'Order status changed to completed' ],
            'customer_refunded_order'           => [ __( 'Refunded order (full or partial)', 'bananamail' ), $customer, array_merge( $order, [ 'wc_refund' ] ), 'Order fully or partially refunded' ],
            'customer_partially_refunded_order' => [ __( 'Partially refunded order (block email editor)', 'bananamail' ), $customer, array_merge( $order, [ 'wc_refund' ] ), 'Partial refund, when WooCommerce\'s block email editor is on' ],
            'customer_cancelled_order'          => [ __( 'Order cancelled', 'bananamail' ), $customer, $order, 'Order status changed to cancelled' ],
            'customer_failed_order'             => [ __( 'Order failed', 'bananamail' ), $customer, $order, 'Order status changed to failed' ],
            'customer_invoice'                  => [ __( 'Order details / invoice', 'bananamail' ), $customer, $order, 'Sent manually from the order screen' ],
            'customer_note'                     => [ __( 'Customer note', 'bananamail' ), $customer, array_merge( $order, [ 'wc_note' ] ), 'A note to the customer is added to an order' ],
            'customer_reset_password'           => [ __( 'Reset password', 'bananamail' ), $customer, [ 'user', 'wc_store', 'wc_account' ], 'Customer asks to reset their password on My Account' ],
            'customer_new_account'              => [ __( 'New account', 'bananamail' ), $customer, [ 'user', 'wc_store', 'wc_account' ], 'Customer creates an account (checkout or My Account)' ],
            'customer_pos_completed_order'      => [ __( 'POS completed order', 'bananamail' ), $customer, $order, 'Point of Sale order completed' ],
            'customer_pos_refunded_order'       => [ __( 'POS refunded order', 'bananamail' ), $customer, array_merge( $order, [ 'wc_refund' ] ), 'Point of Sale order refunded' ],
            'admin_payment_gateway_enabled'     => [ __( 'Payment gateway enabled', 'bananamail' ), $admin, [ 'wc_store', 'wc_gateway' ], 'A payment method is turned on' ],
        ];
    }

    public static function init() {
        add_filter( 'bananamail_purposes', [ __CLASS__, 'purposes' ] );
        add_filter( 'bananamail_wildcard_groups', [ __CLASS__, 'wildcard_groups' ] );
        add_filter( 'woocommerce_mail_callback_params', [ __CLASS__, 'replace_email' ], 110, 2 );
    }

    private static function is_active() {
        return class_exists( 'WooCommerce' );
    }

    /** Emails registered at runtime (WooCommerce features and extensions), when WooCommerce is loaded. */
    private static function runtime_emails() {
        if ( ! self::is_active() || ! function_exists( 'WC' ) || ! did_action( 'woocommerce_init' ) ) {
            return [];
        }
        $mailer = WC()->mailer();
        return $mailer ? (array) $mailer->get_emails() : [];
    }

    public static function purposes( $purposes ) {
        $group = self::is_active() ? __( 'WooCommerce', 'bananamail' ) : __( 'WooCommerce (not active)', 'bananamail' );
        foreach ( self::core_emails() as $id => $d ) {
            $purposes[ 'wc_' . $id ] = self::purpose( $group, $d[0], $d[1], $d[2], $d[3] );
        }

        $other = __( 'WooCommerce: other emails', 'bananamail' );
        foreach ( self::runtime_emails() as $email ) {
            if ( empty( $email->id ) || isset( $purposes[ 'wc_' . $email->id ] ) ) {
                continue;
            }
            $purposes[ 'wc_' . $email->id ] = self::purpose(
                $other,
                $email->get_title(),
                $email->is_customer_email() ? __( 'Customer', 'bananamail' ) : __( 'Store admin', 'bananamail' ),
                [ 'user', 'wc_store', 'wc_order' ],
                $email->get_description()
            );
        }
        return $purposes;
    }

    private static function purpose( $group, $label, $recipient, $wildcards, $trigger ) {
        return [
            'group'     => $group,
            'label'     => $label,
            'recipient' => $recipient,
            'style'     => 'custom',
            'hook'      => 'woocommerce_mail_callback_params',
            'trigger'   => $trigger,
            'args'      => 2,
            'wildcards' => $wildcards,
            'data'      => null,
        ];
    }

    public static function wildcard_groups( $groups ) {
        $groups['wc_store'] = [
            'shop_name'      => [ 'label' => __( 'Store name', 'bananamail' ) ],
            'my_account_url' => [ 'label' => __( 'My account link', 'bananamail' ), 'type' => 'url' ],
        ];
        $groups['wc_order'] = [
            'order_number'     => [ 'label' => __( 'Order number', 'bananamail' ) ],
            'order_date'       => [ 'label' => __( 'Order date', 'bananamail' ) ],
            'order_status'     => [ 'label' => __( 'Order status', 'bananamail' ) ],
            'order_total'      => [ 'label' => __( 'Order total', 'bananamail' ), 'type' => 'html' ],
            'order_items'      => [ 'label' => __( 'Order items table', 'bananamail' ), 'type' => 'html' ],
            'payment_method'   => [ 'label' => __( 'Payment method', 'bananamail' ) ],
            'shipping_method'  => [ 'label' => __( 'Shipping method', 'bananamail' ) ],
            'billing_name'     => [ 'label' => __( 'Billing name', 'bananamail' ) ],
            'billing_email'    => [ 'label' => __( 'Billing email', 'bananamail' ) ],
            'billing_phone'    => [ 'label' => __( 'Billing phone', 'bananamail' ) ],
            'billing_address'  => [ 'label' => __( 'Billing address', 'bananamail' ), 'type' => 'html' ],
            'shipping_address' => [ 'label' => __( 'Shipping address', 'bananamail' ), 'type' => 'html' ],
            'customer_note'    => [ 'label' => __( 'Note left at checkout', 'bananamail' ) ],
            'order_url'        => [ 'label' => __( 'View order link (customer)', 'bananamail' ), 'type' => 'url' ],
            'order_admin_url'  => [ 'label' => __( 'Edit order link (admin)', 'bananamail' ), 'type' => 'url' ],
            'payment_url'      => [ 'label' => __( 'Pay for order link', 'bananamail' ), 'type' => 'url' ],
        ];
        $groups['wc_refund'] = [
            'refund_amount' => [ 'label' => __( 'Refund amount', 'bananamail' ), 'type' => 'html' ],
            'refund_reason' => [ 'label' => __( 'Refund reason', 'bananamail' ) ],
            'refund_type'   => [ 'label' => __( 'Refund type (full or partial)', 'bananamail' ) ],
        ];
        $groups['wc_note'] = [
            'order_note' => [ 'label' => __( 'Note to customer', 'bananamail' ) ],
        ];
        $groups['wc_account'] = [
            'reset_link'    => [ 'label' => __( 'Set / reset password link', 'bananamail' ), 'type' => 'url' ],
            'user_password' => [ 'label' => __( 'Generated password', 'bananamail' ) ],
        ];
        $groups['wc_gateway'] = [
            'gateway_title'        => [ 'label' => __( 'Payment method name', 'bananamail' ) ],
            'gateway_settings_url' => [ 'label' => __( 'Payment method settings link', 'bananamail' ), 'type' => 'url' ],
        ];
        return $groups;
    }

    /**
     * woocommerce_mail_callback_params( [ $to, $subject, $message, $headers, $attachments ], $email )
     */
    public static function replace_email( $params, $email ) {
        if ( ! is_object( $email ) || empty( $email->id ) ) {
            return $params;
        }
        $collected = self::collect( $email );
        $html = EmailEngine::get_instance()->render_for_purpose( 'wc_' . $email->id, [ $email ], $params[2], $params[3], $collected );
        if ( null !== $html ) {
            $params[2] = $html;
            $params[3] = EmailEngine::html_headers( $params[3] );
        }
        return $params;
    }

    private static function collect( $email ) {
        $data   = [
            'shop_name'      => wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ),
            'my_account_url' => wc_get_page_permalink( 'myaccount' ),
        ];
        $user   = null;
        $object = $email->object ?? null;

        if ( $object instanceof \WC_Order ) {
            $data = array_merge( $data, self::order_data( $object ) );
            if ( $object->get_user_id() ) {
                $user = get_userdata( $object->get_user_id() ) ?: null;
            }
        } elseif ( $object instanceof \WP_User ) {
            $user = $object;
        }

        if ( ! $user && ! empty( $email->user_id ) ) {
            $user = get_userdata( (int) $email->user_id ) ?: null;
        }
        if ( $user ) {
            $data = array_merge( CoreEmails::user_data( $user ), $data );
        }

        // Customer reset password / new account emails.
        if ( ! empty( $email->reset_key ) && ! empty( $email->user_id ) ) {
            $data['reset_link'] = add_query_arg(
                [ 'key' => $email->reset_key, 'id' => $email->user_id ],
                wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) )
            );
        } elseif ( ! empty( $email->set_password_url ) ) {
            $data['reset_link'] = $email->set_password_url;
        }

        // Refunds.
        if ( ! empty( $email->refund ) && is_object( $email->refund ) ) {
            $data['refund_amount'] = wc_price( $email->refund->get_amount(), [ 'currency' => $object instanceof \WC_Order ? $object->get_currency() : '' ] );
            $data['refund_reason'] = $email->refund->get_reason();
        }
        if ( isset( $email->partial_refund ) ) {
            $data['refund_type'] = $email->partial_refund ? __( 'Partial refund', 'bananamail' ) : __( 'Full refund', 'bananamail' );
        }
        // Customer note added by the store.
        if ( ! empty( $email->customer_note ) ) {
            $data['order_note'] = $email->customer_note;
        }
        // New account with a generated password.
        if ( ! empty( $email->password_generated ) && ! empty( $email->user_pass ) ) {
            $data['user_password'] = $email->user_pass;
        }
        // Payment gateway enabled.
        if ( ! empty( $email->gateway_title ) ) {
            $data['gateway_title']        = $email->gateway_title;
            $data['gateway_settings_url'] = $email->gateway_settings_url ?? '';
        }

        return [ 'data' => $data, 'user' => $user ];
    }

    private static function order_data( \WC_Order $order ) {
        $created = $order->get_date_created();
        $name    = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
        return [
            'order_number'     => $order->get_order_number(),
            'order_date'       => $created ? wc_format_datetime( $created ) : '',
            'order_status'     => wc_get_order_status_name( $order->get_status() ),
            'order_total'      => $order->get_formatted_order_total(),
            'order_items'      => self::items_table( $order ),
            'payment_method'   => $order->get_payment_method_title(),
            'shipping_method'  => $order->get_shipping_method(),
            'billing_name'     => $name,
            'billing_email'    => $order->get_billing_email(),
            'billing_phone'    => $order->get_billing_phone(),
            'billing_address'  => (string) $order->get_formatted_billing_address(),
            'shipping_address' => (string) $order->get_formatted_shipping_address(),
            'customer_note'    => $order->get_customer_note(),
            'order_url'        => $order->get_view_order_url(),
            'order_admin_url'  => $order->get_edit_order_url(),
            'payment_url'      => $order->get_checkout_payment_url(),
            'user_email'       => $order->get_billing_email(),
            'user_firstname'   => $order->get_billing_first_name(),
            'user_lastname'    => $order->get_billing_last_name(),
            'user_displayname' => $name,
        ];
    }

    /** A simple, email-safe table of the order's items and totals. */
    private static function items_table( \WC_Order $order ) {
        $cell = 'padding:8px;border-bottom:1px solid #e5e5e5;text-align:left;';
        $rows = '';
        foreach ( $order->get_items() as $item ) {
            $rows .= '<tr><td style="' . $cell . '">' . esc_html( $item->get_name() ) . ' &times; ' . esc_html( $item->get_quantity() ) . '</td>'
                . '<td style="' . $cell . 'text-align:right;">' . wp_kses_post( $order->get_formatted_line_subtotal( $item ) ) . '</td></tr>';
        }
        foreach ( $order->get_order_item_totals() as $total ) {
            $rows .= '<tr><th style="' . $cell . '">' . wp_kses_post( $total['label'] ) . '</th>'
                . '<td style="' . $cell . 'text-align:right;">' . wp_kses_post( $total['value'] ) . '</td></tr>';
        }
        return '<table role="presentation" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;">' . $rows . '</table>';
    }
}

<?php
namespace BananaBlocks\BananaMail\Engine;

defined( 'ABSPATH' ) || exit;

/**
 * The single list of email purposes. The Email Purpose dropdown, the editor's wildcard
 * menu and EmailEngine's hooks all read from here.
 *
 * Each purpose:
 * - group, label, recipient   Shown in the Email Purpose dropdown.
 * - style    'array': the filter passes and returns the whole email (to, subject, message, headers).
 *            'text':  the filter passes and returns only the body text.
 *            'note':  no core filter; handled by EmailEngine itself.
 *            'custom': an integration hooks it and calls EmailEngine::render_for_purpose().
 * - hook, args       The core filter and how many arguments it passes.
 * - message_key      Key of the body in an 'array' email (default 'message').
 * - message_sprintf  Core runs sprintf() on the body after the filter, so % must be escaped.
 * - wildcards        Wildcard groups (see wildcard_groups()); 'site' and 'email' are always added.
 * - data             callable( array $hook_args ): [ 'data' => [...], 'user' => ?WP_User ] or false.
 * - content          Optional callable( array $hook_args ): the original text for {{email_content}}.
 *
 * Integrations add purposes with the bananamail_purposes filter.
 */
class PurposeRegistry {

    private static $purposes = null;

    public static function get_all() {
        if ( null !== self::$purposes ) {
            return self::$purposes;
        }
        $all = apply_filters( 'bananamail_purposes', CoreEmails::purposes() );
        // Integrations register late; only cache once everything has loaded.
        if ( did_action( 'wp_loaded' ) ) {
            self::$purposes = $all;
        }
        return $all;
    }

    public static function get( $key ) {
        $all = self::get_all();
        return $all[ $key ] ?? null;
    }

    /** Dropdown options: [ group => [ key => "label (recipient)" ] ]. */
    public static function get_options() {
        $options = [];
        foreach ( self::get_all() as $key => $purpose ) {
            $label = $purpose['label'];
            if ( ! empty( $purpose['recipient'] ) ) {
                /* translators: 1: email name, 2: who receives it */
                $label = sprintf( __( '%1$s (to %2$s)', 'bananamail' ), $label, strtolower( $purpose['recipient'] ) );
            }
            $options[ $purpose['group'] ][ $key ] = $label;
        }
        return $options;
    }

    /**
     * Wildcard groups: [ group => [ key => [ label, type ] ] ].
     * type: 'text' (esc_html), 'url' (esc_url), 'html' (sanitised with wp_kses_post).
     */
    public static function wildcard_groups() {
        $groups = [
            'site'    => [
                'site_name'          => [ 'label' => __( 'Site name', 'bananamail' ) ],
                'site_url'           => [ 'label' => __( 'Site URL', 'bananamail' ), 'type' => 'url' ],
                'admin_email'        => [ 'label' => __( 'Admin email', 'bananamail' ) ],
                'date'               => [ 'label' => __( 'Date', 'bananamail' ) ],
                'admin_url'          => [ 'label' => __( 'Dashboard URL', 'bananamail' ), 'type' => 'url' ],
                'login_url'          => [ 'label' => __( 'Login URL', 'bananamail' ), 'type' => 'url' ],
                'privacy_policy_url' => [ 'label' => __( 'Privacy policy URL', 'bananamail' ), 'type' => 'url' ],
            ],
            'email'   => [
                'email_subject' => [ 'label' => __( 'Original subject', 'bananamail' ) ],
                'email_content' => [ 'label' => __( 'Original email text', 'bananamail' ), 'type' => 'html' ],
            ],
            'user'    => [
                'user_name'        => [ 'label' => __( 'Username', 'bananamail' ) ],
                'user_email'       => [ 'label' => __( 'User email', 'bananamail' ) ],
                'user_displayname' => [ 'label' => __( 'Display name', 'bananamail' ) ],
                'user_firstname'   => [ 'label' => __( 'First name', 'bananamail' ) ],
                'user_lastname'    => [ 'label' => __( 'Last name', 'bananamail' ) ],
                'user_nickname'    => [ 'label' => __( 'Nickname', 'bananamail' ) ],
                'user_profile_url' => [ 'label' => __( 'Profile URL', 'bananamail' ), 'type' => 'url' ],
            ],
            'account' => [
                'reset_key'         => [ 'label' => __( 'Password key', 'bananamail' ) ],
                'reset_link'        => [ 'label' => __( 'Set / reset password link', 'bananamail' ), 'type' => 'url' ],
                'old_email'         => [ 'label' => __( 'Old email address', 'bananamail' ) ],
                'new_email'         => [ 'label' => __( 'New email address', 'bananamail' ) ],
                'confirm_link'      => [ 'label' => __( 'Confirmation link', 'bananamail' ), 'type' => 'url' ],
                'app_password_name' => [ 'label' => __( 'Application password name', 'bananamail' ) ],
            ],
            'comment' => [
                'post_title'           => [ 'label' => __( 'Post title', 'bananamail' ) ],
                'post_url'             => [ 'label' => __( 'Post URL', 'bananamail' ), 'type' => 'url' ],
                'comment_author'       => [ 'label' => __( 'Comment author', 'bananamail' ) ],
                'comment_author_email' => [ 'label' => __( 'Comment author email', 'bananamail' ) ],
                'comment_content'      => [ 'label' => __( 'Comment text', 'bananamail' ) ],
                'comment_url'          => [ 'label' => __( 'Comment link', 'bananamail' ), 'type' => 'url' ],
                'approve_link'         => [ 'label' => __( 'Approve link', 'bananamail' ), 'type' => 'url' ],
                'spam_link'            => [ 'label' => __( 'Mark as spam link', 'bananamail' ), 'type' => 'url' ],
                'trash_link'           => [ 'label' => __( 'Trash link', 'bananamail' ), 'type' => 'url' ],
                'moderation_link'      => [ 'label' => __( 'Moderation queue link', 'bananamail' ), 'type' => 'url' ],
                'moderation_count'     => [ 'label' => __( 'Comments awaiting moderation', 'bananamail' ) ],
            ],
            'privacy' => [
                'request_type'  => [ 'label' => __( 'Request type', 'bananamail' ) ],
                'request_email' => [ 'label' => __( 'Requester email', 'bananamail' ) ],
                'confirm_link'  => [ 'label' => __( 'Confirmation link', 'bananamail' ), 'type' => 'url' ],
                'download_link' => [ 'label' => __( 'Export download link', 'bananamail' ), 'type' => 'url' ],
                'link_expiry'   => [ 'label' => __( 'Download link expiry date', 'bananamail' ) ],
                'manage_url'    => [ 'label' => __( 'Manage requests URL', 'bananamail' ), 'type' => 'url' ],
            ],
            'system'  => [
                'recovery_link' => [ 'label' => __( 'Recovery mode link', 'bananamail' ), 'type' => 'url' ],
                'update_type'   => [ 'label' => __( 'Update result', 'bananamail' ) ],
                'wp_version'    => [ 'label' => __( 'WordPress version', 'bananamail' ) ],
                'updates_url'   => [ 'label' => __( 'Updates screen URL', 'bananamail' ), 'type' => 'url' ],
            ],
            'network' => [
                'site_title'    => [ 'label' => __( 'New site title', 'bananamail' ) ],
                'new_site_url'  => [ 'label' => __( 'New site URL', 'bananamail' ), 'type' => 'url' ],
                'activate_link' => [ 'label' => __( 'Activation link', 'bananamail' ), 'type' => 'url' ],
                'user_password' => [ 'label' => __( 'Password', 'bananamail' ) ],
                'user_role'     => [ 'label' => __( 'Role', 'bananamail' ) ],
                'confirm_link'  => [ 'label' => __( 'Confirmation link', 'bananamail' ), 'type' => 'url' ],
            ],
        ];
        $groups = apply_filters( 'bananamail_wildcard_groups', $groups );

        foreach ( $groups as $group => $list ) {
            foreach ( $list as $key => $def ) {
                if ( empty( $def['type'] ) ) {
                    $groups[ $group ][ $key ]['type'] = preg_match( '/_(url|link)$/', $key ) ? 'url' : 'text';
                }
            }
        }
        return $groups;
    }

    /** Wildcards for one purpose: [ key => [ label, type ] ], always including site and email. */
    public static function wildcards_for( $key ) {
        $groups  = self::wildcard_groups();
        $purpose = self::get( $key );
        $names   = array_merge( [ 'site', 'email' ], $purpose['wildcards'] ?? [] );
        $out     = [];
        foreach ( array_unique( $names ) as $name ) {
            $out += $groups[ $name ] ?? [];
        }
        return $out;
    }
}

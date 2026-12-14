<?php
namespace BananaBlocks\BananaMail\Engine;

defined( 'ABSPATH' ) || exit;

/**
 * The native WordPress emails: their purpose definitions and data collectors.
 *
 * A collector receives the core filter's arguments and returns
 * [ 'data' => [ wildcard => value ], 'user' => WP_User|null ], or false to leave the email alone.
 */
class CoreEmails {

    public static function purposes() {
        $users   = __( 'User accounts', 'bananamail' );
        $site    = __( 'Site administration', 'bananamail' );
        $comment = __( 'Comments', 'bananamail' );
        $privacy = __( 'Privacy requests', 'bananamail' );
        $system  = __( 'Updates and errors', 'bananamail' );
        $network = __( 'Multisite network', 'bananamail' );
        $c       = __CLASS__;

        $p = [
            // ---- User accounts ----
            'account_register'           => [ $users, __( 'New account welcome', 'bananamail' ), __( 'New user', 'bananamail' ), 'array', 'wp_new_user_notification_email', 3, [ 'user', 'account' ], 'account_register' ],
            'account_register_admin'     => [ $users, __( 'New account notice', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'array', 'wp_new_user_notification_email_admin', 3, [ 'user' ], 'user_and_blogname' ],
            'wp_password_reset'          => [ $users, __( 'Password reset request', 'bananamail' ), __( 'User', 'bananamail' ), 'array', 'retrieve_password_notification_email', 4, [ 'user', 'account' ], 'password_reset' ],
            'password_changed'           => [ $users, __( 'Password changed', 'bananamail' ), __( 'User', 'bananamail' ), 'array', 'password_change_email', 3, [ 'user' ], 'password_changed' ],
            'password_reset_admin'       => [ $users, __( 'Password reset completed', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'array', 'wp_password_change_notification_email', 3, [ 'user' ], 'user_and_blogname' ],
            'email_changed'              => [ $users, __( 'Account email changed', 'bananamail' ), __( 'Old address', 'bananamail' ), 'array', 'email_change_email', 3, [ 'user', 'account' ], 'email_changed' ],
            'email_change_confirm'       => [ $users, __( 'Confirm new account email', 'bananamail' ), __( 'New address', 'bananamail' ), 'text', 'new_user_email_content', 2, [ 'user', 'account' ], 'email_change_confirm' ],
            'app_password_created'       => [ $users, __( 'Application password created', 'bananamail' ), __( 'User', 'bananamail' ), 'array', 'wp_application_password_created_email', 3, [ 'user', 'account' ], 'app_password_created' ],
            // ---- Site administration ----
            'admin_email_change_confirm' => [ $site, __( 'Confirm new site admin email', 'bananamail' ), __( 'New address', 'bananamail' ), 'text', 'new_admin_email_content', 2, [ 'user', 'account' ], 'admin_email_change_confirm' ],
            'admin_email_changed'        => [ $site, __( 'Site admin email changed', 'bananamail' ), __( 'Old address', 'bananamail' ), 'array', 'site_admin_email_change_email', 3, [ 'account' ], 'old_new_email' ],
            // ---- Comments ----
            'comment_notify'             => [ $comment, __( 'New comment on your post', 'bananamail' ), __( 'Post author', 'bananamail' ), 'text', 'comment_notification_text', 2, [ 'comment', 'user' ], 'comment' ],
            'comment_moderation'         => [ $comment, __( 'Comment awaiting moderation', 'bananamail' ), __( 'Moderators', 'bananamail' ), 'text', 'comment_moderation_text', 2, [ 'comment' ], 'comment' ],
            'note_mention'               => [ $comment, __( 'Mentioned in a note', 'bananamail' ), __( 'Mentioned user', 'bananamail' ), 'note', '', 0, [ 'comment', 'user' ], '' ],
            // ---- Privacy requests ----
            'privacy_request_confirm'    => [ $privacy, __( 'Confirm privacy request', 'bananamail' ), __( 'Requester', 'bananamail' ), 'text', 'user_request_action_email_content', 2, [ 'privacy' ], 'privacy_email_data' ],
            'privacy_request_confirmed'  => [ $privacy, __( 'Privacy request confirmed', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'text', 'user_request_confirmed_email_content', 2, [ 'privacy' ], 'privacy_email_data' ],
            'privacy_export_ready'       => [ $privacy, __( 'Personal data export ready', 'bananamail' ), __( 'Requester', 'bananamail' ), 'text', 'wp_privacy_personal_data_email_content', 3, [ 'privacy' ], 'privacy_export' ],
            'privacy_erasure_done'       => [ $privacy, __( 'Personal data erased', 'bananamail' ), __( 'Requester', 'bananamail' ), 'text', 'user_erasure_fulfillment_email_content', 2, [ 'privacy' ], 'privacy_email_data' ],
            // ---- Updates and errors ----
            'recovery_mode'              => [ $system, __( 'Recovery mode (fatal error)', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'array', 'recovery_mode_email', 2, [ 'system' ], 'recovery_mode' ],
            'auto_update_core'           => [ $system, __( 'WordPress auto-update result', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'array', 'auto_core_update_email', 4, [ 'system' ], 'auto_update_core' ],
            'auto_update_plugins'        => [ $system, __( 'Plugin and theme auto-update result', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'array', 'auto_plugin_theme_update_email', 4, [ 'system' ], 'auto_update_plugins' ],
        ];

        if ( is_multisite() ) {
            $p += [
                'ms_signup_user'           => [ $network, __( 'Activate new user (signup)', 'bananamail' ), __( 'New user', 'bananamail' ), 'text', 'wpmu_signup_user_notification_email', 5, [ 'network' ], 'ms_signup_user' ],
                'ms_signup_site'           => [ $network, __( 'Activate new site (signup)', 'bananamail' ), __( 'New user', 'bananamail' ), 'text', 'wpmu_signup_blog_notification_email', 8, [ 'network' ], 'ms_signup_site' ],
                'ms_welcome_user'          => [ $network, __( 'Welcome new user', 'bananamail' ), __( 'New user', 'bananamail' ), 'text', 'update_welcome_user_email', 4, [ 'user', 'network' ], 'ms_welcome_user' ],
                'ms_welcome_site'          => [ $network, __( 'Welcome new site owner', 'bananamail' ), __( 'Site owner', 'bananamail' ), 'text', 'update_welcome_email', 6, [ 'user', 'network' ], 'ms_welcome_site' ],
                'ms_new_site_admin'        => [ $network, __( 'New site created', 'bananamail' ), __( 'Network admin', 'bananamail' ), 'array', 'new_site_email', 3, [ 'user', 'network' ], 'ms_new_site_admin' ],
                'ms_network_email_confirm' => [ $network, __( 'Confirm new network admin email', 'bananamail' ), __( 'New address', 'bananamail' ), 'text', 'new_network_admin_email_content', 2, [ 'user', 'account' ], 'ms_network_email_confirm' ],
                'ms_network_email_changed' => [ $network, __( 'Network admin email changed', 'bananamail' ), __( 'Old address', 'bananamail' ), 'array', 'network_admin_email_change_email', 4, [ 'account' ], 'old_new_email' ],
                'ms_delete_site'           => [ $network, __( 'Confirm site deletion', 'bananamail' ), __( 'Site admin', 'bananamail' ), 'text', 'delete_site_email_content', 1, [ 'user', 'network' ], 'ms_delete_site' ],
                'ms_invited_user'          => [ $network, __( 'Invitation to join a site', 'bananamail' ), __( 'Invited user', 'bananamail' ), 'array', 'invited_user_email', 4, [ 'user', 'network' ], 'ms_invited_user' ],
            ];
        }

        $out = [];
        foreach ( $p as $key => $d ) {
            $out[ $key ] = [
                'group'     => $d[0],
                'label'     => $d[1],
                'recipient' => $d[2],
                'style'     => $d[3],
                'hook'      => $d[4],
                'args'      => $d[5],
                'wildcards' => $d[6],
                'data'      => $d[7] ? [ $c, 'data_' . $d[7] ] : null,
            ];
        }
        // Core quirks.
        $out['note_mention']['trigger'] = __( 'Someone @mentions a user in a block editor note (WordPress 7.1+)', 'bananamail' );
        $out['auto_update_core']['message_key']    = 'body';
        $out['auto_update_plugins']['message_key'] = 'body';
        if ( isset( $out['ms_signup_user'] ) ) {
            // Core runs sprintf() on these bodies after the filter.
            $out['ms_signup_user']['message_sprintf'] = true;
            $out['ms_signup_site']['message_sprintf'] = true;
            $out['ms_signup_user']['content']         = [ $c, 'content_ms_signup_user' ];
            $out['ms_signup_site']['content']         = [ $c, 'content_ms_signup_site' ];
        }
        return $out;
    }

    /* ------------------------------------------------------------------ helpers */

    private static function result( $data, $user = null ) {
        return [ 'data' => $data, 'user' => $user ];
    }

    private static function user_from( $user ) {
        if ( $user instanceof \WP_User ) {
            return $user;
        }
        if ( is_array( $user ) && ! empty( $user['ID'] ) ) {
            return get_userdata( (int) $user['ID'] ) ?: null;
        }
        if ( is_numeric( $user ) ) {
            return get_userdata( (int) $user ) ?: null;
        }
        return null;
    }

    public static function user_data( $user, $key = '' ) {
        $user = self::user_from( $user );
        if ( ! $user ) {
            return [];
        }
        $data = [
            'user_name'        => $user->user_login,
            'user_email'       => $user->user_email,
            'user_displayname' => $user->display_name,
            'user_firstname'   => $user->first_name,
            'user_lastname'    => $user->last_name,
            'user_nickname'    => $user->nickname,
            'user_profile_url' => admin_url( 'profile.php' ),
        ];
        if ( $key ) {
            $data['reset_key']  = $key;
            $data['reset_link'] = network_site_url( 'wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user->user_login ), 'login' );
        }
        return $data;
    }

    private static function with_user( $user, $data = [], $key = '' ) {
        $user = self::user_from( $user );
        return self::result( array_merge( self::user_data( $user, $key ), $data ), $user );
    }

    /* ------------------------------------------------------------------ user accounts */

    /** wp_new_user_notification_email( $email, $user, $blogname ) */
    public static function data_account_register( $args ) {
        list( $email, $user, $blogname ) = $args;
        // Core does not pass the set-password key to this filter. Reuse the key from core's
        // own message, so {{reset_link}} and the link inside {{email_content}} both work.
        // Only if it can't be found, create a new key (that invalidates core's link).
        $key = '';
        if ( preg_match( '/[?&]key=([^&\s>]+)/', (string) ( $email['message'] ?? '' ), $m ) ) {
            $key = $m[1];
        }
        if ( '' === $key ) {
            $key = get_password_reset_key( $user );
            if ( is_wp_error( $key ) ) {
                return false;
            }
        }
        return self::with_user( $user, [ 'site_name' => $blogname ], $key );
    }

    /** ( $email, $user, $blogname ) */
    public static function data_user_and_blogname( $args ) {
        return self::with_user( $args[1], [ 'site_name' => $args[2] ] );
    }

    /** retrieve_password_notification_email( $email, $key, $user_login, $user ) */
    public static function data_password_reset( $args ) {
        return self::with_user( $args[3], [], $args[1] );
    }

    /** password_change_email( $email, $user (array, before), $userdata (array, after) ) */
    public static function data_password_changed( $args ) {
        return self::with_user( $args[1] );
    }

    /** email_change_email( $email, $user (array, before), $userdata (array, after) ) */
    public static function data_email_changed( $args ) {
        return self::with_user( $args[1], [
            'old_email' => $args[1]['user_email'] ?? '',
            'new_email' => $args[2]['user_email'] ?? '',
        ] );
    }

    /** new_user_email_content( $text, $new_user_email = [ hash, newemail ] ) */
    public static function data_email_change_confirm( $args ) {
        $new = (array) $args[1];
        $user = wp_get_current_user();
        return self::with_user( $user, [
            'old_email'    => $user->user_email,
            'new_email'    => $new['newemail'] ?? '',
            'confirm_link' => admin_url( 'profile.php?newuseremail=' . ( $new['hash'] ?? '' ) ),
        ] );
    }

    /** wp_application_password_created_email( $email, $user, $new_item ) */
    public static function data_app_password_created( $args ) {
        return self::with_user( $args[1], [
            'app_password_name' => $args[2]['name'] ?? '',
            'user_profile_url'  => admin_url( 'profile.php#application-passwords-section' ),
        ] );
    }

    /* ------------------------------------------------------------------ site administration */

    /** new_admin_email_content( $text, $new_admin_email = [ hash, newemail ] ) */
    public static function data_admin_email_change_confirm( $args ) {
        $new = (array) $args[1];
        return self::with_user( wp_get_current_user(), [
            'old_email'    => get_option( 'admin_email' ),
            'new_email'    => $new['newemail'] ?? '',
            'confirm_link' => admin_url( 'options.php?adminhash=' . ( $new['hash'] ?? '' ) ),
        ] );
    }

    /** ( $email, $old_email, $new_email [, $network_id] ) */
    public static function data_old_new_email( $args ) {
        return self::result( [ 'old_email' => $args[1], 'new_email' => $args[2] ] );
    }

    /* ------------------------------------------------------------------ comments */

    /** comment_notification_text / comment_moderation_text( $text, $comment_id ) */
    public static function data_comment( $args ) {
        $comment = get_comment( $args[1] );
        if ( ! $comment ) {
            return false;
        }
        $data = self::comment_data( $comment );
        $post = get_post( $comment->comment_post_ID );
        $user = $post ? get_userdata( $post->post_author ) : null;
        return self::result( array_merge( $user ? self::user_data( $user ) : [], $data ), $user ?: null );
    }

    public static function comment_data( $comment ) {
        $id   = $comment->comment_ID;
        $post = get_post( $comment->comment_post_ID );
        $counts = wp_count_comments();
        return [
            'post_title'           => $post ? get_the_title( $post ) : '',
            'post_url'             => $post ? get_permalink( $post ) : '',
            'comment_author'       => $comment->comment_author,
            'comment_author_email' => $comment->comment_author_email,
            'comment_content'      => $comment->comment_content,
            'comment_url'          => get_comment_link( $comment ),
            'approve_link'         => admin_url( "comment.php?action=approve&c={$id}#wpbody-content" ),
            'spam_link'            => admin_url( "comment.php?action=spam&c={$id}#wpbody-content" ),
            'trash_link'           => admin_url( "comment.php?action=trash&c={$id}#wpbody-content" ),
            'moderation_link'      => admin_url( 'edit-comments.php?comment_status=moderated' ),
            'moderation_count'     => isset( $counts->moderated ) ? (string) $counts->moderated : '',
        ];
    }

    /* ------------------------------------------------------------------ privacy */

    private static function privacy_data( $email_data ) {
        $request = $email_data['request'] ?? null;
        $type    = '';
        if ( $request && ! empty( $request->action_name ) ) {
            $type = function_exists( 'wp_user_request_action_description' )
                ? wp_user_request_action_description( $request->action_name )
                : $request->action_name;
        }
        return [
            'request_type'  => $email_data['description'] ?? $type,
            'request_email' => $request->email ?? ( $email_data['email'] ?? ( $email_data['user_email'] ?? ( $email_data['message_recipient'] ?? '' ) ) ),
            'confirm_link'  => $email_data['confirm_url'] ?? '',
            'manage_url'    => $email_data['manage_url'] ?? '',
        ];
    }

    /** ( $content, $email_data ) */
    public static function data_privacy_email_data( $args ) {
        $data = self::privacy_data( (array) $args[1] );
        if ( ! empty( $args[1]['privacy_policy_url'] ) ) {
            $data['privacy_policy_url'] = $args[1]['privacy_policy_url'];
        }
        return self::result( $data );
    }

    /** wp_privacy_personal_data_email_content( $text, $request_id, $email_data ) */
    public static function data_privacy_export( $args ) {
        $email_data = (array) $args[2];
        $data = self::privacy_data( $email_data );
        $data['download_link'] = $email_data['export_file_url'] ?? '';
        $data['link_expiry']   = $email_data['expiration_date'] ?? '';
        return self::result( $data );
    }

    /* ------------------------------------------------------------------ updates and errors */

    /** recovery_mode_email( $email, $url ) */
    public static function data_recovery_mode( $args ) {
        return self::result( [ 'recovery_link' => $args[1] ] );
    }

    /** auto_core_update_email( $email, $type, $core_update, $result ) */
    public static function data_auto_update_core( $args ) {
        return self::result( [
            'update_type' => $args[1],
            'wp_version'  => is_object( $args[2] ) && isset( $args[2]->current ) ? $args[2]->current : get_bloginfo( 'version' ),
            'updates_url' => network_admin_url( 'update-core.php' ),
        ] );
    }

    /** auto_plugin_theme_update_email( $email, $type, $successful_updates, $failed_updates ) */
    public static function data_auto_update_plugins( $args ) {
        return self::result( [
            'update_type' => $args[1],
            'updates_url' => network_admin_url( 'update-core.php' ),
        ] );
    }

    /* ------------------------------------------------------------------ multisite */

    /** wpmu_signup_user_notification_email( $content, $user_login, $user_email, $key, $meta ) */
    public static function data_ms_signup_user( $args ) {
        $url = network_site_url( "wp-activate.php?key={$args[3]}" );
        return self::result( [
            'user_name'     => $args[1],
            'user_email'    => $args[2],
            'activate_link' => $url,
        ] );
    }

    /** Original text for {{email_content}}: core fills %s after the filter, so fill it here. */
    public static function content_ms_signup_user( $args ) {
        return sprintf( $args[0], network_site_url( "wp-activate.php?key={$args[3]}" ) );
    }

    /** wpmu_signup_blog_notification_email( $content, $domain, $path, $title, $user_login, $user_email, $key, $meta ) */
    public static function data_ms_signup_site( $args ) {
        return self::result( [
            'user_name'     => $args[4],
            'user_email'    => $args[5],
            'site_title'    => $args[3],
            'new_site_url'  => esc_url_raw( self::site_url_for( $args[1], $args[2] ) ),
            'activate_link' => self::site_activate_url( $args[1], $args[2], $args[6] ),
        ] );
    }

    public static function content_ms_signup_site( $args ) {
        return sprintf( $args[0], self::site_activate_url( $args[1], $args[2], $args[6] ), esc_url( self::site_url_for( $args[1], $args[2] ) ), $args[6] );
    }

    private static function site_activate_url( $domain, $path, $key ) {
        if ( ! is_subdomain_install() || get_current_network_id() !== 1 ) {
            return network_site_url( "wp-activate.php?key={$key}" );
        }
        return self::site_url_for( $domain, $path ) . "wp-activate.php?key={$key}";
    }

    /** A new site's address, with the network's scheme (https when the network uses it). */
    private static function site_url_for( $domain, $path ) {
        return set_url_scheme( "http://{$domain}{$path}", wp_parse_url( network_home_url(), PHP_URL_SCHEME ) );
    }

    /** update_welcome_user_email( $text, $user_id, $password, $meta ) */
    public static function data_ms_welcome_user( $args ) {
        return self::with_user( $args[1], [ 'user_password' => $args[2], 'login_url' => wp_login_url() ] );
    }

    /** update_welcome_email( $text, $blog_id, $user_id, $password, $title, $meta ) */
    public static function data_ms_welcome_site( $args ) {
        return self::with_user( $args[2], [
            'user_password' => $args[3],
            'site_title'    => $args[4],
            'new_site_url'  => get_home_url( $args[1] ),
            'login_url'     => get_site_url( $args[1], 'wp-login.php' ),
        ] );
    }

    /** new_site_email( $email, $site, $user ) */
    public static function data_ms_new_site_admin( $args ) {
        $site = $args[1];
        return self::with_user( $args[2], [
            'site_title'   => $site ? get_blog_option( $site->id, 'blogname' ) : '',
            'new_site_url' => $site ? get_home_url( $site->id ) : '',
        ] );
    }

    /** new_network_admin_email_content( $text, $new_admin_email = [ hash, newemail ] ) */
    public static function data_ms_network_email_confirm( $args ) {
        $new = (array) $args[1];
        return self::with_user( wp_get_current_user(), [
            'old_email'    => get_site_option( 'admin_email' ),
            'new_email'    => $new['newemail'] ?? '',
            'confirm_link' => network_admin_url( 'settings.php?network_admin_hash=' . ( $new['hash'] ?? '' ) ),
        ] );
    }

    /** delete_site_email_content( $content ) */
    public static function data_ms_delete_site( $args ) {
        return self::with_user( wp_get_current_user(), [
            'confirm_link' => admin_url( 'ms-delete-site.php?h=' . get_option( 'delete_blog_hash' ) ),
            'site_title'   => get_option( 'blogname' ),
        ] );
    }

    /** invited_user_email( $email, $user_id, $role, $newuser_key ) */
    public static function data_ms_invited_user( $args ) {
        $roles = wp_roles()->roles;
        return self::with_user( $args[1], [
            'user_role'    => isset( $roles[ $args[2] ] ) ? translate_user_role( $roles[ $args[2] ]['name'] ) : $args[2],
            'confirm_link' => home_url( "/newbloguser/{$args[3]}/" ),
        ] );
    }
}

<?php

namespace BananaBlocks\BananaMail\CPT;

use BananaBlocks\BananaMail\Engine\PurposeRegistry;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
class Bmail_CPT {

    const PURPOSE_META = '_bmail_email_purpose';
    const SUBJECT_META = '_bmail_email_subject';

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register' ] );
        add_action( 'add_meta_boxes', [ __CLASS__, 'register_metabox' ] );
        add_action( 'save_post_bmail_template', [ __CLASS__, 'save_metabox' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_metabox_script' ] );
    }

    public static function register() {

        $labels = [
            'name'               => __( 'Bmail Templates', 'bananamail' ),
            'singular_name'      => __( 'Bmail Template', 'bananamail' ),
            'add_new'            => __( 'Add New Template', 'bananamail' ),
            'add_new_item'       => __( 'Add New Email Template', 'bananamail' ),
            'edit_item'          => __( 'Edit Email Template', 'bananamail' ),
            'new_item'           => __( 'New Email Template', 'bananamail' ),
            'all_items'          => __( 'All Email Templates', 'bananamail' ),
            'view_item'          => __( 'View Email Template', 'bananamail' ),
            'search_items'       => __( 'Search Templates', 'bananamail' ),
            'not_found'          => __( 'No templates found', 'bananamail' ),
            'not_found_in_trash' => __( 'No templates found in Trash', 'bananamail' ),
            'menu_name'          => __( 'Bmail', 'bananamail' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-email',
            'supports'           => [ 'title', 'editor' ], // Gutenberg editor
            // Templates replace system emails (password resets etc.), so only admins manage them.
            'capabilities'       => self::capabilities(),
            'map_meta_cap'       => true,
            'show_in_rest'       => true, // Enable block editor + REST API
            'rewrite'            => false,
        ];

        register_post_type( 'bmail_template', $args );
    }

    /** The capability needed to manage templates. Filter: bananamail_capability. */
    public static function capability() {
        return apply_filters( 'bananamail_capability', 'manage_options' );
    }

    /** Every primitive post-type capability, mapped to capability(). */
    private static function capabilities() {
        $cap  = self::capability();
        $caps = [ 'edit_posts', 'edit_others_posts', 'edit_private_posts', 'edit_published_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'create_posts' ];
        return array_fill_keys( $caps, $cap );
    }

    public static function register_metabox() {
        add_meta_box(
            'bmail_email_purpose',
            __( 'Email Purpose', 'bananamail' ),
            [ __CLASS__, 'render_metabox' ],
            'bmail_template',
            'side',
            'default'
        );
    }


    public static function render_metabox( $post ) {
        wp_nonce_field( 'bmail_email_purpose_nonce', 'bmail_email_purpose_nonce_field' );

        $value   = get_post_meta( $post->ID, self::PURPOSE_META, true );
        $subject = get_post_meta( $post->ID, self::SUBJECT_META, true );
        ?>
        <p>
            <label for="bmail_email_purpose_field"><?php esc_html_e( 'This template will be used for:', 'bananamail' ); ?></label>
            <select name="bmail_email_purpose_field" id="bmail_email_purpose_field" style="width:100%;">
                <option value=""><?php esc_html_e( 'Select purpose', 'bananamail' ); ?></option>
                <?php foreach ( PurposeRegistry::get_options() as $group => $options ) : ?>
                    <optgroup label="<?php echo esc_attr( $group ); ?>">
                        <?php foreach ( $options as $key => $label ) : ?>
                            <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value, $key ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="bmail_email_subject_field"><?php esc_html_e( 'Email subject', 'bananamail' ); ?></label>
            <input type="text" name="bmail_email_subject_field" id="bmail_email_subject_field" style="width:100%;"
                value="<?php echo esc_attr( $subject ); ?>"
                placeholder="<?php esc_attr_e( 'Leave empty to keep the WordPress subject', 'bananamail' ); ?>" />
            <span class="description"><?php esc_html_e( 'Wildcards work here too, e.g. {{site_name}} or {{email_subject}}.', 'bananamail' ); ?></span>
        </p>
        <?php self::render_purpose_details( $value ); ?>
        <?php
    }

    /** Per purpose: who gets it, when it is sent, the hook BananaMail uses, and its wildcards. */
    private static function render_purpose_details( $current ) {
        foreach ( PurposeRegistry::get_all() as $key => $purpose ) {
            $wildcards = array_keys( PurposeRegistry::wildcards_for( $key ) );
            ?>
            <div class="bmail-purpose-details" data-purpose="<?php echo esc_attr( $key ); ?>" <?php echo $key === $current ? '' : 'hidden'; ?>>
                <?php if ( ! empty( $purpose['recipient'] ) ) : ?>
                    <p><strong><?php esc_html_e( 'Sent to:', 'bananamail' ); ?></strong> <?php echo esc_html( $purpose['recipient'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $purpose['trigger'] ) ) : ?>
                    <p><strong><?php esc_html_e( 'When:', 'bananamail' ); ?></strong> <?php echo esc_html( $purpose['trigger'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $purpose['hook'] ) ) : ?>
                    <p><strong><?php esc_html_e( 'Hook:', 'bananamail' ); ?></strong> <code><?php echo esc_html( $purpose['hook'] ); ?></code></p>
                <?php endif; ?>
                <p><strong><?php esc_html_e( 'Wildcards:', 'bananamail' ); ?></strong>
                    <?php echo esc_html( implode( ', ', array_map( function ( $k ) { return '{{' . $k . '}}'; }, $wildcards ) ) ); ?>
                </p>
            </div>
            <?php
        }
    }

    /** Show the details box of the purpose picked in the metabox. */
    public static function enqueue_metabox_script( $hook ) {
        $screen = get_current_screen();
        if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) || ! $screen || 'bmail_template' !== $screen->post_type ) {
            return;
        }
        wp_register_script( 'bananamail-purpose-metabox', '', [], BMAIL_VERSION, true );
        wp_enqueue_script( 'bananamail-purpose-metabox' );
        wp_add_inline_script(
            'bananamail-purpose-metabox',
            "( function () {\n" .
            "    var select = document.getElementById( 'bmail_email_purpose_field' );\n" .
            "    if ( ! select ) { return; }\n" .
            "    select.addEventListener( 'change', function () {\n" .
            "        document.querySelectorAll( '.bmail-purpose-details' ).forEach( function ( el ) {\n" .
            "            el.hidden = el.getAttribute( 'data-purpose' ) !== select.value;\n" .
            "        } );\n" .
            "    } );\n" .
            "} )();"
        );
    }

    public static function save_metabox( $post_id ) {
        if ( ! isset( $_POST['bmail_email_purpose_nonce_field'] ) ||
            ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bmail_email_purpose_nonce_field'] ) ), 'bmail_email_purpose_nonce' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['bmail_email_purpose_field'] ) ) {
            $purpose = sanitize_key( wp_unslash( $_POST['bmail_email_purpose_field'] ) );
            if ( '' === $purpose || PurposeRegistry::get( $purpose ) ) {
                update_post_meta( $post_id, self::PURPOSE_META, $purpose );
            }
        }

        if ( isset( $_POST['bmail_email_subject_field'] ) ) {
            update_post_meta(
                $post_id,
                self::SUBJECT_META,
                sanitize_text_field( wp_unslash( $_POST['bmail_email_subject_field'] ) )
            );
        }
    }

    /** The newest published template for a purpose, or null. */
    public static function get_template_post_by_purpose( $purpose ) {
        $query = new \WP_Query( [
            'post_type'      => 'bmail_template',
            'posts_per_page' => 1,
            'meta_key'       => self::PURPOSE_META,
            'meta_value'     => $purpose,
            'post_status'    => 'publish',
            'orderby'        => 'modified',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ] );
        return $query->have_posts() ? $query->posts[0] : null;
    }

    public static function get_template_by_purpose( $purpose ) {
        $post = self::get_template_post_by_purpose( $purpose );
        return $post ? $post->post_content : false;
    }

}

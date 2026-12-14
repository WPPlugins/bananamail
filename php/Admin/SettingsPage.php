<?php
namespace BananaBlocks\BananaMail\Admin;

use BananaBlocks\BananaMail\CPT\Bmail_CPT;
use BananaBlocks\BananaMail\Engine\EmailEngine;
use BananaBlocks\BananaMail\Engine\PurposeRegistry;

defined( 'ABSPATH' ) || exit;

/**
 * The BananaMail screen (Appearance > Banana Mail): a welcome page with the
 * email overview, and the Help articles. The React app is in js/settings-page/.
 */
class SettingsPage {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'add_settings_scripts' ) );
    }

    public function add_menu() {
        add_theme_page(
            esc_html__( 'Banana Mail', 'bananamail' ),
            esc_html__( 'Banana Mail', 'bananamail' ),
            Bmail_CPT::capability(),
            'banana-mail',
            array( $this, 'render_settings' )
        );
    }

    public function add_settings_scripts() {
        $screen = get_current_screen();
        if ( ! $screen || 'appearance_page_banana-mail' !== $screen->base ) {
            return;
        }
        $asset = include BMAIL_PATH . 'assets/build/settings-screen-build.asset.php';
        $deps  = isset( $asset['dependencies'] ) ? $asset['dependencies'] : [];
        $ver   = isset( $asset['version'] ) ? $asset['version'] : BMAIL_VERSION;

        wp_enqueue_script( 'banana-mail-settings', BMAIL_URL . 'assets/build/settings-screen-build.js', $deps, $ver, true );
        wp_set_script_translations( 'banana-mail-settings', 'bananamail' );
        wp_localize_script( 'banana-mail-settings', 'bmail_options', $this->script_data() );
        wp_enqueue_style( 'banana-mail-settings-style', BMAIL_URL . 'assets/build/index.css', array( 'wp-components' ), $ver );
    }

    /** Everything the screen shows about the site's emails, read from the purpose registry. */
    private function script_data() {
        $wildcards = EmailEngine::get_wildcards();
        $templates = $this->templates_by_purpose();

        $purposes = [];
        foreach ( PurposeRegistry::get_all() as $key => $purpose ) {
            $template   = $templates[ $key ] ?? null;
            $purposes[] = [
                'key'       => $key,
                'group'     => $purpose['group'] ?? '',
                'label'     => $purpose['label'] ?? $key,
                'recipient' => $purpose['recipient'] ?? '',
                'trigger'   => $purpose['trigger'] ?? '',
                'hook'      => $purpose['hook'] ?? '',
                'wildcards' => array_keys( $wildcards['purposes'][ $key ] ?? [] ),
                'template'  => $template,
            ];
        }

        // One definition per wildcard key, for labels in the reference tables.
        $defs = $wildcards['common'] ?? [];
        foreach ( $wildcards['purposes'] ?? [] as $list ) {
            $defs += $list;
        }

        return array(
            'version'         => BMAIL_VERSION,
            'dashboard_link'  => esc_url_raw( admin_url() ),
            'templates_link'  => esc_url_raw( admin_url( 'edit.php?post_type=bmail_template' ) ),
            'new_template'    => esc_url_raw( admin_url( 'post-new.php?post_type=bmail_template' ) ),
            'is_multisite'    => is_multisite(),
            'woocommerce'     => class_exists( 'WooCommerce' ),
            'purposes'        => $purposes,
            'common'          => array_keys( $wildcards['common'] ?? [] ),
            'wildcard_defs'   => $defs,
        );
    }

    /** The template each purpose uses now: [ purpose => [ id, title, edit ] ]. Newest published wins. */
    private function templates_by_purpose() {
        $posts = get_posts( [
            'post_type'      => 'bmail_template',
            'post_status'    => 'publish',
            'posts_per_page' => 500,
            'orderby'        => 'modified',
            'order'          => 'DESC',
            'meta_key'       => Bmail_CPT::PURPOSE_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
            'no_found_rows'  => true,
        ] );
        $out = [];
        foreach ( $posts as $post ) {
            $purpose = get_post_meta( $post->ID, Bmail_CPT::PURPOSE_META, true );
            if ( '' === $purpose || isset( $out[ $purpose ] ) ) {
                continue;
            }
            $out[ $purpose ] = [
                'id'    => $post->ID,
                'title' => get_the_title( $post ) ?: __( '(no title)', 'bananamail' ),
                'edit'  => esc_url_raw( get_edit_post_link( $post->ID, 'raw' ) ),
            ];
        }
        return $out;
    }

    public function render_settings() {
        ?>
        <div id="banana-mail-settings"></div>
        <?php
    }
}

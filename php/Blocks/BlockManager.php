<?php
namespace BananaBlocks\BananaMail\Blocks;

defined( 'ABSPATH' ) || exit;

class BlockManager {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_blocks' ] );
        add_filter( 'block_categories_all', [ __CLASS__, 'register_category' ], 10, 2 );
        add_filter( 'allowed_block_types_all', [ __CLASS__, 'allow_blocks' ], 10, 2 );
        // enqueue_block_assets also reaches the iframed editor canvas; the callback limits it to template screens.
        add_action( 'enqueue_block_assets', [ __CLASS__, 'gutenberg_editor_styles' ] );
        add_action( 'enqueue_block_editor_assets', [ __CLASS__, 'editor_wildcards' ] );
    }

    /**
     * Give the editor's "Insert wildcard" menu the list of wildcards (window.bananamailWildcards).
     */
    public static function editor_wildcards() {
        $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
        if ( ! $screen || 'bmail_template' !== $screen->post_type ) {
            return;
        }
        wp_add_inline_script(
            'wp-rich-text',
            'window.bananamailWildcards = ' . wp_json_encode( \BananaBlocks\BananaMail\Engine\EmailEngine::get_wildcards() ) . ';',
            'before'
        );
    }

    /** Editor-only styles, loaded only when editing a BananaMail template. */
    public static function gutenberg_editor_styles() {
        if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
            return;
        }
        $screen = get_current_screen();
        if ( ! $screen || 'bmail_template' !== $screen->post_type ) {
            return;
        }
        wp_enqueue_style(
            'bmail-editor-style',
            BMAIL_URL.'assets/css/editor-styles.css',
            array(),
            BMAIL_VERSION
        );
    }

    public static function allow_blocks($allowed_blocks, $editor_context){
        if (isset($editor_context->post) && $editor_context->post->post_type === 'bmail_template') {
            return [
                'bananamail/row',
                'bananamail/column',
                'bananamail/section',
                'bananamail/heading',
                'bananamail/paragraph',
                'bananamail/image',
                'bananamail/button',
            ];
        }
        return $allowed_blocks;
    }

    public static function register_blocks() {
        $blocks_dir = BMAIL_PATH . 'build';
        $blocks = [
            'section',
            'row',
            'column',
            'paragraph',
            'heading',
            'image',
            'button',
        ];
        foreach ( $blocks as $block ) {
            $block_json = $blocks_dir .'/' . $block . '/block.json';
            if ( file_exists( $block_json ) ) {
                register_block_type( $block_json );
            }
        }
    }
    public static function register_category( $categories, $post ) {
        $categories[] = [
            'slug'  => 'bananamail',
            'title' => __( 'Mail blocks', 'bananamail' ),
            'icon'  => 'email',
        ];
        return $categories;
    }
}

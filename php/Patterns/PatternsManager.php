<?php
namespace BananaBlocks\BananaMail\Patterns;

defined( 'ABSPATH' ) || exit;

class PatternsManager{
    private static $instance = null ;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        add_action('init',array( $this, 'register_pattern_category' ));
        add_action('init',array( $this, 'register_patterns' ));
    }
    public function register_pattern_category(){
        if ( function_exists( 'register_block_pattern_category' ) ) {
            register_block_pattern_category(
                'bananamail-templates-patterns',
                [ 'label' => __( 'Mail Patterns', 'bananamail' ) ]
            );
        }
    }

    public function register_patterns(){
        $pattern_files = glob( plugin_dir_path( __FILE__ ) . 'patterns/*.php' );
        foreach ($pattern_files as $file){
            $pattern_data = include $file;
            register_block_pattern(
                $pattern_data['name'],
                [
                    'title'       => $pattern_data['title'],
                    'description' => $pattern_data['description'] ?? '',
                    'content'     => $pattern_data['content'],
                    'categories'  => $pattern_data['categories'] ?? [ 'bananamail-templates-patterns' ],
                    'keywords'    => $pattern_data['keywords'] ?? [],
                    'postTypes'   => [ 'bmail_template' ],
                ]
            );
        }
    }
}

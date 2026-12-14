<?php
/**
 * Plugin Name:       BananaMail
 * Plugin URI:        https://bananablockssolutions.in/bananamail
 * Description:       Build and manage email templates with Gutenberg blocks, and assign them to WordPress and WooCommerce email triggers.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      7.2
 * Author:            Adarsh Akshat
 * Author URI:        https://bananablockssolutions.in
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bananamail
 *
 * @package BananaBlocks\BananaMail
 */


namespace BananaBlocks\BananaMail;

defined( 'ABSPATH' ) || exit;

use BananaBlocks\BananaMail\CPT\Bmail_CPT;
use BananaBlocks\BananaMail\Blocks\BlockManager;
use BananaBlocks\BananaMail\Admin\SettingsPage;
use BananaBlocks\BananaMail\Patterns\PatternsManager;
use BananaBlocks\BananaMail\Engine\EmailEngine;
use BananaBlocks\BananaMail\Integrations\WooCommerce;
define( 'BMAIL_PATH', plugin_dir_path( __FILE__ ) );
defined( 'BMAIL_VERSION' ) || define( 'BMAIL_VERSION', '1.0.0' );
define( 'BMAIL_URL', plugins_url( '/', __FILE__ ) );

// Load BananaBlocks\BananaMail\* classes from php/ (PSR-4).
spl_autoload_register(
    function ( $class ) {
        $prefix = __NAMESPACE__ . '\\';
        if ( 0 !== strpos( $class, $prefix ) ) {
            return;
        }
        $file = BMAIL_PATH . 'php/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
        if ( is_readable( $file ) ) {
            require $file;
        }
    }
);
Bmail_CPT::init();
BlockManager::init();
PatternsManager::get_instance();
SettingsPage::get_instance();
EmailEngine::get_instance();
WooCommerce::init();

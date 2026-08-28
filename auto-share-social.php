<?php
/**
 * Plugin Name: Auto Share Social
 * Plugin URI: https://example.com/
 * Description: Automatically shares WordPress content to connected social media platforms.
 * Version: 0.1.0
 * Author: Paul Tembo @ Dauzen Tech Services
 * License: GPL-2.0-or-later
 * Text Domain: auto-share-social
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ASS_VERSION', '0.1.0' );
define( 'ASS_PLUGIN_FILE', __FILE__ );
define( 'ASS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ASS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin activation.
 */
function ass_activate() {
    add_option( 'ass_enabled', 0 );
    add_option( 'ass_platforms', array() );
    add_option( 'ass_caption_template', '{title}' );
    ass_create_log_table();
}

register_activation_hook( __FILE__, 'ass_activate' );

/**
 * Plugin deactivation.
 */
function ass_deactivate() {
    // Nothing to clean up yet.
}

register_deactivation_hook( __FILE__, 'ass_deactivate' );

/**
 * Load plugin files.
 */
require_once ASS_PLUGIN_DIR . 'includes/class-settings.php';
require_once ASS_PLUGIN_DIR . 'includes/class-admin.php';
require_once ASS_PLUGIN_DIR . 'includes/class-publisher.php';

/**
 * Initialize plugin.
 */
function ass_init() {
    ASS_Settings::init();
    ASS_Admin::init();
    ASS_Publisher::init();
}

add_action( 'plugins_loaded', 'ass_init' );


// social auto sharing log table
function ass_create_log_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'ass_share_logs';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT UNSIGNED NOT NULL,
        platform VARCHAR(100) NOT NULL,
        status VARCHAR(50) NOT NULL,
        message TEXT NULL,
        created_at DATETIME NOT NULL,

        PRIMARY KEY (id),
        KEY platform (platform),
        KEY status (status),
        KEY created_at (created_at)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta( $sql );
}
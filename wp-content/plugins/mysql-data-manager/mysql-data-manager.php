<?php
/*
Plugin Name: MySQL Data Manager (SDLC Demo)
Description: Demonstrates Phase 4 of SDLC: Working with PHP and MySQL in WordPress.
Version: 1.0

*/

if (!defined('ABSPATH'))
    exit;

/**
 * 1. Create a Custom Table on Plugin Activation
 * This demonstrates direct MySQL interaction within the WordPress lifecycle.
 */
register_activation_hook(__FILE__, 'sdlc_create_custom_table');

function sdlc_create_custom_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'sdlc_project_logs';
    $charset_collate = $wpdb->get_charset_collate();

    // SQL statement for creating a new table
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        phase_name varchar(100) NOT NULL,
        status text NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    // Standard WordPress way to modify database schema
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

/**
 * 2. Helper function to Insert Data into MySQL
 * Uses the $wpdb->insert() method for secure data handling.
 */
function sdlc_log_phase($phase, $status)
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'sdlc_project_logs';

    $wpdb->insert(
        $table_name,
        array(
            'time' => current_time('mysql'),
            'phase_name' => $phase,
            'status' => $status,
        )
    );
}

// Log activation as a demonstration
add_action('activated_plugin', function ($plugin) {
    if ($plugin == plugin_basename(__FILE__)) {
        sdlc_log_phase('Implementation', 'Plugin Activated Successfully');
    }
});

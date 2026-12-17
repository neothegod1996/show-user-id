<?php
/**
 * Plugin Name: Show User ID
 * Plugin URI: https://carlosmr.com
 * Description: Display the user ID in the Users table.
 * Version: 1.0.1
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: show-user-id
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_suid_load_textdomain', 0 );
add_filter( 'manage_users_columns', 'cmr_suid_add_column' );
add_filter( 'manage_users_custom_column', 'cmr_suid_column', 10, 3 );

function cmr_suid_load_textdomain() {
    load_plugin_textdomain( 'show-user-id', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function cmr_suid_add_column( $columns ) {
    $columns['user_id'] = esc_html__( 'ID', 'show-user-id' );
    return $columns;
}

function cmr_suid_column( $value, $column_name, $user_id ) {
    if ( 'user_id' !== $column_name ) {
        return $value;
    }
    return esc_html( (string) absint( $user_id ) );
}

<?php
/**
 * Plugin Name: Medical Clinic Booking
 * Description: A complete booking system for medical clinics
 * Version: 1.0
 * Author: Mahdi Mohammadi
 */

defined('ABSPATH') or die('Direct access not allowed');

define('MCB_VERSION', '1.0');
define('MCB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MCB_PLUGIN_URL', plugin_dir_url(__FILE__));


spl_autoload_register(function ($class_name) {
    if (strpos($class_name, 'MCB_') === 0) {
        $file = MCB_PLUGIN_DIR . 'includes/class-' . strtolower(str_replace('_', '-', $class_name)) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});


register_activation_hook(__FILE__, ['MCB_Database', 'activate']);
register_deactivation_hook(__FILE__, ['MCB_Database', 'deactivate']);

add_action('plugins_loaded', function() {

    load_plugin_textdomain('medical-clinic-booking', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    
    
    new MCB_Post_Types();
    new MCB_Shortcodes();
    new MCB_Ajax();
    
    if (is_admin()) {
        new MCB_Admin();
    }
    
    new MCB_Booking();
});
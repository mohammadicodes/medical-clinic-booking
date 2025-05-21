<?php
class MCB_Booking {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_filter('template_include', [$this, 'booking_templates']);
    }

    public function enqueue_assets() {
        wp_register_style(
            'mcb-frontend',
            MCB_PLUGIN_URL . 'assets/css/mcb-style.css',
            [],
            MCB_VERSION
        );
        
        wp_register_script(
            'mcb-frontend',
            MCB_PLUGIN_URL . 'assets/js/mcb-script.js',
            ['jquery', 'jquery-ui-datepicker'],
            MCB_VERSION,
            true
        );
        
        wp_localize_script('mcb-frontend', 'mcb_data', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mcb_booking_nonce'),
            'date_format' => get_option('date_format'),
            'time_format' => get_option('time_format')
        ]);
    }

    public function booking_templates($template) {
        if (is_singular('medical_service')) {
            return MCB_PLUGIN_DIR . 'templates/single-service.php';
        }
        
        return $template;
    }
}
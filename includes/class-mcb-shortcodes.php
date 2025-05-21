<?php
class MCB_Shortcodes {
    public function __construct() {
        add_shortcode('medical_booking_form', [$this, 'booking_form']);
        add_shortcode('medical_booking_list', [$this, 'booking_list']);
        add_shortcode('medical_doctor_schedule', [$this, 'doctor_schedule']);
    }

    public function booking_form($atts) {
        wp_enqueue_style('mcb-frontend');
        wp_enqueue_script('mcb-frontend');
        
        wp_localize_script('mcb-frontend', 'mcb_ajax', [
            'url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mcb_booking_nonce')
        ]);

        ob_start();
        include MCB_PLUGIN_DIR . 'templates/booking-form.php';
        return ob_get_clean();
    }

    public function booking_list($atts) {
        if (!is_user_logged_in()) {
            return __('Please log in to view your appointments.', 'medical-clinic-booking');
        }

        global $wpdb;
        $user_id = get_current_user_id();
        
        $bookings = $wpdb->get_results($wpdb->prepare(
            "SELECT b.*, s.name as service_name, d.user_id as doctor_id
             FROM {$wpdb->prefix}mcb_bookings b
             LEFT JOIN {$wpdb->prefix}mcb_services s ON b.service_id = s.id
             LEFT JOIN {$wpdb->prefix}mcb_doctors d ON b.doctor_id = d.id
             WHERE b.patient_id = %d
             ORDER BY b.start_time DESC",
            $user_id
        ));

        ob_start();
        include MCB_PLUGIN_DIR . 'templates/booking-list.php';
        return ob_get_clean();
    }

    public function doctor_schedule($atts) {
        // Implementation for doctor schedule display
    }
}
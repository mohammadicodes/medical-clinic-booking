<?php
class MCB_Ajax {
    public function __construct() {
        add_action('wp_ajax_mcb_get_available_slots', [$this, 'get_available_slots']);
        add_action('wp_ajax_nopriv_mcb_get_available_slots', [$this, 'get_available_slots']);
        
        add_action('wp_ajax_mcb_submit_booking', [$this, 'submit_booking']);
        add_action('wp_ajax_nopriv_mcb_submit_booking', [$this, 'submit_booking']);
    }

    public function get_available_slots() {
        check_ajax_referer('mcb_booking_nonce', 'nonce');
        
        $doctor_id = intval($_POST['doctor_id']);
        $service_id = intval($_POST['service_id']);
        $date = sanitize_text_field($_POST['date']);
        
        global $wpdb;
        $service = $wpdb->get_row($wpdb->prepare(
            "SELECT duration FROM {$wpdb->prefix}mcb_services WHERE id = %d",
            $service_id
        ));
        
        $doctor = $wpdb->get_row($wpdb->prepare(
            "SELECT availability FROM {$wpdb->prefix}mcb_doctors WHERE id = %d",
            $doctor_id
        ));
        
        $availability = maybe_unserialize($doctor->availability);
        $work_hours = $availability[$date] ?? $availability['default'] ?? [];
        
        $bookings = $wpdb->get_results($wpdb->prepare(
            "SELECT start_time, end_time 
             FROM {$wpdb->prefix}mcb_bookings 
             WHERE doctor_id = %d AND DATE(start_time) = %s",
            $doctor_id, $date
        ));
        
        $slots = $this->calculate_slots($work_hours, $bookings, $service->duration);
        
        wp_send_json_success($slots);
    }

    private function calculate_slots($work_hours, $bookings, $duration) {
        // Implementation to calculate available time slots
        // based on work hours, existing bookings, and service duration
    }

    public function submit_booking() {
        check_ajax_referer('mcb_booking_nonce', 'nonce');
        
        $data = [
            'service_id' => intval($_POST['service_id']),
            'doctor_id' => intval($_POST['doctor_id']),
            'patient_name' => sanitize_text_field($_POST['name']),
            'patient_email' => sanitize_email($_POST['email']),
            'patient_phone' => sanitize_text_field($_POST['phone']),
            'start_time' => sanitize_text_field($_POST['slot']),
            'end_time' => sanitize_text_field($_POST['end_slot']),
            'status' => 'pending',
            'notes' => sanitize_textarea_field($_POST['notes'])
        ];
        
        if (is_user_logged_in()) {
            $data['patient_id'] = get_current_user_id();
        }
        
        global $wpdb;
        $inserted = $wpdb->insert(
            "{$wpdb->prefix}mcb_bookings",
            $data,
            ['%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s']
        );
        
        if ($inserted) {
            $this->send_confirmation_email($data);
            wp_send_json_success(['message' => __('Booking successful!', 'medical-clinic-booking')]);
        } else {
            wp_send_json_error(['message' => __('Booking failed. Please try again.', 'medical-clinic-booking')]);
        }
    }

    private function send_confirmation_email($booking) {
        // Implementation for sending confirmation emails
    }
}
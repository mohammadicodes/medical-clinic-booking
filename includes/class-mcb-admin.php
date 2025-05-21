<?php
class MCB_Admin {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_pages']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_action('show_user_profile', [$this, 'add_doctor_fields']);
        add_action('edit_user_profile', [$this, 'add_doctor_fields']);
        add_action('personal_options_update', [$this, 'save_doctor_fields']);
        add_action('edit_user_profile_update', [$this, 'save_doctor_fields']);
    }

    public function add_admin_pages() {
        add_menu_page(
            __('Clinic Booking', 'medical-clinic-booking'),
            __('Clinic Booking', 'medical-clinic-booking'),
            'manage_options',
            'medical-clinic-booking',
            [$this, 'admin_dashboard'],
            'dashicons-calendar-alt',
            30
        );
        
        add_submenu_page(
            'medical-clinic-booking',
            __('Appointments', 'medical-clinic-booking'),
            __('Appointments', 'medical-clinic-booking'),
            'manage_options',
            'mcb-appointments',
            [$this, 'appointments_page']
        );
        
        add_submenu_page(
            'medical-clinic-booking',
            __('Services', 'medical-clinic-booking'),
            __('Services', 'medical-clinic-booking'),
            'manage_options',
            'mcb-services',
            [$this, 'services_page']
        );
        
        add_submenu_page(
            'medical-clinic-booking',
            __('Doctors', 'medical-clinic-booking'),
            __('Doctors', 'medical-clinic-booking'),
            'manage_options',
            'mcb-doctors',
            [$this, 'doctors_page']
        );
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'medical-clinic-booking') !== false) {
            wp_enqueue_style('mcb-admin', MCB_PLUGIN_URL . 'assets/css/admin.css', [], MCB_VERSION);
            wp_enqueue_script('mcb-admin', MCB_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], MCB_VERSION, true);
        }
    }

    public function admin_dashboard() {
        include MCB_PLUGIN_DIR . 'templates/admin/dashboard.php';
    }

    public function appointments_page() {
        include MCB_PLUGIN_DIR . 'templates/admin/appointments.php';
    }

    public function services_page() {
        include MCB_PLUGIN_DIR . 'templates/admin/services.php';
    }

    public function doctors_page() {
        include MCB_PLUGIN_DIR . 'templates/admin/doctors.php';
    }

    public function add_doctor_fields($user) {
        if (!current_user_can('edit_user', $user->ID)) return;
        
        $is_doctor = in_array('doctor', (array)$user->roles);
        if (!$is_doctor) return;
        
        global $wpdb;
        $doctor = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mcb_doctors WHERE user_id = %d",
            $user->ID
        ));
        
        include MCB_PLUGIN_DIR . 'templates/admin/doctor-profile.php';
    }

    public function save_doctor_fields($user_id) {
        if (!current_user_can('edit_user', $user_id)) return false;
        
        global $wpdb;
        
        $data = [
            'user_id' => $user_id,
            'specialty' => sanitize_text_field($_POST['mcb_specialty']),
            'availability' => maybe_serialize($_POST['mcb_availability'])
        ];
        
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}mcb_doctors WHERE user_id = %d",
            $user_id
        ));
        
        if ($exists) {
            $wpdb->update(
                "{$wpdb->prefix}mcb_doctors",
                $data,
                ['user_id' => $user_id],
                ['%d', '%s', '%s'],
                ['%d']
            );
        } else {
            $wpdb->insert(
                "{$wpdb->prefix}mcb_doctors",
                $data,
                ['%d', '%s', '%s']
            );
        }
    }
}
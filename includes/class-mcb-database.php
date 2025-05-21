<?php
class MCB_Database {
    public static function activate() {
        self::create_tables();
        self::create_pages();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    private static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = [
            "CREATE TABLE {$wpdb->prefix}mcb_services (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                name varchar(100) NOT NULL,
                duration int NOT NULL DEFAULT 30,
                price decimal(10,2) DEFAULT 0.00,
                description text,
                PRIMARY KEY (id)
            ) $charset_collate;",
            
            "CREATE TABLE {$wpdb->prefix}mcb_doctors (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                user_id bigint(20) NOT NULL,
                specialty varchar(100),
                availability text,
                PRIMARY KEY (id)
            ) $charset_collate;",
            
            "CREATE TABLE {$wpdb->prefix}mcb_bookings (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                service_id mediumint(9) NOT NULL,
                doctor_id mediumint(9) NOT NULL,
                patient_id bigint(20),
                patient_name varchar(100) NOT NULL,
                patient_email varchar(100) NOT NULL,
                patient_phone varchar(20),
                start_time datetime NOT NULL,
                end_time datetime NOT NULL,
                status varchar(20) DEFAULT 'pending',
                notes text,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) $charset_collate;"
        ];

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    private static function create_pages() {
        $pages = [
            'book-appointment' => [
                'title' => 'Book Appointment',
                'content' => '[medical_booking_form]'
            ],
            'my-appointments' => [
                'title' => 'My Appointments',
                'content' => '[medical_booking_list]'
            ]
        ];

        foreach ($pages as $slug => $page) {
            if (!get_page_by_path($slug)) {
                wp_insert_post([
                    'post_title' => $page['title'],
                    'post_name' => $slug,
                    'post_content' => $page['content'],
                    'post_status' => 'publish',
                    'post_type' => 'page'
                ]);
            }
        }
    }
}
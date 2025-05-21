<?php
class MCB_Post_Types {
    public function __construct() {
        add_action('init', [$this, 'register_post_types']);
        add_action('init', [$this, 'register_taxonomies']);
    }

    public function register_post_types() {
        // Services post type
        register_post_type('medical_service',
            [
                'labels' => [
                    'name' => __('Services', 'medical-clinic-booking'),
                    'singular_name' => __('Service', 'medical-clinic-booking')
                ],
                'public' => true,
                'has_archive' => true,
                'rewrite' => ['slug' => 'services'],
                'supports' => ['title', 'editor', 'thumbnail'],
                'menu_icon' => 'dashicons-heart',
                'show_in_rest' => true
            ]
        );
    }

    public function register_taxonomies() {
        register_taxonomy('medical_specialty', ['user'], [
            'labels' => [
                'name' => __('Specialties', 'medical-clinic-booking'),
                'singular_name' => __('Specialty', 'medical-clinic-booking')
            ],
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true
        ]);
    }
}
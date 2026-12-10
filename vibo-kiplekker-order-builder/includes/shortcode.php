<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    wp_register_style('vibo-ob', VIBO_OB_URL . 'assets/css/stepper.css', [], (string) filemtime(VIBO_OB_PATH . 'assets/css/stepper.css'));
    wp_register_script('vibo-ob', VIBO_OB_URL . 'assets/js/stepper.js', [], (string) filemtime(VIBO_OB_PATH . 'assets/js/stepper.js'), true);
    // Load the small stylesheet early for standard shortcode pages.
    if (is_singular() && has_shortcode((string) get_post_field('post_content', get_queried_object_id()), 'vibo_order_builder')) {
        wp_enqueue_style('vibo-ob');
    }
});

add_shortcode('vibo_order_builder', static function () {
    wp_enqueue_style('vibo-ob');
    wp_enqueue_script('vibo-ob');
    $instance = wp_unique_id('vibo-ob-');
    ob_start();
    require VIBO_OB_PATH . 'templates/stepper.php';
    return ob_get_clean();
});

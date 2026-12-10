<?php
/**
 * Plugin Name: VIBO Kiplekker Order Builder
 * Description: Menu builder for a guided WooCommerce ordering experience.
 * Version: 0.4.2
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: vibo-order-builder
 */
defined('ABSPATH') || exit;

define('VIBO_OB_PATH', plugin_dir_path(__FILE__));
define('VIBO_OB_URL', plugin_dir_url(__FILE__));
add_action('plugins_loaded', static function () {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', static function () {
            if (current_user_can('activate_plugins')) {
                echo '<div class="notice notice-warning"><p>VIBO Order Builder requires WooCommerce.</p></div>';
            }
        });
        return;
    }
    require_once VIBO_OB_PATH . 'includes/shortcode.php';
    require_once VIBO_OB_PATH . 'includes/products.php';
    require_once VIBO_OB_PATH . 'includes/cart.php';
});

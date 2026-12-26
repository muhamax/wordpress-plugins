<?php
/**
 * Plugin Name: Admin Night Mode
 * Description: A standalone charcoal dark mode for the WordPress admin area, including WooCommerce screens.
 * Version: 1.0.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Independent plugin
 * Text Domain: admin-night-mode
 */

if (!defined('ABSPATH')) {
    exit;
}

final class Admin_Night_Mode {
    const META_KEY = 'anm_dark_mode';
    const NONCE_ACTION = 'anm_toggle_mode';

    public function __construct() {
        add_filter('admin_body_class', array($this, 'body_class'));
        add_action('admin_bar_menu', array($this, 'admin_bar_button'), 100);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_ajax_anm_toggle_mode', array($this, 'ajax_toggle_mode'));
    }

    private function is_enabled() {
        return get_user_meta(get_current_user_id(), self::META_KEY, true) === '1';
    }

    public function body_class($classes) {
        if ($this->is_enabled()) {
            $classes .= ' anm-dark-mode';
        }
        return $classes;
    }

    public function admin_bar_button($wp_admin_bar) {
        if (!is_admin() || !current_user_can('read')) {
            return;
        }

        $enabled = $this->is_enabled();
        $wp_admin_bar->add_node(array(
            'id'    => 'anm-toggle',
            'title' => $enabled ? 'حالت روشن' : 'حالت شب',
            'href'  => '#',
            'meta'  => array(
                'class' => 'anm-toggle-node',
                'title' => $enabled ? 'تغییر به حالت روشن' : 'تغییر به حالت شب',
            ),
        ));
    }

    public function enqueue_assets() {
        $url = plugin_dir_url(__FILE__);
        wp_enqueue_style('admin-night-mode', $url . 'assets/admin-night-mode.css', array(), '1.0.0');
        wp_enqueue_script('admin-night-mode', $url . 'assets/admin-night-mode.js', array('jquery'), '1.0.0', true);
        wp_localize_script('admin-night-mode', 'ANMSettings', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce(self::NONCE_ACTION),
            'strings' => array(
                'dark'  => 'حالت شب',
                'light' => 'حالت روشن',
                'error' => 'ذخیره تنظیم حالت نمایش انجام نشد.',
            ),
        ));
    }

    public function ajax_toggle_mode() {
        check_ajax_referer(self::NONCE_ACTION, 'nonce');

        if (!current_user_can('read')) {
            wp_send_json_error(array('message' => 'اجازه دسترسی ندارید.'), 403);
        }

        $enabled = isset($_POST['enabled']) && sanitize_text_field(wp_unslash($_POST['enabled'])) === '1';
        update_user_meta(get_current_user_id(), self::META_KEY, $enabled ? '1' : '0');

        wp_send_json_success(array('enabled' => $enabled));
    }
}

new Admin_Night_Mode();

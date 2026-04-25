<?php
namespace AdvancedDuplicate;

if (!defined('ABSPATH')) exit;

class Core {

    private static $instance = null;

    public static function get_instance() {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {

        $this->includes();
        $this->init_hooks();
    }

    private function includes() {
        require_once ADP_PATH . 'includes/class-adp-settings.php';
        require_once ADP_PATH . 'includes/class-adp-duplicate.php';
    }

    private function init_hooks() {
        add_action('plugins_loaded', [$this, 'load_textdomain']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
    }

    public function enqueue_scripts() {
        wp_enqueue_script(
            'adp-admin-js',
            ADP_URL . 'assets/adp-admin.js',
            ['jquery'],
            ADP_VERSION,
            true
        );
        
        wp_localize_script('adp-admin-js', 'adp_ajax', [
            'ajax_url' => admin_url('admin-ajax.php')
        ]);
    }

    public function load_textdomain() {
        load_plugin_textdomain(
            'advanced-duplicate',
            false,
            basename(dirname(__FILE__, 2)) . '/languages'
        );
    }
}
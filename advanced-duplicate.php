<?php
/**
 * Plugin Name: Advanced Duplicate
 * Description: Professional duplicate plugin for posts, pages & CPTs.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: MN Shariff
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: advanced-duplicate
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ADP_VERSION', '1.0.0');
define('ADP_PATH', plugin_dir_path(__FILE__));
define('ADP_URL', plugin_dir_url(__FILE__));

require_once ADP_PATH . 'includes/class-adp-core.php';

function adp_init() {
    return \AdvancedDuplicate\Core::get_instance();
}

adp_init();
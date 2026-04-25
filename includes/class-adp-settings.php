<?php
namespace AdvancedDuplicate;

if (!defined('ABSPATH')) exit;

class Settings {

    public function __construct() {

        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'register']);
    }

    public function menu() {
        add_options_page(
            __('Duplicate Settings', 'advanced-duplicate'),
            __('Duplicate Settings', 'advanced-duplicate'),
            'manage_options',
            'adp-settings',
            [$this, 'page']
        );
    }

    public function register() {

        register_setting('adp_group', 'adp_suffix', 'sanitize_text_field');
        register_setting('adp_group', 'adp_status', 'sanitize_text_field');

        add_settings_section('adp_section', '', null, 'adp-settings');

        add_settings_field('adp_suffix', __('Title Suffix', 'advanced-duplicate'), function () {
            $value = get_option('adp_suffix', '(Copy)');
            echo '<input type="text" name="adp_suffix" value="' . esc_attr($value) . '" />';
        }, 'adp-settings', 'adp_section');

        add_settings_field('adp_status', __('Duplicate Status', 'advanced-duplicate'), function () {
            $value = get_option('adp_status', 'draft');
            ?>
            <select name="adp_status">
                <option value="draft" <?php selected($value, 'draft'); ?>>Draft</option>
                <option value="publish" <?php selected($value, 'publish'); ?>>Publish</option>
                <option value="inherit" <?php selected($value, 'inherit'); ?>>Same as Original</option>
            </select>
            <?php
        }, 'adp-settings', 'adp_section');
    }

    public function page() {
        ?>
        <div class="wrap">
        <h1><?php echo esc_html__('Duplicate Settings', 'advanced-duplicate'); ?></h1>
                    <form method="post" action="options.php">
                <?php
                settings_fields('adp_group');
                do_settings_sections('adp-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

new Settings();
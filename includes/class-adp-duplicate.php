<?php
namespace AdvancedDuplicate;

if (!defined('ABSPATH')) exit;

class Duplicate {

    public function __construct() {

        add_filter('post_row_actions', [$this, 'add_link'], 10, 2);
        add_filter('page_row_actions', [$this, 'add_link'], 10, 2);
    
        // Apply bulk action to all public post types
        add_action('admin_init', [$this, 'register_bulk_actions']);
    
        add_action('admin_action_adp_duplicate', [$this, 'handle_duplicate']);
        add_action('wp_ajax_adp_quick_duplicate', [$this, 'ajax_quick_duplicate']);
    
        add_action('admin_notices', [$this, 'notice']);
    }

    
    public function add_link($actions, $post) {

        // Skip attachments as they require physical file cloning
        if ($post->post_type === 'attachment' || !current_user_can('edit_post', $post->ID)) {
            return $actions;
        }

        $url = wp_nonce_url(
            admin_url('admin.php?action=adp_duplicate&post=' . $post->ID),
            'adp_duplicate_nonce'
        );
        
        $nonce = wp_create_nonce('adp_duplicate_nonce');

        $actions['duplicate'] = '<a href="' . esc_url($url) . '" class="adp-quick-duplicate" data-nonce="' . esc_attr($nonce) . '" data-post="' . esc_attr($post->ID) . '">' .
            esc_html__('Duplicate', 'advanced-duplicate') . '</a>';

        return $actions;
    }

    public function register_bulk_actions() {

        // Target any post type that has a UI list in the admin panel
        $post_types = get_post_types(['show_ui' => true], 'names');
    
        foreach ($post_types as $post_type) {
            
            // Skip attachments
            if ($post_type === 'attachment') continue;
    
            add_filter("bulk_actions-edit-{$post_type}", function($actions) {
                $actions['adp_bulk_duplicate'] = __('Duplicate', 'advanced-duplicate');
                return $actions;
            });
    
            add_filter("handle_bulk_actions-edit-{$post_type}", function($redirect, $action, $post_ids) {
    
                if ($action !== 'adp_bulk_duplicate') {
                    return $redirect;
                }
    
                foreach ($post_ids as $post_id) {
                    if (current_user_can('edit_post', $post_id)) {
                        $this->duplicate_post($post_id);
                    }
                }
    
                return add_query_arg(
                    'adp_bulk',
                    count($post_ids),
                    $redirect
                );
    
            }, 10, 3);
        }
    }

    public function duplicate_post($post_id) {

        $post = get_post($post_id);
        if (!$post) return;

        $suffix = get_option('adp_suffix', '(Copy)');
        $status_opt = get_option('adp_status', 'draft');
        $status = $status_opt === 'inherit' ? $post->post_status : $status_opt;

        $new_post_id = wp_insert_post([
            'post_title'   => $post->post_title . ' ' . $suffix,
            'post_content' => $post->post_content,
            'post_excerpt' => $post->post_excerpt,
            'post_status'  => $status,
            'post_type'    => $post->post_type,
            'post_author'  => get_current_user_id(),
        ]);

        // Meta
        $meta = get_post_meta($post_id);
        
        // Fields to explicitly ignore across all items to prevent ID/Stats duplication
        $ignore_keys = ['_sku', 'total_sales', '_wc_average_rating', '_wc_review_count'];
        
        foreach ($meta as $key => $values) {
            
            if (in_array($key, $ignore_keys, true)) {
                continue;
            }
            foreach ($values as $value) {
                add_post_meta($new_post_id, wp_slash($key), wp_slash(maybe_unserialize($value)));
            }
        }

        // Taxonomies
        $taxes = get_object_taxonomies($post->post_type);
        foreach ($taxes as $tax) {
            $terms = wp_get_object_terms($post_id, $tax, ['fields' => 'ids']);
            wp_set_object_terms($new_post_id, $terms, $tax);
        }

        // Featured image
        $thumb = get_post_thumbnail_id($post_id);
        if ($thumb) set_post_thumbnail($new_post_id, $thumb);

        return $new_post_id;
    }

    public function handle_duplicate() {

        if (!isset($_GET['_wpnonce']) || 
            !wp_verify_nonce(
                sanitize_text_field(wp_unslash($_GET['_wpnonce'])),
                'adp_duplicate_nonce'
            )
        ) {
            wp_die(esc_html__('Security check failed', 'advanced-duplicate'));
        }
    
        if (!isset($_GET['post'])) {
            return;
        }
    
        $post_id = absint($_GET['post']);
    
        if (!$post_id || !current_user_can('edit_post', $post_id)) {
            wp_die(esc_html__('Permission denied', 'advanced-duplicate'));
        }
    
        $new_post_id = $this->duplicate_post($post_id);
    
        if ($new_post_id) {
            wp_safe_redirect(
                add_query_arg(
                    ['action' => 'edit', 'post' => $new_post_id, 'adp' => 1],
                    admin_url('post.php')
                )
            );
            exit;
        }
    }
    
    public function ajax_quick_duplicate() {

        check_ajax_referer('adp_duplicate_nonce', 'nonce');

        $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;

        if (!$post_id || !current_user_can('edit_post', $post_id)) {
            wp_send_json_error(['message' => esc_html__('Permission denied', 'advanced-duplicate')]);
        }

        $new_post_id = $this->duplicate_post($post_id);

        if ($new_post_id) {
            wp_send_json_success(['message' => esc_html__('Post duplicated successfully!', 'advanced-duplicate')]);
        } else {
            wp_send_json_error(['message' => esc_html__('Duplication failed', 'advanced-duplicate')]);
        }
    }

    public function bulk_action($actions) {
        $actions['adp_bulk_duplicate'] = esc_html__('Duplicate', 'advanced-duplicate');
        return $actions;
    }

    public function handle_bulk($redirect, $action, $post_ids) {

        if ($action !== 'adp_bulk_duplicate') return $redirect;

        foreach ($post_ids as $post_id) {
            if (current_user_can('edit_post', $post_id)) {
                $this->duplicate_post($post_id);
            }
        }

        return add_query_arg('adp_bulk', count($post_ids), $redirect);
    }

    public function notice() {

        if (isset($_GET['adp']) && absint($_GET['adp']) === 1) {
                        echo '<div class="notice notice-success is-dismissible"><p>' .
                esc_html__('Post duplicated successfully!', 'advanced-duplicate') .
                '</p></div>';
        }

        if (isset($_GET['adp_bulk'])) {
            $count = absint($_GET['adp_bulk']);
            echo '<div class="notice notice-success is-dismissible"><p>' .
            sprintf(esc_html__('%d posts duplicated successfully!', 'advanced-duplicate'), $count) .
            '</p></div>';
        }
    }
}

new Duplicate();
<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('adp_suffix');
delete_option('adp_status');
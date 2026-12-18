<?php
/**
 * Plugin Name: Local Development Safety
 * Description: Prevents outgoing WordPress emails in local environments.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (wp_get_environment_type() !== 'local') {
    return;
}

add_filter('pre_wp_mail', static function ($return) {
    return true;
}, PHP_INT_MAX);
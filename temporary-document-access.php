<?php

declare(strict_types=1);

/**
 * Plugin Name: Temporary Document Access
 * Description: Adds a private Documents section with temporary token-based access links.
 * Version: 1.0.0
 * Author: Dmytro Kolisnyk
 * Requires PHP: 8.2
 * Text Domain: temporary-document-access
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TDA_PLUGIN_FILE', __FILE__);
define('TDA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TDA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TDA_PLUGIN_VERSION', '1.0.0');

require_once TDA_PLUGIN_DIR . 'includes/class-plugin.php';

add_action('plugins_loaded', static function (): void {
    Temporary_Document_Access\Plugin::init();
});
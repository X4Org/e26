<?php
/**
 * Plugin Name: eat-26-skin
 * Plugin URI: https://eat-26.com
 * Description: Official Site Widget Skin over PHP Item Answers and Summaries. Install beside the old Plugin; live traffic stays on the embed until Cutover.
 * Version: 1.0.1
 * Author: eat-26.com
 * Requires PHP: 7.2
 */

if (!defined('ABSPATH')) {
    exit;
}

define('EAT26_SKIN_FILE', __FILE__);
define('EAT26_SKIN_DIR', plugin_dir_path(__FILE__));

require_once EAT26_SKIN_DIR . 'includes/Autoload.php';
Eat26Skin\Autoload::register();

register_activation_hook(__FILE__, [Eat26Skin\Plugin::class, 'activate']);
add_action('plugins_loaded', [Eat26Skin\Plugin::class, 'boot']);

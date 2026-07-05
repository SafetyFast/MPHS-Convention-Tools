<?php
declare(strict_types=1);

/**
 * Plugin Name: Convention Tools
 * Description: Convention management tools for Event Tickets Plus.
 * Version: 3.0.0-alpha.1
 * Author: Robert Drummond
 * License: GPL2+
 */

defined('ABSPATH') || exit;

define('CT_VERSION', '3.0.0-alpha.1');
define('CT_PLUGIN_FILE', __FILE__);
define('CT_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('CT_PLUGIN_URL', plugin_dir_url(__FILE__));

require CT_PLUGIN_PATH . 'includes/Core/Autoloader.php';

ConventionTools\Core\Autoloader::register();

ConventionTools\Core\Plugin::boot();
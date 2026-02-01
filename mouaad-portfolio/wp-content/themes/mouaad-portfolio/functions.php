<?php

/**
 * Mouaad Portfolio Theme
 *
 * @package Mouaad_Portfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MP_THEME_DIR', get_template_directory());
define('MP_THEME_DIR_URI', get_template_directory_uri());
define('MP_THEME_VERSION', wp_get_theme()->get('Version'));
define('MP_TEXT_DOMAIN', 'mouaad-portfolio');

add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

require_once MP_THEME_DIR . '/include/functions/helpers.php';
require_once MP_THEME_DIR . '/include/classes/Autoloader.php';
new MP\Autoloader('MP', MP_THEME_DIR . '/include/classes');

(MP\Bootstrap::instance())->loadSiteConfig()->boot();

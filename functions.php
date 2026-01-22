<?php
/**
 * Neonanime
 */

if (!defined('ABSPATH')) exit;

define('ANIME_THEME_DIR', get_template_directory());
define('ANIME_THEME_URI', get_template_directory_uri());
define('ANIME_VERSION', '1.0.0');
/*
|--------------------------------------------------------------------------
| CORE - Configuración del theme
|--------------------------------------------------------------------------
*/
add_action('after_setup_theme', 'anime_theme_setup');
function anime_theme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
}

/*
|--------------------------------------------------------------------------
| INCLUDES
|--------------------------------------------------------------------------
*/


require_once ANIME_THEME_DIR . '/includes/post-types/anime.php';
require_once ANIME_THEME_DIR . '/includes/post-types/temporada.php';
require_once ANIME_THEME_DIR . '/includes/post-types/episodio.php';
require_once ANIME_THEME_DIR . '/includes/taxonomies/generos.php';
require_once ANIME_THEME_DIR . '/includes/taxonomies/tipos.php';
require_once ANIME_THEME_DIR . '/includes/taxonomies/estados.php';
require_once ANIME_THEME_DIR . '/includes/meta-boxes/anime-meta.php';
require_once ANIME_THEME_DIR . '/includes/meta-boxes/temporada-meta.php';
require_once ANIME_THEME_DIR . '/includes/meta-boxes/episodio-meta.php';
require_once ANIME_THEME_DIR . '/includes/scripts.php';
require_once ANIME_THEME_DIR . '/includes/theme-hooks.php';
if (is_admin()) {
    require_once ANIME_THEME_DIR . '/includes/admin/disable-features.php';
    require_once ANIME_THEME_DIR . '/includes/admin/bulk-generator.php';
    require_once ANIME_THEME_DIR . '/includes/admin/admin-columns.php';
    require_once ANIME_THEME_DIR . '/includes/theme-options/admin-init.php';
}


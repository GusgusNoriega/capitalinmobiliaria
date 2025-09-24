<?php
// Activar soporte para miniaturas
define('GN_THEME_DIR', get_stylesheet_directory());
define('GN_THEME_URI', get_stylesheet_directory_uri());
define('GN_VERSION',   wp_get_theme()->get('Version') ?: '1.0.0');


add_theme_support('post-thumbnails');


// Cargar estilos y scripts
function inmobiliaria_enqueue_scripts() {
    wp_enqueue_style('style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'inmobiliaria_enqueue_scripts');


// Cargar todo lo de /funciones
function gn_load_functions_dir( $dir ) {
    if ( ! is_dir( $dir ) ) return;

    $files = glob( trailingslashit($dir) . '*.php' );
    if ( empty($files) ) return;

    natcasesort($files); // orden natural (respeta 00-,10-…)
    foreach ( $files as $file ) {
        $base = basename($file);
        if ( $base[0] === '.' || $base[0] === '_' ) continue;
        require_once $file;
    }
}

gn_load_functions_dir( GN_THEME_DIR . '/funciones' );

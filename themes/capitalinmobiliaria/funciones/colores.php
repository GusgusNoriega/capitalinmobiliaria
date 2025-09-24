<?php
// 1) CUSTOMIZER: crea una sección y varios ajustes/controles de color
function inmobiliaria_customize_register( $wp_customize ) {

    $wp_customize->add_section('colores_tema', [
        'title'    => __('Colores del tema', 'inmobiliaria-gn'),
        'priority' => 30,
    ]);

    // Define aquí todos los colores que quieras manejar
   $colors = [
    'color_principal' => ['label' => __('Color principal', 'inmobiliaria-gn'), 'default' => '#09a8dd'],
    'btn_bg'          => ['label' => __('Botón: fondo', 'inmobiliaria-gn'),    'default' => '#09a8dd'],
    'btn_text'        => ['label' => __('Botón: texto', 'inmobiliaria-gn'),    'default' => '#ffffff'],
    'btn_bg_hover'    => ['label' => __('Botón: fondo (hover)', 'inmobiliaria-gn'), 'default' => '#ffffff'],
    'bg_tabs'    => ['label' => __('Fondo para tabs', 'inmobiliaria-gn'), 'default' => '#eaf4fe'],
    ];

    foreach ( $colors as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'transport'         => 'postMessage',           // vista previa sin recargar
            'sanitize_callback' => 'sanitize_hex_color',    // seguridad
        ]);

        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $id . '_control',
            [
                'label'    => $cfg['label'],
                'section'  => 'colores_tema',
                'settings' => $id,
            ]
        ));
    }
}
add_action('customize_register', 'inmobiliaria_customize_register');

// Output de color principal (CSS + JS) en una sola función
function inmobiliaria_setup_brand_color_assets() {
    // Encola tu hoja principal (o la que uses como base)
    wp_enqueue_style('inmobiliaria-style', get_stylesheet_uri(), [], null);

    // Genera CSS inline con la variable y utilidades
    $color  = sanitize_hex_color( get_theme_mod('color_principal', '#09a8dd') ) ?: '#09a8dd';
    $color2 = sanitize_hex_color( get_theme_mod('btn_bg_hover', '#ffffff') ) ?: '#ffffff';
    $color3 = sanitize_hex_color( get_theme_mod('btn_text', '#ffffff') ) ?: '#ffffff';
    $color4 = sanitize_hex_color( get_theme_mod('btn_bg', '#09a8dd') ) ?: '#09a8dd';
    $color5 = sanitize_hex_color( get_theme_mod('bg_tabs', '#eaf4fe') ) ?: '#eaf4fe';

    $custom_css = "
        :root { 
            --color-principal: {$color};
            --btn-bg-hover: {$color2};
            --btn-text: {$color3};
            --btn-bg: {$color4};
            --bg-tabs: {$color5};
         }
        
    ";
    wp_add_inline_style('inmobiliaria-style', $custom_css);

    // Encola tu JS y pásale el color sin imprimir <script> manualmente
    wp_enqueue_script('inmobiliaria-main', get_template_directory_uri() . '/js/main.js', [], null, true);
    wp_localize_script('inmobiliaria-main', 'InmoTheme', [
        'colorPrincipal' => $color,
    ]);
}
add_action('wp_enqueue_scripts', 'inmobiliaria_setup_brand_color_assets');

function inmobiliaria_customize_preview_js() {
  wp_enqueue_script(
    'inmobiliaria-customize-preview',
    get_template_directory_uri() . '/js/customize-preview.js',
    ['customize-preview'],
    wp_get_theme()->get('Version'),
    true
  );
}
add_action('customize_preview_init', 'inmobiliaria_customize_preview_js');
<?php
// 1) CUSTOMIZER: crea una sección y varios ajustes/controles de tipografía
function inmobiliaria_tipografia_customize_register( $wp_customize ) {

    $wp_customize->add_section('tipografia_tema', [
        'title'    => __('Tipografía del tema', 'inmobiliaria-gn'),
        'priority' => 31, // Después de colores
    ]);

    // Fuente principal
    $wp_customize->add_setting( 'fuente_principal', [
        'default'           => 'Philosopher',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control( 'fuente_principal_control', [
        'label'    => __('Fuente principal', 'inmobiliaria-gn'),
        'section'  => 'tipografia_tema',
        'settings' => 'fuente_principal',
        'type'     => 'select',
        'choices'  => [
            'Philosopher' => 'Philosopher',
            'Poppins'     => 'Poppins',
            'Inter'       => 'Inter',
        ],
    ]);

    // Fuente secundaria
    $wp_customize->add_setting( 'fuente_secundaria', [
        'default'           => 'Inter',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control( 'fuente_secundaria_control', [
        'label'    => __('Fuente secundaria', 'inmobiliaria-gn'),
        'section'  => 'tipografia_tema',
        'settings' => 'fuente_secundaria',
        'type'     => 'select',
        'choices'  => [
            'Philosopher' => 'Philosopher',
            'Poppins'     => 'Poppins',
            'Inter'       => 'Inter',
        ],
    ]);

    // Fuente adicional
    $wp_customize->add_setting( 'fuente_adicional', [
        'default'           => 'Poppins',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control( 'fuente_adicional_control', [
        'label'    => __('Fuente adicional', 'inmobiliaria-gn'),
        'section'  => 'tipografia_tema',
        'settings' => 'fuente_adicional',
        'type'     => 'select',
        'choices'  => [
            'Philosopher' => 'Philosopher',
            'Poppins'     => 'Poppins',
            'Inter'       => 'Inter',
        ],
    ]);

    // Tamaños de fuente para etiquetas
    $sizes = [
        'tamano_h1' => ['label' => __('Tamaño H1 (px)', 'inmobiliaria-gn'), 'default' => '48'],
        'tamano_h2' => ['label' => __('Tamaño H2 (px)', 'inmobiliaria-gn'), 'default' => '40'],
        'tamano_h3' => ['label' => __('Tamaño H3 (px)', 'inmobiliaria-gn'), 'default' => '32'],
        'tamano_h4' => ['label' => __('Tamaño H4 (px)', 'inmobiliaria-gn'), 'default' => '24'],
        'tamano_h5' => ['label' => __('Tamaño H5 (px)', 'inmobiliaria-gn'), 'default' => '20'],
        'tamano_h6' => ['label' => __('Tamaño H6 (px)', 'inmobiliaria-gn'), 'default' => '16'],
        'tamano_p'  => ['label' => __('Tamaño Párrafo (px)', 'inmobiliaria-gn'), 'default' => '16'],
    ];

    foreach ( $sizes as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'transport'         => 'postMessage',
            'sanitize_callback' => 'absint', // Solo números positivos
        ]);

        $wp_customize->add_control( $id . '_control', [
            'label'    => $cfg['label'],
            'section'  => 'tipografia_tema',
            'settings' => $id,
            'type'     => 'number',
            'input_attrs' => [
                'min' => 10,
                'max' => 100,
                'step' => 1,
            ],
        ]);
    }
}
add_action('customize_register', 'inmobiliaria_tipografia_customize_register');

// Output de tipografía (CSS + JS) en una sola función
function inmobiliaria_setup_tipografia_assets() {
    // Genera CSS inline con la variable y utilidades
    $fuente = sanitize_text_field( get_theme_mod('fuente_principal', 'Philosopher') ) ?: 'Philosopher';
    $fuente_secundaria = sanitize_text_field( get_theme_mod('fuente_secundaria', 'Inter') ) ?: 'Inter';
    $fuente_adicional = sanitize_text_field( get_theme_mod('fuente_adicional', 'Poppins') ) ?: 'Poppins';
    $tamano_h1 = absint( get_theme_mod('tamano_h1', 48) ) ?: 48;
    $tamano_h2 = absint( get_theme_mod('tamano_h2', 40) ) ?: 40;
    $tamano_h3 = absint( get_theme_mod('tamano_h3', 32) ) ?: 32;
    $tamano_h4 = absint( get_theme_mod('tamano_h4', 24) ) ?: 24;
    $tamano_h5 = absint( get_theme_mod('tamano_h5', 20) ) ?: 20;
    $tamano_h6 = absint( get_theme_mod('tamano_h6', 16) ) ?: 16;
    $tamano_p = absint( get_theme_mod('tamano_p', 16) ) ?: 16;

    $custom_css = "
        :root {
            --font-principal: '{$fuente}', sans-serif;
            --font-secundaria: '{$fuente_secundaria}', sans-serif;
            --font-adicional: '{$fuente_adicional}', sans-serif;
            --size-h1: {$tamano_h1}px;
            --size-h2: {$tamano_h2}px;
            --size-h3: {$tamano_h3}px;
            --size-h4: {$tamano_h4}px;
            --size-h5: {$tamano_h5}px;
            --size-h6: {$tamano_h6}px;
            --size-p: {$tamano_p}px;
        }

        body {
            font-family: var(--font-principal);
        }

        h1 {
            font-size: var(--size-h1);
        }

        h2 {
            font-size: var(--size-h2);
        }

        h3 {
            font-size: var(--size-h3);
        }

        h4 {
            font-size: var(--size-h4);
        }

        h5 {
            font-size: var(--size-h5);
        }

        h6 {
            font-size: var(--size-h6);
        }

        p {
            font-size: var(--size-p);
        }

        /* Clases dinámicas para fuentes */
        .font-principal {
            font-family: var(--font-principal);
        }
        .font-secundaria {
            font-family: var(--font-secundaria);
        }
        .font-adicional {
            font-family: var(--font-adicional);
        }

        /* Clases dinámicas para tamaños */
        .text-h1 { font-size: var(--size-h1); }
        .text-h2 { font-size: var(--size-h2); }
        .text-h3 { font-size: var(--size-h3); }
        .text-h4 { font-size: var(--size-h4); }
        .text-h5 { font-size: var(--size-h5); }
        .text-h6 { font-size: var(--size-h6); }
        .text-p { font-size: var(--size-p); }
    ";
    wp_add_inline_style('style', $custom_css);

    // Encola tu JS y pásale el color sin imprimir <script> manualmente
    wp_enqueue_script('inmobiliaria-main', get_template_directory_uri() . '/js/main.js', [], null, true);
    wp_localize_script('inmobiliaria-main', 'InmoTheme', [
        'fuentePrincipal' => $fuente,
    ]);
}
add_action('wp_enqueue_scripts', 'inmobiliaria_setup_tipografia_assets');

function inmobiliaria_tipografia_customize_preview_js() {
  wp_enqueue_script(
    'inmobiliaria-tipografia-customize-preview',
    get_template_directory_uri() . '/js/customize-preview.js',
    ['customize-preview'],
    wp_get_theme()->get('Version'),
    true
  );
}
add_action('customize_preview_init', 'inmobiliaria_tipografia_customize_preview_js');
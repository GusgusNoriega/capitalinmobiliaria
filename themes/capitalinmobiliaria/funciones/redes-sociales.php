<?php
// Crear página de opciones si no existe
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Opciones del Tema',
        'menu_title' => 'Opciones del Tema',
        'menu_slug'  => 'opciones-tema',
        'capability' => 'edit_posts',
        'redirect'   => false
    ));
}

// Registrar campos ACF para redes sociales
if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_redes_sociales',
        'title' => 'Redes Sociales',
        'fields' => array(
            array(
                'key' => 'field_redes_sociales_repeater',
                'label' => 'Redes Sociales',
                'name' => 'redes_sociales',
                'type' => 'repeater',
                'instructions' => 'Agrega las redes sociales que deseas mostrar en el footer. Si no agregas ninguna, se mostrarán las predeterminadas.',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'collapsed' => '',
                'min' => 0,
                'max' => 0,
                'layout' => 'table',
                'button_label' => 'Agregar Red Social',
                'sub_fields' => array(
                    array(
                        'key' => 'field_red_social_nombre',
                        'label' => 'Nombre',
                        'name' => 'nombre',
                        'type' => 'text',
                        'instructions' => 'Ej: Facebook, Instagram, etc.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '30',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_red_social_icono',
                        'label' => 'Icono (Código SVG)',
                        'name' => 'icono',
                        'type' => 'textarea',
                        'instructions' => 'Pega el código SVG del icono de la red social.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '35',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '<svg>...</svg>',
                        'maxlength' => '',
                        'rows' => 4,
                        'new_lines' => '',
                    ),
                    array(
                        'key' => 'field_red_social_enlace',
                        'label' => 'Enlace',
                        'name' => 'enlace',
                        'type' => 'url',
                        'instructions' => 'URL de la red social.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '35',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => 'https://',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'opciones-tema',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => 'Configura las redes sociales del footer.',
    ));
}
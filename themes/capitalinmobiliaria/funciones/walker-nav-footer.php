<?php
if ( ! defined('ABSPATH') ) exit;

class GN_Walker_Nav_Footer extends Walker_Nav_Menu {

    /**
     * Asegura que $args->has_children esté seteado correctamente.
     */
    public function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = '' ) {
        $id_field = $this->db_fields['id'];
        if ( isset($args[0]) && is_object($args[0]) ) {
            $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
        }
        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

    /**
     * Abre el contenedor UL para los subitems de una sección.
     * Solo necesitamos este UL para depth=0 (los hijos directos).
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        // Solo generamos UL para hijos del top-level
        if ( $depth === 0 ) {
            $output .= "\n<ul class=\"mt-6 space-y-4 text-[16px]\">\n";
        } else {
            // Si alguna vez necesitas más niveles, puedes manejar aquí otros ULs
            $output .= "\n<ul>\n";
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= "</ul>\n";
    }

    /**
     * Render de cada elemento
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $title = apply_filters('the_title', $item->title, $item->ID);

        // Atributos comunes para el <a> (para subitems)
        $atts = [
            'title'  => ! empty($item->attr_title) ? $item->attr_title : '',
            'target' => ! empty($item->target)     ? $item->target     : '',
            'rel'    => ! empty($item->xfn)        ? $item->xfn        : '',
            'href'   => ! empty($item->url)        ? $item->url        : '',
        ];

        // Detectar si tiene hijos
        $has_children = false;
        if ( isset($args->has_children) && $args->has_children ) {
            $has_children = true;
        } elseif ( ! empty($item->classes) && in_array('menu-item-has-children', (array) $item->classes, true) ) {
            $has_children = true;
        }

        if ( $depth === 0 ) {
            // SECCIÓN (título del bloque)
            // En tu markup el título es texto plano dentro de <h4>, sin enlace.
            $output .= '<div class="text-black">' . "\n";
            $output .= '  <h4 class="font-medium text-[16px]">' . esc_html($title) . '</h4>' . "\n";
            // El <ul> lo abre start_lvl() cuando empiecen los hijos
        } else {
            // SUBITEMS: <li><a class="block hover:text-gray-400">Texto</a></li>
            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( $value !== '' ) {
                    $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                    $attributes .= " {$attr}=\"{$value}\"";
                }
            }

            $output .= '<li><a' . $attributes . ' class="block hover:text-gray-400">' . esc_html($title) . '</a></li>' . "\n";
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            // Cerrar la sección completa aquí (después de que WP cierre el UL en end_lvl)
            $output .= "</div>\n";
        }
        // Para subitems, el cierre del <li> ya se hizo inline en start_el
    }
}
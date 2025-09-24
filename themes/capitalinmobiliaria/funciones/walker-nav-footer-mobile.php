<?php
if ( ! defined('ABSPATH') ) exit;

class GN_Walker_Nav_Footer_Mobile extends Walker_Nav_Menu {

    // Garantiza $args->has_children (evita el problema de detección de hijos).
    public function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = '' ) {
        $id_field = $this->db_fields['id'];
        if ( isset($args[0]) && is_object($args[0]) ) {
            $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
        }
        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

    // Abre el bloque de lista de subitems exactamente como lo necesitas
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        // Solo esperamos hijos directos del top-level (depth 0 -> hijos depth 1)
        if ( $depth === 0 ) {
            $output .= "\n  <div class=\"content\">\n";
            $output .= "    <div class=\"text-black\">\n";
            $output .= "      <ul class=\" space-y-4 text-[18px] px-1\">\n";
        } else {
            // Si alguna vez usas más niveles, puedes ajustar aquí:
            $output .= "\n<ul>\n";
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= "      </ul>\n";
            $output .= "    </div>\n";
            $output .= "  </div>\n";
        } else {
            $output .= "</ul>\n";
        }
    }

    // Render de cada elemento
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $title = apply_filters('the_title', $item->title, $item->ID);

        // Atributos del <a> (para subitems)
        $atts = [
            'title'  => ! empty($item->attr_title) ? $item->attr_title : '',
            'target' => ! empty($item->target)     ? $item->target     : '',
            'rel'    => ! empty($item->xfn)        ? $item->xfn        : '',
            'href'   => ! empty($item->url)        ? $item->url        : '',
        ];

        // ¿Tiene hijos?
        $has_children = false;
        if ( isset($args->has_children) && $args->has_children ) {
            $has_children = true;
        } elseif ( ! empty($item->classes) && in_array('menu-item-has-children', (array) $item->classes, true) ) {
            $has_children = true;
        }

        if ( $depth === 0 ) {
            // Bloque sección (faq)
            $output .= '<div class="faq" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">' . "\n";
            $output .= '  <div class="head">' . "\n";
            $output .= '    <span class="question text-black"> ' . esc_html($title) . '</span>' . "\n";
            // SVG EXACTO
            $output .= '    <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">'
                    .  '<path d="M9 14.469L1 6.46897L1.96897 5.5L9 12.531L16.031 5.5L17 6.46897L9 14.469Z" fill="black" />'
                    .  '</svg>' . "\n";
            $output .= '  </div>' . "\n";
            // El contenedor .content lo abre start_lvl() cuando encuentre hijos

        } else {
            // Subitems: <hr> antes de cada <li> y luego <li><a ...>...</a></li>
            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( $value !== '' ) {
                    $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                    $attributes .= " {$attr}=\"{$value}\"";
                }
            }

            // HR antes de cada li (igual que tu ejemplo)
            $output .= '        <hr class="border-none bg-[#00000096] h-[1px]">' . "\n";
            $output .= '        <li><a' . $attributes . ' class="block hover:text-gray-400">' . esc_html($title) . '</a></li>' . "\n";
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            // Cierra el bloque .faq
            $output .= "</div>\n";
        }
        // Para subitems no hay cierre adicional (ya cerramos el <li> en start_el).
    }
}
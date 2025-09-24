<?php
if ( ! defined('ABSPATH') ) exit;

class GN_Walker_Nav_Mobile extends Walker_Nav_Menu {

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
     * Abre el contenedor de submenú: <div class="hidden w-full bg-[#F2F6F9]">
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat("\t", max(0, $depth));
        $output .= "\n{$indent}<div class=\"hidden w-full bg-[#F2F6F9]\">\n";
    }

    /**
     * Cierra el contenedor de submenú
     */
    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat("\t", max(0, $depth));
        $output .= "{$indent}</div>\n";
    }

    /**
     * Render de cada elemento
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Detectar hijos de forma robusta
        $has_children = false;
        if ( isset($args->has_children) && $args->has_children ) {
            $has_children = true;
        } elseif ( ! empty($item->classes) && in_array('menu-item-has-children', (array) $item->classes, true) ) {
            $has_children = true;
        }

        // Atributos básicos
        $atts = [
            'title'  => ! empty($item->attr_title) ? $item->attr_title : '',
            'target' => ! empty($item->target)     ? $item->target     : '',
            'rel'    => ! empty($item->xfn)        ? $item->xfn        : '',
            'href'   => ! empty($item->url)        ? $item->url        : '',
        ];
        $title = apply_filters('the_title', $item->title, $item->ID);

        // Ruta flecha (usa tu /img/arrow.svg del tema)
        $arrow_src = esc_url( get_template_directory_uri() . '/img/arrow.svg' );

        if ( $depth === 0 ) {

            if ( $has_children ) {
                // PADRE CON SUBMENÚ
                $output .= $indent . '<div class="relative">';

                // En móvil, el padre abre/cierra el submenú (no navega)
                $atts['href'] = '#';
                $attributes = '';
                foreach ( $atts as $attr => $value ) {
                    if ( $value !== '' ) {
                        $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                        $attributes .= " {$attr}=\"{$value}\"";
                    }
                }

                // <a> con toggle + flecha rotatoria
                $output .= '<a' . $attributes . ' onclick="toggleSubmenu(event)" class="w-full flex justify-between items-center py-4 px-4 border-b border-[#9F9A8F] font-normal text-[16px] md:text-[20px] text-black">';
                $output .= esc_html($title);
                $output .= ' <img src="' . $arrow_src . '" class="w-[26px] transform transition-all duration-300 icon-rotate" alt="">';
                $output .= '</a>';

                // El <div class="hidden …"> (submenu) lo abre start_lvl()
                // y se imprime aquí dentro automáticamente

            } else {
                // ITEM SIN HIJOS: Anchor directo con flecha (como tu "Nosotros" / "Contáctanos")
                $attributes = '';
                foreach ( $atts as $attr => $value ) {
                    if ( $value !== '' ) {
                        $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                        $attributes .= " {$attr}=\"{$value}\"";
                    }
                }

                $output .= $indent . '<a' . $attributes . ' class="w-full flex justify-between items-center py-4 px-4 border-y border-[#9F9A8F]">';
                // Nota: Tu markup original envuelve el texto en <p>. Lo replicamos:
                $output .= '<p class="font-normal md:font-medium text-[16px] md:text-[20px] text-black">' . esc_html($title) . '</p>';
                $output .= ' <img src="' . $arrow_src . '" class="w-[26px]" alt="">';
                $output .= '</a>';
            }

        } else {
            // SUBNIVEL: solo <a> con clases de submenú (sin <li>)
            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( $value !== '' ) {
                    $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                    $attributes .= " {$attr}=\"{$value}\"";
                }
            }

            $output .= $indent . '<a' . $attributes . ' class="text-[16px] text-black px-6 md:px-12 lg:px-16 py-4 flex items-center justify-between border-b border-[#9F9A8F]">';
            $output .= esc_html($title);
            $output .= '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        // Cerrar el wrapper "relative" solo si el item tenía hijos (nivel 0)
        if ( $depth === 0 ) {
            $has_children = ! empty($item->classes) && in_array('menu-item-has-children', (array) $item->classes, true);
            if ( $has_children ) {
                $output .= "</div>\n"; // cierra <div class="relative">
            }
        }
    }
}
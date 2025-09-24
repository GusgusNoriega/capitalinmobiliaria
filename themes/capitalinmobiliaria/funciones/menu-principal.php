<?php
// Registrar ubicación del menú
function gn_register_menus() {
    register_nav_menus([
        'primary' => __('Menú principal', 'inmobiliaria-gn'),
        'mobile'  => __('Menú móvil', 'inmobiliaria-gn'),
        'footer'  => __('Menú de pie de página', 'inmobiliaria-gn'),
        'footer_mobile' => __('Menú de pie (móvil)', 'inmobiliaria-gn'),
    ]);
}
add_action('after_setup_theme', 'gn_register_menus');

class GN_Walker_Nav extends Walker_Nav_Menu {

    /**
     * Marcar si un elemento tiene hijos para que start_el() pueda saberlo.
     * Esto asegura $args->has_children de forma confiable.
     */
    public function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = '' ) {
        $id_field = $this->db_fields['id'];
        if ( isset($args[0]) && is_object($args[0]) ) {
            $args[0]->has_children = ! empty($children_elements[ $element->$id_field ]);
        }
        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

    // Abre el contenedor del submenú: <div class="submenu">
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat("\t", $depth);
        $output .= "\n{$indent}<div class=\"submenu\">\n";
    }

    // Cierra el contenedor del submenú
    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat("\t", $depth);
        $output .= "{$indent}</div>\n";
    }

    // Abre cada elemento
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Detectar hijos de forma robusta: via $args->has_children o via clase "menu-item-has-children"
        $has_children = false;
        if ( isset($args->has_children) && $args->has_children ) {
            $has_children = true;
        } elseif ( ! empty($item->classes) && in_array('menu-item-has-children', (array) $item->classes, true) ) {
            $has_children = true;
        }

        // Atributos del enlace
        $atts = [];
        $atts['title']  = ! empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = ! empty($item->target)     ? $item->target     : '';
        $atts['rel']    = ! empty($item->xfn)        ? $item->xfn        : '';
        $atts['href']   = ! empty($item->url)        ? $item->url        : '';

        // Texto del enlace
        $title = apply_filters('the_title', $item->title, $item->ID);

        if ( $depth === 0 ) {
            // Solo poner "menu-item" si tiene hijos, si no dejar vacío
            $li_class = $has_children ? 'menu-item' : '';
            $output  .= $indent . '<li' . ( $li_class !== '' ? ' class="' . esc_attr($li_class) . '"' : '' ) . '>';

            // Clases del <a> en top-level
            $link_classes = $has_children
                ? 'flex items-center gap-2 custom-link-nav'
                : 'custom-link-nav';

            // Si el padre no debe navegar, forzar "#"
            if ( $has_children ) {
                $atts['href'] = '#';
                $atts['aria-haspopup'] = 'true';
                $atts['aria-expanded'] = 'false';
            }

            // Armar atributos
            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( $value !== '' ) {
                    $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                    $attributes .= " {$attr}=\"{$value}\"";
                }
            }

            // <a> con o sin icono
            $output .= '<a' . $attributes . ' class="' . esc_attr($link_classes) . '">';
            $output .= $title;

            if ( $has_children ) {
                $output .= ' <svg xmlns="http://www.w3.org/2000/svg" width="11" height="6" class="-mb-1" viewBox="0 0 11 6" fill="none">'
                         . '<path d="M1 1L5.66667 5L10.3333 1" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />'
                         . '</svg>';
            }

            $output .= '</a>';

        } else {
            // SUBNIVEL: solo <a class="submenu-link"> sin <li>
            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( $value !== '' ) {
                    $value = ( $attr === 'href' ) ? esc_url($value) : esc_attr($value);
                    $attributes .= " {$attr}=\"{$value}\"";
                }
            }

            $output .= $indent . '<a' . $attributes . ' class="submenu-link">';
            $output .= $title;
            $output .= '</a>';
        }
    }

    // Cierra cada elemento
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= "</li>\n";
        }
    }
}
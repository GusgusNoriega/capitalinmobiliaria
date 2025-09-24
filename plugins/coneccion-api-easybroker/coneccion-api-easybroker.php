<?php
/**
 * Plugin Name: Coneccion con la api de easy broker
 * Plugin URI: https://mypageweb.com/
 * Description: Este plugin realiza la sincronización de la api de Easy Broker con wordpress, permitiendo sincronizar las propiedades.
 * Version: 1.32
 * Author: Gustavo Noriega
 * Author URI: https://mypageweb.com/
 */

/* ===========================================================
 * 1.  Sección de ajustes en el administrador
 * =========================================================*/
function easy_broker_admin_menu() {
    add_options_page(
        __('Configuración de Easy Broker', 'domain'), // Título de la página
        'Easy Broker', // Título del menú
        'manage_options', // Capacidad requerida
        'easy-broker-settings', // Slug del menú
        'easy_broker_settings_page' // Función que renderiza la página
    );
}
add_action('admin_menu', 'easy_broker_admin_menu');

function easy_broker_settings_page() {
    $options = get_option('easy_broker_api_key');
    $api_key = isset($options['easy_broker_api_key']) ? $options['easy_broker_api_key'] : '';
    ?>
    <div class="wrap">
        <h2><?php echo esc_html(get_admin_page_title()); ?></h2>
        <form action="options.php" method="post">
            <?php
            settings_fields('easy_broker');
            do_settings_sections('easy-broker-settings');
            submit_button(__('Guardar Cambios', 'domain'));
            ?>
        </form>
        <button id="easy-broker-api-btn" data-api-key="<?php echo esc_attr($api_key); ?>">Clic para sincronizar</button>
    </div>
    <?php
}

function easy_broker_settings_init() {
    register_setting('easy_broker', 'easy_broker_api_key');
    add_settings_section(
        'easy_broker_api_settings',
        __('Configuración de la API de Easy Broker', 'domain'),
        'easy_broker_api_settings_section_callback',
        'easy-broker-settings'
    );
    add_settings_field(
        'easy_broker_api_key',
        __('API Key', 'domain'),
        'easy_broker_api_key_render',
        'easy-broker-settings',
        'easy_broker_api_settings'
    );
}
add_action('admin_init', 'easy_broker_settings_init');

function easy_broker_api_settings_section_callback() {
    echo __('Por favor, ingresa tu API Key de Easy Broker.', 'domain');
}

function easy_broker_api_key_render() {
    $options = get_option('easy_broker_api_key');
    ?>
    <input type='text' name='easy_broker_api_key[easy_broker_api_key]' value='<?php echo $options['easy_broker_api_key']; ?>'>
    <div id="propiedades-info"></div>
    <?php
}

function easy_broker_enqueue_admin_js($hook) {
    if ('settings_page_easy-broker-settings' !== $hook) {
        return;
    }
    wp_enqueue_script('easy-broker-admin-js', plugin_dir_url(__FILE__) . 'admin.js', array('jquery'), null, true);
}
add_action('admin_enqueue_scripts', 'easy_broker_enqueue_admin_js');

/* ===========================================================
 * 2.  Utilidades de comunicación con la API EasyBroker
 * =========================================================*/
function json_todas_las_propiedades( $pagina_actual, $api_key ) {
    $ch = curl_init();
    curl_setopt_array( $ch, [
        CURLOPT_URL            => "https://api.easybroker.com/v1/properties?page={$pagina_actual}&limit=1",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "X-Authorization: {$api_key}",
            'Accept: application/json',
        ],
    ] );

    $response = curl_exec( $ch );

    if ( curl_errno( $ch ) ) {
        echo 'Error:' . curl_error( $ch );
    } else {
        crear_post_desde_json( $response, $api_key );
        echo $response; // para feedback en pantalla
    }

    curl_close( $ch );
}

function json_propiedad_individual( $post_id, $property_id, $api_key ) {
    $ch = curl_init();
    curl_setopt_array( $ch, [
        CURLOPT_URL            => "https://api.easybroker.com/v1/properties/{$property_id}",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "X-Authorization: {$api_key}",
            'Accept: application/json',
        ],
    ] );

    $response = curl_exec( $ch );

    if ( curl_errno( $ch ) ) {
        echo 'Error:' . curl_error( $ch );
    } else {
        actualizar_post_desde_json( $post_id, $response );
        mi_funcion_al_actualizar_post( $post_id );
    }

    curl_close( $ch );
}

/* ===========================================================
 * 3.  AJAX handlers front‑end/admin
 * =========================================================*/
add_action( 'wp_ajax_obtener_propiedades',       'manejador_ajax_obtener_propiedades' );
add_action( 'wp_ajax_nopriv_obtener_propiedades','manejador_ajax_obtener_propiedades' );

function manejador_ajax_obtener_propiedades() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'No tienes permisos para realizar esta acción' );
        wp_die();
    }
    $pagina  = intval( $_GET['pagina']  ?? 1 );
    $api_key = sanitize_text_field( $_GET['api_key'] ?? '' );

    json_todas_las_propiedades( $pagina, $api_key );
    wp_die();
}

/* ===========================================================
 * 4.  Creación & actualización de posts
 * =========================================================*/
function crear_post_desde_json( $json_data, $api_key ) {
    $data = json_decode( $json_data, true );
    if ( empty( $data['content'] ) ) {
        return;
    }

    foreach ( $data['content'] as $item ) {
        $public_id = $item['public_id'] ?? '';
        if ( ! $public_id ) continue;

        // Buscar si ya existe
        $existing = get_posts( [
            'post_type'  => 'listings',
            'fields'     => 'ids',
            'meta_query' => [ [
                'key'   => 'public_id',
                'value' => $public_id,
            ]],
        ] );

        if ( ! $existing ) {
            // Crear
            $post_id = wp_insert_post( [
                'post_title'  => wp_strip_all_tags( $item['title'] ?? '' ),
                'post_status' => 'publish',
                'post_type'   => 'listings',
            ] );
            if ( ! is_wp_error( $post_id ) ) {
                update_post_meta( $post_id, 'public_id', $public_id );
            }
        } else {
            $post_id = $existing[0];
        }

        // Actualizar imagen de título y detalles extendidos
        update_post_meta( $post_id, 'title_image_thumb', $item['title_image_full'] ?? '' );
        json_propiedad_individual( $post_id, $public_id, $api_key );
    }
}

/**
 * --------------------------------------------------------------------------------
 *  ACTUALIZACIÓN PRINCIPAL – Nueva plantilla (campos _ct_*, tax. country/city/...)
 * --------------------------------------------------------------------------------*/
function actualizar_post_desde_json( $post_id, $json_data ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'No tienes permisos para realizar esta acción' );
        wp_die();
    }

    $data = json_decode( $json_data, true );
    if ( json_last_error() !== JSON_ERROR_NONE || empty( $data ) ) {
        error_log( 'Error al decodificar JSON' );
        return;
    }

    /* ---------  CONTENIDO Y DESCRIPCIÓN  --------- */
    wp_update_post( [
        'ID'           => $post_id,
        'post_content' => $data['description'] ?? ''
    ] );

    /* ---------  METADATOS _ct_*  ------------------ */
    $operation0 = $data['operations'][0] ?? [];
    if ( ! empty( $operation0['amount'] ) ) {
        update_post_meta( $post_id, '_ct_price',                   $operation0['amount'] );
        update_post_meta( $post_id, '_ct_display_listing_price',   'yes' );
        update_post_meta( $post_id, '_ct_currency',                $operation0['currency'] ?? '' );
    }

    update_post_meta( $post_id, '_ct_mls',               $data['public_id']           ?? '' );
    update_post_meta( $post_id, '_ct_bedrooms',          $data['bedrooms']            ?? 0 );
    update_post_meta( $post_id, '_ct_bathrooms',         $data['bathrooms']           ?? 0 );
    update_post_meta( $post_id, '_ct_parking_spaces',    $data['parking_spaces']      ?? 0 );
    update_post_meta( $post_id, '_ct_construction',      $data['construction_size']   ?? 0 );
    update_post_meta( $post_id, '_ct_lot_size',          $data['lot_size']            ?? 0 );

    if ( isset( $data['age'] ) ) {
        update_post_meta( $post_id, '_ct_year_built', intval( date( 'Y' ) ) - intval( $data['age'] ) );
    }

    // Coordenadas rápidas
    $lat = $data['location']['latitude']  ?? '';
    $lng = $data['location']['longitude'] ?? '';
    update_post_meta( $post_id, 'lat', $lat );
    update_post_meta( $post_id, 'lng', $lng );

    // Dirección legible
    if ( ! empty( $data['location']['name'] ) ) {
        update_post_meta( $post_id, '_ct_address', $data['location']['name'] );
    }

    // Fecha de actualización
    update_post_meta( $post_id, 'property_updated_at', $data['updated_at'] ?? current_time( 'mysql' ) );

    /* ---------  IMÁGENES: URLs temporales  --------*/
    if ( ! empty( $data['property_images'] ) ) {
        $urls = wp_list_pluck( $data['property_images'], 'url' );
        update_post_meta( $post_id, 'image_to_attach_ids', implode( ',', $urls ) );
    }
    if ( ! empty( $data['title_image_full'] ) ) {
        update_post_meta( $post_id, 'title_image_thumb', $data['title_image_full'] );
    }

    /* ---------  TAXONOMÍAS  ----------------------- */
    $address_parts = array_map( 'trim', explode( ', ', $data['location']['name'] ?? '' ) );
    $ciudad = $address_parts[1] ?? '';
    $pais   = 'Mexico'; // hard‑coded

    // country
    $country_id = obtener_id_termino_por_slug( 'country', sanitize_title( $pais ) );
    if ( $country_id ) {
        asociar_post_a_termino( $post_id, $country_id, 'country' );
    }

    // city
    if ( $ciudad ) {
        $city_id = obtener_id_termino_por_slug( 'city', sanitize_title( $ciudad ) );
        if ( $city_id ) {
            asociar_post_a_termino( $post_id, $city_id, 'city' );
        }
    }

    // property_type (se conserva)
    if ( ! empty( $data['property_type'] ) ) {
        $type_id = obtener_id_termino_por_slug( 'property_type', sanitize_title( $data['property_type'] ) );
        if ( $type_id ) {
            asociar_post_a_termino( $post_id, $type_id, 'property_type' );
        }
    }

    // ct_status  (venta / renta)
    $status_slug = '';
    if ( ! empty( $operation0['type'] ) ) {
        $status_slug = $operation0['type'] === 'sale'   ? 'venta' : ( $operation0['type'] === 'rental' ? 'renta' : '' );
    }
    if ( $status_slug ) {
        $status_id = obtener_id_termino_por_slug( 'ct_status', $status_slug );
        if ( $status_id ) {
            asociar_post_a_termino( $post_id, $status_id, 'ct_status' );
        }
    }

    // property_feature (se conserva)
    if ( ! empty( $data['features'] ) ) {
        $feat_ids = [];
        foreach ( $data['features'] as $feature ) {
            $slug = sanitize_title( $feature['name'] ?? '' );
            if ( ! $slug ) continue;
            $id = obtener_id_termino_por_slug( 'property_feature', $slug );
            if ( $id ) $feat_ids[] = $id;
        }
        if ( $feat_ids ) {
            asociar_post_a_termino( $post_id, $feat_ids, 'property_feature' );
        }
    }
}


function json_propiedad_individual2($property_id, $api_key) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.easybroker.com/v1/properties/' . $property_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'X-Authorization: ' . $api_key,
        'Accept: application/json'
    ]);
    $response = curl_exec($ch);
    if(curl_errno($ch)) {
        return 'Error:' . curl_error($ch);
    } else {
        return $response;
    }
    curl_close($ch);
}

function mostrar_json_propiedad($atts) {
    $atts = shortcode_atts([
        'id' => '',
        'api_key' => ''
    ], $atts);

    if (empty($atts['id']) || empty($atts['api_key'])) {
        return 'Faltan parámetros en el shortcode.';
    }

    $json_response = json_propiedad_individual2($atts['id'], $atts['api_key']);

    if (strpos($json_response, 'Error:') !== false) {
        return $json_response;
    } else {
        return '<pre>' . esc_html($json_response) . '</pre>';
    }
}
add_shortcode('mostrar_json_propiedad', 'mostrar_json_propiedad');

/* ===========================================================
 * 5.  Utilidades comunes (obtener_id_termino_por_slug, etc.)
 * =========================================================*/
function obtener_id_termino_por_slug( $taxonomy, $slug ) {
    $term = get_term_by( 'slug', $slug, $taxonomy );
    if ( $term ) return $term->term_id;

    $res = wp_insert_term( $slug, $taxonomy, [ 'slug' => $slug ] );
    return ! is_wp_error( $res ) ? $res['term_id'] : false;
}

function asociar_post_a_termino( $post_id, $term_ids, $taxonomy ) {
    $term_ids = is_array( $term_ids ) ? $term_ids : [ $term_ids ];
    $res = wp_set_post_terms( $post_id, $term_ids, $taxonomy, true );
    if ( is_wp_error( $res ) ) {
        error_log( 'Error al asociar términos: ' . $res->get_error_message() );
        return false;
    }
    return true;
}

/* ===========================================================
 * 6.  Descarga/gestión de imágenes (sin cambios)
 * =========================================================*/
function limpiar_url_imagen( $url ) {
    return explode( '?', $url )[0];
}
/*
function agregar_imagen_desde_url( $url ) {
    $url = limpiar_url_imagen( $url );

    $query = new WP_Query( [
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'meta_query'     => [ [
            'key'   => 'url-base',
            'value' => $url,
        ]],
    ] );

    if ( $query->have_posts() ) {
        $query->the_post();
        wp_reset_postdata();
        return get_the_ID();
    }

    // Si no existía, descargar
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $tmp = download_url( $url );
    if ( is_wp_error( $tmp ) ) return $tmp;

    $file = [
        'name'     => basename( $url ),
        'type'     => mime_content_type( $tmp ),
        'tmp_name' => $tmp,
        'error'    => 0,
        'size'     => filesize( $tmp ),
    ];
    $id = media_handle_sideload( $file, 0 );

    if ( is_wp_error( $id ) ) {
        @unlink( $file['tmp_name'] );
        return $id;
    }

    update_post_meta( $id, 'url-base', $url );
    return $id;
}
*/

function agregar_imagen_desde_url( $url ) {
    $url = limpiar_url_imagen( $url ); // Mantener limpieza de URL

    // Verificar si ya existe un attachment con esta URL
    $query = new WP_Query( [
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'meta_query'     => [ [
            'key'   => 'url-base',
            'value' => $url,
        ]],
    ] );

    if ( $query->have_posts() ) {
        $query->the_post();
        wp_reset_postdata();
        return get_the_ID(); // Retorna el ID si ya existe
    }

    // Si no existe, registrarla como attachment sin descargar
    $file_name = basename($url);
    $file_type = wp_check_filetype($file_name, null);

    $attachment = array(
        'guid'           => $url,
        'post_mime_type' => $file_type['type'],
        'post_title'     => sanitize_file_name($file_name),
        'post_content'   => '',
        'post_status'    => 'inherit'
    );

    // Insertar como attachment (sin archivo físico)
    $attachment_id = wp_insert_attachment($attachment, false);

    if ( is_wp_error($attachment_id) ) {
        return false;
    }

    // Simular metadata sin archivo real
    $metadata = array(
        'width'           => 1200,
        'height'          => 1200,
        'hwstring_small'  => 'height="0" width="0"',
        'file'            => $file_name,
        'sizes'           => [],
        'image_meta'      => []
    );

    $tamanos = ['thumbnail', 'medium', 'large', 'full', 'medium_large', 'post-thumbnail'];
    foreach ($tamanos as $size) {
        $metadata['sizes'][$size] = array(
            'file'      => $file_name,
            'width'     => 1200,
            'height'    => 1200,
            'mime-type' => $file_type['type'],
            'url'       => $url
        );
    }

    wp_update_attachment_metadata($attachment_id, $metadata);

    // Guardar la URL original para evitar duplicados en el futuro
    update_post_meta($attachment_id, 'url-base', $url);

    return $attachment_id;
}


/* -------------------------------------------------------------------------
 *  Descarga adjuntos → thumbnail & _ct_slider
 * ------------------------------------------------------------------------*/
function mi_funcion_al_actualizar_post( $post_id ) {
    $image_urls    = get_post_meta( $post_id, 'image_to_attach_ids', true );
    $highlight_url = get_post_meta( $post_id, 'title_image_thumb', true );

    // Limpiamos slider previo
    delete_post_meta( $post_id, '_ct_slider' );

    /* --- Imagen destacada --- */
    if ( $highlight_url ) {
        $thumb_id = agregar_imagen_desde_url( $highlight_url );
        if ( ! is_wp_error( $thumb_id ) && $thumb_id ) {
            set_post_thumbnail( $post_id, $thumb_id );
            update_post_meta( $post_id, '_thumbnail_id',  $thumb_id );
            update_post_meta( $post_id, '_thumbnail_url', wp_get_attachment_url( $thumb_id ) );
        }
    }

    /* --- Galería / _ct_slider --- */
    $slider = [];
    if ( $image_urls ) {
        foreach ( explode( ',', $image_urls ) as $url ) {
            $url = trim( $url );
            if ( ! $url ) continue;
            $id = agregar_imagen_desde_url( $url );
            if ( is_wp_error( $id ) || ! $id ) continue;
            wp_update_post( [ 'ID' => $id, 'post_parent' => $post_id ] );
            $slider[ $id ] = wp_get_attachment_url( $id );
        }
    }
    if ( $slider ) {
        update_post_meta( $post_id, '_ct_slider', $slider);
    }
}

function obtener_propiedades_api($api_key) {
    $propiedades_api = [];
    $pagina_actual2 = 1;
    $total_pages = 1;

    while ($pagina_actual2 <= $total_pages) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.easybroker.com/v1/properties?page=' . $pagina_actual2 . '&limit=150');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-Authorization: ' . $api_key,
            'Accept: application/json'
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (isset($data['pagination']['total_pages'])) {
                $total_pages = $data['pagination']['total_pages'];
            }
            if (!empty($data['content'])) {
                foreach ($data['content'] as $property) {
                    if (isset($property['public_id'])) {
                        $propiedades_api[] = $property['public_id'];
                    }
                }
            }
        }
        curl_close($ch);
        $pagina_actual2++;
    }

    return $propiedades_api;
}

function manejador_ajax_eliminar_posts_no_encontrados() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('No tienes permisos para realizar esta acción');
        wp_die();
    }

    $api_key = isset($_GET['api_key']) ? sanitize_text_field($_GET['api_key']) : '';
    $propiedades_api = obtener_propiedades_api($api_key);

    if (empty($propiedades_api)) {
        wp_send_json_error('No se encontraron propiedades en la API.');
        wp_die();
    }

    $args_exist = [
        'post_type' => 'listings',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_query' => [
            [
                'key' => 'public_id',
                'compare' => 'EXISTS'
            ]
        ]
    ];

    $args_not_exist = [
        'post_type' => 'listings',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_query' => [
            'relation' => 'OR',
            [
                'key' => 'public_id',
                'compare' => 'NOT EXISTS'
            ],
            [
                'key' => 'public_id',
                'value' => '',
                'compare' => '='
            ]
        ]
    ];

    $posts_exist = get_posts($args_exist);
    $posts_not_exist = get_posts($args_not_exist);

    $posts = array_merge($posts_exist, $posts_not_exist);

    foreach ($posts as $post_id) {
        $public_id = get_post_meta($post_id, 'public_id', true);
        if (empty($public_id) || !in_array($public_id, $propiedades_api)) {
            wp_delete_post($post_id, true);
        }
    }

    wp_send_json_success('Proceso completado. Las propiedades no encontradas en la API o con public_id vacío han sido eliminadas.');
    wp_die();
}

//add_action('wp_ajax_eliminar_posts_no_encontrados', 'manejador_ajax_eliminar_posts_no_encontrados');

function update_properties_status() {
    // API URL y encabezados
    $url = 'https://api.easybroker.com/v1/listing_statuses?page=1&limit=100&search[statuses][]=published';
    $options = get_option('easy_broker_api_key');
    $api_key = isset($options['easy_broker_api_key']) ? $options['easy_broker_api_key'] : '';

    // Configuración de cURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "X-Authorization: $api_key",
            'Accept: application/json',
        ],
    ]);

    // Ejecución de la solicitud
    $response = curl_exec($curl);
    curl_close($curl);

    // Verificar si la respuesta es válida
    if (!$response) {
        wp_send_json_error('Error al obtener datos de la API de EasyBroker');
    }

    // Decodificar JSON
    $data = json_decode($response, true);
    if (!isset($data['content'])) {
        wp_send_json_error($response);
    }

    // Obtener los public_id de las propiedades publicadas
    $published_ids = array_column($data['content'], 'public_id');

    // Consulta de los posts del tipo `property`
    $args = [
        'post_type' => 'listings',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => [
            [
                'key' => 'public_id',
                'compare' => 'EXISTS',
            ],
        ],
    ];
    $query = new WP_Query($args);

    $updated_posts = 0;

    // Verificar cada post y actualizar si no está en la lista publicada
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $post_public_id = get_post_meta($post_id, 'public_id', true);

            if (!in_array($post_public_id, $published_ids, true)) {
                // Actualizar estado a borrador
                wp_update_post([
                    'ID' => $post_id,
                    'post_status' => 'draft',
                ]);
                $updated_posts++;
            }
        }
    }

    // Restaurar postdata global de WordPress
    wp_reset_postdata();

    // Respuesta de éxito
    wp_send_json_success("Se actualizaron $updated_posts propiedades como borrador.");
}

// Registrar acción AJAX para usuarios autenticados
add_action('wp_ajax_update_properties_status', 'update_properties_status');

// Registrar acción AJAX para visitantes no autenticados
add_action('wp_ajax_nopriv_update_properties_status', 'update_properties_status');

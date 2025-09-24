<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * Devuelve hasta 3 URLs de imágenes: destacada + 2 del meta _ct_slider
 */
function gn_get_listing_images( $post_id, $limit_total = 3 ) {
    $urls = [];

    // 1) Imagen destacada
    $thumb = get_the_post_thumbnail_url( $post_id, 'large' );
    if ( $thumb ) {
        $urls[] = $thumb;
    }

    // 2) Meta _ct_slider (puede venir serializado o string)
    $raw = get_post_meta( $post_id, '_ct_slider', true );

    // Funcioncitas locales:
    $to_array = function($maybe) {
        if ( is_array($maybe) ) return $maybe;
        if ( is_string($maybe) ) {
            // intenta deserializar 1 o 2 veces
            if ( function_exists('is_serialized') && is_serialized($maybe) ) {
                $un = maybe_unserialize($maybe);
                if ( is_array($un) ) return $un;
                if ( is_string($un) && function_exists('is_serialized') && is_serialized($un) ) {
                    $un2 = maybe_unserialize($un);
                    if ( is_array($un2) ) return $un2;
                }
            }
            // como fallback: separar por comas/espacios/nuevas líneas
            $parts = preg_split('/[\s,]+/', trim($maybe));
            if ( is_array($parts) ) return array_filter($parts);
        }
        return [];
    };

    $arr = $to_array($raw);

    // Extrae solo URLs válidas
    $slider_urls = [];
    foreach ( $arr as $k => $v ) {
        // El ejemplo muestra un array tipo i:2334 => 'https://...'
        if ( is_string($v) && filter_var($v, FILTER_VALIDATE_URL) ) {
            $slider_urls[] = $v;
        } elseif ( is_string($k) && filter_var($k, FILTER_VALIDATE_URL) ) {
            // por si viniera invertido
            $slider_urls[] = $k;
        }
    }
    $slider_urls = array_values(array_unique($slider_urls));

    // Quita duplicado si es la misma que la destacada
    if ( $thumb ) {
        $slider_urls = array_values(array_diff($slider_urls, [$thumb]));
    }

    // Agrega solo 2 del slider
    foreach ( array_slice($slider_urls, 0, max(0, $limit_total - count($urls))) as $u ) {
        $urls[] = $u;
    }

    // Fallback si no hay nada
    if ( empty($urls) ) {
        $urls[] = get_template_directory_uri() . '/img/home/photo-home-1.png';
    }

    // Limitar al total pedido
    return array_slice($urls, 0, $limit_total);
}

/**
 * Formatea precio según la moneda
 */
function gn_format_price( $price_raw, $currency_raw ) {
    $price = floatval( preg_replace('/[^\d\.]/', '', (string)$price_raw) );
    $currency = strtoupper( trim( (string)$currency_raw ) );

    // Mapa básico de símbolos (ajusta si usas otros)
    $symbols = [
        'USD' => '$',
        'MXN' => '$',
        'PEN' => 'S/',
        'EUR' => '€',
    ];
    $symbol = isset($symbols[$currency]) ? $symbols[$currency] : $currency . ' ';

    return $symbol . number_format($price, 0, '.', ',');
}

/**
 * Renderiza UNA tarjeta (swiper-slide) para un listing
 * Ajusta metakeys si difieren en tu instalación (bedrooms, area)
 */
function gn_render_listing_slide( $post_id ) {
    // Datos
    $permalink = get_permalink( $post_id );
    $title     = get_the_title( $post_id );
    $images    = gn_get_listing_images( $post_id, 3 );

    $address   = get_post_meta( $post_id, '_ct_address', true );

    $price     = get_post_meta( $post_id, '_ct_price', true );
    $currency  = get_post_meta( $post_id, '_ct_currency', true );
    $price_txt = $price ? gn_format_price( $price, $currency ) : '';

    // Taxonomías
    $status_terms = wp_get_post_terms( $post_id, 'ct_status', ['fields' => 'names'] );
    $status_main  = !empty($status_terms) ? $status_terms[0] : '';

    $type_terms   = wp_get_post_terms( $post_id, 'property_type', ['fields' => 'names'] );
    $type_main    = !empty($type_terms) ? $type_terms[0] : '';

    // Meta extra (ajusta metakeys si las tienes):
    $bedrooms_key = '_ct_bedrooms'; // AJUSTA si es otro
    $area_key     = '_ct_lot_size';     // AJUSTA si es otro (ej: _ct_m2, _ct_build_area)

    $bedrooms     = get_post_meta( $post_id, $bedrooms_key, true );
    $area_m2      = get_post_meta( $post_id, $area_key, true );

    // Limpieza
    $bedrooms = $bedrooms !== '' ? esc_html( $bedrooms ) : '—';
    if ( $area_m2 !== '' ) {
        // deja 2 decimales si vienen
        $area_txt = esc_html( rtrim(rtrim(number_format((float)$area_m2, 2, '.', ''), '0'), '.') ) . 'm2';
    } else {
        $area_txt = '—';
    }

    // Fecha (8 May.)
    $date_txt = date_i18n( 'j M.', get_post_time('U', true, $post_id) );

    // Iconos
    $point_ico = esc_url( get_template_directory_uri() . '/img/home/point_ico.svg' );

    ?>
    <div class="swiper-slide">
        <div class="group cardpropiedades max-w-full relative flex flex-col sombraCard rounded-t-[20px] rounded-b-[20px] overflow-hidden">
            <div class="w-full h-[200px] relative">
                <div class="swiper imagenCarousel relative">
                    <div class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent"></div>

                    <div class="swiper-wrapper">
                        <?php foreach ( $images as $img_url ) : ?>
                            <div class="swiper-slide">
                                <img src="<?php echo esc_url($img_url); ?>"
                                     class="w-full h-full object-cover object-bottom"
                                     alt="<?php echo esc_attr($title); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
                </div>
            </div>

            <a href="<?php echo esc_url($permalink); ?>" class="px-4 pt-4 pb-2 a-card-propiedades">
                <div class="font-secundaria text-[18px] font-medium leading-snug my-1">
                    <h1 class="block mb-0.5"><?php echo esc_html($title); ?></h1>
                    <?php if ( $price_txt ) : ?>
                        <span><?php echo esc_html($price_txt); ?></span>
                    <?php endif; ?>
                </div>

                <?php if ( $address ) : ?>
                    <p class="text-[14px] font-secundaria mb-0.5">
                        <?php echo esc_html($address); ?>
                    </p>
                <?php endif; ?>

                <div class="text-[14px] font-secundaria flex items-center gap-2">
                    <?php if ( $status_main ) : ?>
                        <span><?php echo esc_html($status_main); ?></span>
                    <?php endif; ?>
                    <div class="flex items-center gap-2 leading-snug">
                        <?php if ( $type_main ) : ?>
                            <span class="flex items-center gap-1">
                                <img src="<?php echo $point_ico; ?>" alt=""> <?php echo esc_html($type_main); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-6 mb-3 flex items-center justify-between">
                    <div class="flex items-center gap-4 font-secundaria">
                        <span class="flex items-center gap-2 text-[16px] bg-tabs rounded-[4px] px-2 py-1.5">
                            <!-- Dormitorios -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                 fill="currentColor" class="bi bi-door-closed fill-color-principal" viewBox="0 0 16 16">
                                <path d="M3 2a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v13h1.5a.5.5 0 0 1 0 1h-13a.5.5 0 0 1 0-1H3zm1 13h8V2H4z"/>
                                <path d="M9 9a1 1 0 1 0 2 0 1 1 0 0 0-2 0"/>
                            </svg>
                            <?php echo $bedrooms; ?>
                        </span>

                        <span class="flex items-center gap-2 text-[16px] bg-tabs rounded-[4px] px-2 py-1.5">
                            <!-- Área -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                 fill="currentColor" class="bi bi-arrows-fullscreen fill-color-principal" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707m4.344 0a.5.5 0 0 1 .707 0l4.096 4.096V11.5a.5.5 0 1 1 1 0v3.975a.5.5 0 0 1-.5.5H11.5a.5.5 0 0 1 0-1h2.768l-4.096-4.096a.5.5 0 0 1 0-.707m0-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707m-4.344 0a.5.5 0 0 1-.707 0L1.025 1.732V4.5a.5.5 0 0 1-1 0V.525a.5.5 0 0 1 .5-.5H4.5a.5.5 0 0 1 0 1H1.732l4.096 4.096a.5.5 0 0 1 0 .707"/>
                            </svg>
                            <?php echo esc_html( $area_txt ); ?>
                        </span>
                    </div>

                    <span class="text-[14px] font-secundaria text-[#A8A8A8] font-normal pr-3">
                        <?php echo esc_html($date_txt); ?>
                    </span>
                </div>
            </a>
        </div>
    </div>
    <?php
}

/**
 * Loop de listings (puedes llamarlo donde tengas la .swiper-wrapper externa)
 */
function gn_listings_swiper_slides( $args = [] ) {
    $defaults = [
        'post_type'      => 'listings',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
    ];
    $q = new WP_Query( wp_parse_args($args, $defaults) );

    if ( $q->have_posts() ) {
        while ( $q->have_posts() ) { $q->the_post();
            gn_render_listing_slide( get_the_ID() );
        }
        wp_reset_postdata();
    }
}
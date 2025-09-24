<?php
/*
ACF: Grupo 'Single: Propiedad (presentación)'

Sección: UI general
- ui_mostrar_descripcion (true_false)
- ui_mostrar_caracteristicas (true_false)
- ui_mostrar_adicionales (true_false)
- ui_mostrar_ubicacion (true_false)
- ui_mostrar_similares (true_false)

Etiquetas/títulos
- ui_titulo_descripcion (text)            // Ej: "Descripción"
- ui_titulo_caracteristicas (text)        // Ej: "Características"
- ui_titulo_adicionales (text)            // Ej: "Adicionales"
- ui_titulo_ubicacion (text)              // Ej: "Ubicación"
- ui_similares_titulo (text)              // Ej: "Propiedades similares"

Slider/galería
- slider_mostrar_modal (true_false)       // Habilita/oculta el modal de galería
- slider_boton_mostrar_texto (text)       // Ej: "Mostrar X fotos"

Bloque ubicación
- ubicacion_google_texto (text)           // Ej: "Ver por Google Maps"
- ubicacion_waze_texto (text)             // Ej: "Ver por Waze"

Bloque formulario/consulta
- consulta_titulo (text)                  // Ej: "Consulta por esta propiedad"
- consulta_form_shortcode (text)          // Si se define, reemplaza el formulario HTML por el shortcode
- consulta_boton_texto (text)             // Botón "Enviar consulta"
- consulta_whatsapp_texto (text)          // Ej: "Contáctanos"
- consulta_whatsapp_url (url)             // Enlace a WhatsApp

Mensajes de resultado (opcional)
- consulta_msg_ok_activar (true_false)    // Mostrar mensaje de "gracias" vía querystring/form
- consulta_msg_ok_texto (text)            // Texto éxito
- consulta_msg_error_texto (text)         // Texto error

Propiedades similares
- similares_modo (select: auto,manual)    // auto: por city/property_type | manual: relationship
- similares_cantidad (number)             // Ej: 8
- similares_seleccion (relationship -> listings) [condicional si manual]
*/
?>
<?php
/**
 * Single de CPT listings
 * Coloca este archivo como single-listings.php en tu tema.
 */

get_header();

if (have_posts()) : while (have_posts()) : the_post();
  $pid = get_the_ID();

  // --- Helpers locales (sin cambiar clases/markup) ---
  function ci_price_fmt($price, $currency = 'MXN') {
    if ($price === '' || $price === null) return '';
    $symbol = ($currency === 'MXN') ? '$' : $currency;
    return $symbol . number_format((float)$price, 0, '.', ',') . ' ' . $currency;
  }

  function ci_main_image($post_id) {
    if (has_post_thumbnail($post_id)) {
      $u = get_the_post_thumbnail_url($post_id, 'large');
      if ($u) return $u;
    }
    $u = get_post_meta($post_id, '_thumbnail_url', true);
    if (!$u) $u = get_post_meta($post_id, 'title_image_thumb', true);
    if ($u) {
      $parts = explode('?', $u);
      return $parts[0];
    }
    return '';
  }

  function ci_slider_images($post_id) {
    $urls = [];
    $raw = get_post_meta($post_id, '_ct_slider', true);

    if ($raw) {
      $val = maybe_unserialize($raw);
      if (is_string($val)) {
        $trim = trim($val);
        if (preg_match('/^s:\d+:"(.*)";$/s', $trim)) {
          $inner = preg_replace('/^s:\d+:"(.*)";$/s', '$1', $trim);
          $val = maybe_unserialize($inner);
        } elseif (preg_match('/^a:\d+:\{.*\}$/s', $trim)) {
          $val = maybe_unserialize($trim);
        }
      }
      if (is_array($val)) {
        foreach ($val as $k => $v) {
          if (is_string($v) && filter_var($v, FILTER_VALIDATE_URL)) {
            $parts = explode('?', $v);
            $urls[] = $parts[0];
          }
        }
      }
    }

    if (empty($urls)) {
      $csv = get_post_meta($post_id, 'image_to_attach_ids', true);
      if ($csv) {
        foreach (explode(',', $csv) as $u) {
          $u = trim($u);
          if ($u) {
            $parts = explode('?', $u);
            $urls[] = $parts[0];
          }
        }
      }
    }

    $main = ci_main_image($post_id);
    if ($main) array_unshift($urls, $main);

    // Normaliza y únicos
    $urls = array_values(array_filter(array_unique($urls)));
    return $urls;
  }

  // --- Datos de la propiedad ---
  $title     = get_the_title();
  $address   = get_post_meta($pid, '_ct_address', true);
  $price     = get_post_meta($pid, '_ct_price', true);
  $currency  = get_post_meta($pid, '_ct_currency', true) ?: 'MXN';
  $beds      = get_post_meta($pid, '_ct_bedrooms', true);
  $baths     = get_post_meta($pid, '_ct_bathrooms', true);
  $built     = get_post_meta($pid, '_ct_construction', true);
  $lot       = get_post_meta($pid, '_ct_lot_size', true);
  $lat       = get_post_meta($pid, 'lat', true);
  $lng       = get_post_meta($pid, 'lng', true);

  $price_txt = ci_price_fmt($price, $currency);

  $images    = ci_slider_images($pid);
  $main_img  = $images[0] ?? '';
  $count_imgs= count($images);

  $city_names      = wp_get_post_terms($pid, 'city', ['fields' => 'names']);
  $status_names    = wp_get_post_terms($pid, 'ct_status', ['fields' => 'names']);
  $ptype_names     = wp_get_post_terms($pid, 'property_type', ['fields' => 'names']);
  $feature_names   = wp_get_post_terms($pid, 'property_feature', ['fields' => 'names']);

  // Divide adicionales en 2 columnas (manteniendo tu HTML)
  $col1 = $col2 = [];
  if (!empty($feature_names)) {
    $mid = (int)ceil(count($feature_names)/2);
    $col1 = array_slice($feature_names, 0, $mid);
    $col2 = array_slice($feature_names, $mid);
  }

  // Utilidades de texto
  $badge_text = !empty($status_names) ? esc_html(ucfirst($status_names[0])) : 'Entrega inmediata';

  // Mapas dinámicos (sin cambiar clases, solo el src)
  $has_coords = ($lat !== '' && $lng !== '');
  $map_src = $has_coords
    ? 'https://maps.google.com/maps?q=' . rawurlencode($lat . ',' . $lng) . '&hl=es&z=15&output=embed'
    : 'https://maps.google.com/maps?q=' . rawurlencode($address ?: $title) . '&hl=es&z=15&output=embed';

  $maps_link = $has_coords
    ? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng)
    : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address ?: $title);

  $waze_link = $has_coords
    ? 'https://ul.waze.com/ul?ll=' . rawurlencode($lat . ',' . $lng) . '&navigate=yes'
    : 'https://ul.waze.com/ul?q=' . rawurlencode($address ?: $title) . '&navigate=yes';
?>

<main> 
  <section class="relative  mt-[94px]">
    <div class="container max-w-[1600px] pt-10">
      <div class="hidden items-center w-full gap-4">
        <div  class="w-full overflow-hidden max-w-full rounded-[20px] cursor-pointer open-modal relative" data-modal="modal1">
          <img src="<?php echo esc_url($main_img ?: get_template_directory_uri().'/img/placeholder.png'); ?>"
            class="w-full object-cover hover:scale-125 transform duration-1000 ease-in-out" alt="<?php echo esc_attr($title); ?>">

            
        </div>
        <div class="flex flex-col lg:flex-row items-center w-full h-full gap-4">
          <div class="w-full space-y-4">
            <img src="<?php echo esc_url($images[1] ?? $main_img); ?>" class="w-full object-cover" alt="">
            <img src="<?php echo esc_url($images[2] ?? $main_img); ?>" class="w-full object-cover" alt="">
          </div>
          <div class="w-full space-y-4">
            <img src="<?php echo esc_url($images[3] ?? $main_img); ?>" class="w-full object-cover" alt="">
            <img src="<?php echo esc_url($images[4] ?? $main_img); ?>" class="w-full max-lg:hidden object-cover" alt="">
          </div>
        </div>
      </div>

      <div class="grid md:grid-cols-4 lg:grid-cols-[1fr_1fr_2fr] gap-4">
          <!-- Imagen principal -->
          <div class="col-span-1 md:col-span-3 lg:col-span-2 relative open-modal cursor-pointer group overflow-hidden rounded-[20px]" data-modal="modal1">
            <img 
              src="<?php echo esc_url($main_img ?: get_template_directory_uri().'/img/placeholder.png'); ?>" 
              alt="<?php echo esc_attr($title); ?>" 
              class="w-full h-full object-cover rounded-[20px] group-hover:scale-125 transition-transform duration-700 ease-out"
            >
            <!-- Botón "Mostrar más fotos" -->
            <button 
              class="absolute bottom-4 left-4 bg-[#FFF]/70  text-gray-800 px-4 py-2 rounded-[6px] shadow flex items-center gap-2 font-secundaria">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                  <path d="M4.16667 5.83333H5C5.44203 5.83333 5.86595 5.65774 6.17851 5.34518C6.49107 5.03262 6.66667 4.60869 6.66667 4.16667C6.66667 3.94565 6.75446 3.73369 6.91074 3.57741C7.06702 3.42113 7.27899 3.33333 7.5 3.33333H12.5C12.721 3.33333 12.933 3.42113 13.0893 3.57741C13.2455 3.73369 13.3333 3.94565 13.3333 4.16667C13.3333 4.60869 13.5089 5.03262 13.8215 5.34518C14.134 5.65774 14.558 5.83333 15 5.83333H15.8333C16.2754 5.83333 16.6993 6.00893 17.0118 6.32149C17.3244 6.63405 17.5 7.05797 17.5 7.5V15C17.5 15.442 17.3244 15.8659 17.0118 16.1785C16.6993 16.4911 16.2754 16.6667 15.8333 16.6667H4.16667C3.72464 16.6667 3.30072 16.4911 2.98816 16.1785C2.67559 15.8659 2.5 15.442 2.5 15V7.5C2.5 7.05797 2.67559 6.63405 2.98816 6.32149C3.30072 6.00893 3.72464 5.83333 4.16667 5.83333Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M7.5 10.8333C7.5 11.4964 7.76339 12.1323 8.23223 12.6011C8.70107 13.0699 9.33696 13.3333 10 13.3333C10.663 13.3333 11.2989 13.0699 11.7678 12.6011C12.2366 12.1323 12.5 11.4964 12.5 10.8333C12.5 10.1703 12.2366 9.53441 11.7678 9.06556C11.2989 8.59672 10.663 8.33333 10 8.33333C9.33696 8.33333 8.70107 8.59672 8.23223 9.06556C7.76339 9.53441 7.5 10.1703 7.5 10.8333Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Mostrar <?php echo (int)max(0, $count_imgs - 0); ?> fotos
            </button>
            <!-- Icono de favorito -->
            
          </div>
    
          <!-- Imágenes pequeñas -->
          <div class="max-md:hidden grid grid-rows-3 lg:grid-cols-2 lg:grid-rows-2 w-full gap-4">
            <img 
              src="<?php echo esc_url($images[1] ?? $main_img); ?>" 
              alt="Imagen 1" 
              class="w-full h-full object-cover rounded-[20px]"
            >
            <img 
              src="<?php echo esc_url($images[2] ?? $main_img); ?>" 
              alt="Imagen 2" 
              class="w-full h-full object-cover rounded-[20px]"
            >
            <img 
              src="<?php echo esc_url($images[3] ?? $main_img); ?>" 
              alt="Imagen 3" 
              class="w-full h-full object-cover rounded-[20px]"
            >
            <img 
              src="<?php echo esc_url($images[4] ?? $main_img); ?>" 
              alt="Imagen 3" 
              class="w-full h-full hidden lg:block object-cover rounded-[20px]"
            >
          </div>
        </div>

      <hr class="border-none h-[1px] bg-[#BBBBBB] my-10">

       <!-- Modal -->
      <div id="modal1" class="modal ">
        <div class="modal-content">
          <span class="close-modal hidden" data-modal="modal1">&times;</span>
          <div class="image-slider space-y-4">
            <div class="images">
              <?php foreach ($images as $u): ?>
                <img src="<?php echo esc_url($u); ?>" alt="<?php echo esc_attr($title); ?>">
              <?php endforeach; ?>
            </div>
            <div class="thumbnails ">
              <?php foreach ($images as $u): ?>
                <img src="<?php echo esc_url($u); ?>" alt="<?php echo esc_attr($title); ?>">
              <?php endforeach; ?>
            </div>
            <div class="slider-info">
              <span class="image-index">1/<?php echo (int)$count_imgs; ?></span>
            </div>
            <div class="back-btn">
              <div class="custom-prev">
                <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="">
              </div>
            </div>
            <div class="next-btn">
              <div class="custom-next">
                <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container max-w-[1600px] px-6">
      
      <div class="grid grid-cols-1 lg:grid-cols-[1.3fr_1fr] ">
        <div>
          <h1 class="text-[40px] font-principal leading-none mb-4"><?php echo esc_html($title); ?></h1>
          <div class="text-[16px] font-medium font-secundaria bg-[#EAF4FF] rounded-[4px] px-2 py-1.5 mb-4 w-min whitespace-nowrap">
            <?php echo $badge_text; ?>
          </div>
          <p class="font-secundaria text-[16px] text-[#5E5E5E] mb-4">
            <?php echo esc_html($address); ?>
          </p>
          <div class="font-secundaria text-[30px] font-semibold mb-4">
            <?php echo esc_html($price_txt); ?>
          </div>
          <div class="flex items-center gap-4 font-secundaria ">
            <?php if ($beds !== ''): ?>
              <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                  src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> <?php echo esc_html($beds); ?></span>
            <?php endif; ?>
            <?php
              $area_txt = '';
              if ($built !== '')      $area_txt = number_format((float)$built, 2, '.', '') . 'm2';
              elseif ($lot !== '')    $area_txt = number_format((float)$lot,   2, '.', '') . 'm2';
            ?>
            <?php if ($area_txt): ?>
              <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                  src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> <?php echo esc_html($area_txt); ?></span>
            <?php endif; ?>
            <?php if ($baths !== ''): ?>
              <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                  src="<?php echo get_template_directory_uri(); ?>/img/propiedadInterna/ducha.svg" alt=""> <?php echo esc_html($baths); ?></span>
            <?php endif; ?>
          </div>

          <hr class="border-none h-[1px] bg-[#BBBBBB] my-10">

          <div>
            <h3 class="font-principal text-[30px] mb-3">Descripción</h3>
            <div class="font-secundaria text-[16px] prose max-w-none">
              <?php the_content(); ?>
            </div>
          </div>

          <hr class="border-none h-[1px] bg-[#BBBBBB] my-10">

          <div class="">
            <h3 class="font-principal text-[30px] mb-3">Características</h3>
            <ul class="font-secundaria text-[16px] space-y-3">
              <?php if ($beds !== ''): ?>
                <li class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> Dormitorios: <?php echo esc_html($beds); ?></li>
              <?php endif; ?>
              <?php if ($baths !== ''): ?>
                <li class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> Baños: <?php echo esc_html($baths); ?></li>
              <?php endif; ?>
              <?php if ($built !== ''): ?>
                <li class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> Área construida: <?php echo esc_html(number_format((float)$built, 2, '.', '')); ?> m²</li>
              <?php endif; ?>
              <?php if ($lot !== ''): ?>
                <li class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> Área de terreno: <?php echo esc_html(number_format((float)$lot, 2, '.', '')); ?> m²</li>
              <?php endif; ?>
              <?php
                $year = get_post_meta($pid, '_ct_year_built', true);
                if ($year !== ''):
              ?>
                <li class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> Año de construcción: <?php echo esc_html($year); ?></li>
              <?php endif; ?>
            </ul>
          </div>

          <hr class="border-none h-[1px] bg-[#BBBBBB] my-10">

          <div>
            <h3 class="font-principal text-[30px] mb-3">Adicionales</h3>
            <div class="flex items-center gap-10 font-secundaria">
              <div class="space-y-4">
                <?php foreach ($col1 as $name): ?>
                  <div class="flex items-center gap-2">
                    <span class="bg-[#EAF4FF] flex items-center justify-center w-[39px] h-[41px] rounded-[4px]">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                    </span> <?php echo esc_html($name); ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="space-y-4">
                <?php foreach ($col2 as $name): ?>
                  <div class="flex items-center gap-2">
                    <span class="bg-[#EAF4FF] flex items-center justify-center w-[39px] h-[41px] rounded-[4px]">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                    </span> <?php echo esc_html($name); ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <hr class="border-none h-[1px] bg-[#BBBBBB] my-10">

          <div>
            <h3 class="font-principal text-[30px] mb-3">
              Ubicación
            </h3>
            <p class="flex items-center font-secundaria text-[16px] gap-2 text-black mb-6">
              <img src="<?php echo get_template_directory_uri(); ?>/img/favoritas/ubi_ico.svg" class="w-[13px]" alt=""><?php echo esc_html($address); ?>
            </p>

            <div class="rounded-[20px] overflow-hidden w-full max-w-[680px] h-[400px] border border-[#e9e9e9] shadow-md">
              <iframe
                src="<?php echo esc_url($map_src); ?>"
                width="100%" height="100%"  allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>

            <div class="flex items-center gap-2">
              <a href="<?php echo esc_url($maps_link); ?>" target="_blank" class="btn-bluehouse gap-2 w-min !px-8 mt-10">
                Ver por Google Maps <img src="<?php echo get_template_directory_uri(); ?>/img/propiedadInterna/location.svg" alt="">
              </a>
              <a href="<?php echo esc_url($waze_link); ?>" target="_blank" class="btn-bluehouse gap-2 w-min !px-8 mt-10">
                Ver por Waze  <img src="<?php echo get_template_directory_uri(); ?>/img/propiedadInterna/wazze.svg" alt="">
              </a>
            </div>
          </div>
        </div>

        <div class=" max-w-[400px] flex flex-col items-center justify-start mx-auto lg:mr-0 mt-16 lg:mt-0">
          <h3 class="font-secundaria text-[24px] font-medium text-center mb-4">Consulta por esta propiedad</h3>
          <form class="bg-[#7D95A7] p-6 rounded-[12px]  space-y-4" method="post" action="">
  <?php wp_nonce_field('capitali_form', 'capitali_form_nonce'); ?>
  <input type="hidden" name="capitali_action" value="send_form">
  <input type="hidden" name="form_origin" value="<?php echo esc_url((is_ssl() ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>">

  <div class="input-wrapper font-secundaria">
    <input type="text" id="nombre" name="nombre" placeholder=" " required />
    <label for="nombre">Nombre completo</label>
  </div>

  <div class="input-wrapper font-secundaria">
    <input type="email" id="email" name="email" placeholder="" required />
    <label for="email">Email</label>
  </div>

  <div class="flex items-center gap-2">
    <div class="input-wrapper font-secundaria">
      <input type="text" id="telefono" name="telefono" placeholder=" " />
      <label for="telefono">Teléfono</label>
    </div>
    <div class="input-wrapper font-secundaria">
      <input type="text" id="dni" name="dni" placeholder=" " />
      <label for="dni">Dni</label>
    </div>
  </div>

  <div class="input-wrapper2 font-secundaria">
    <label for="message">Mensaje</label>
    <textarea id="message" name="message" placeholder=""></textarea>
  </div>

  <!-- Datos útiles de la propiedad -->
  <input type="hidden" name="propiedad_titulo" value="<?php echo esc_attr($title); ?>">
  <input type="hidden" name="propiedad_enlace" value="<?php the_permalink(); ?>">

  <div class="flex flex-col gap-2.5">
    <div class="flex items-center ">
      <div class="checkbox-wrapper-46">
        <input type="checkbox" id="cbx-52" class="inp-cbx" name="acepta_terminos" value="1" required />
        <label for="cbx-52" class="cbx flex items-start">
          <span class="pr-4 !mt-1">
            <svg viewBox="0 0 12 10" height="10px" width="12px">
              <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
            </svg>
          </span>
          <span class="font-secundaria text-white  text-[14px]">
            Acepto los términos y condiciones de uso y
            <a href="/" class="font-semibold underline">Políticas de privacidad.</a>
          </span>
        </label>
      </div>
    </div>

    <div class="flex items-center ">
      <div class="checkbox-wrapper-46">
        <input type="checkbox" id="cbx-53" class="inp-cbx" name="acepta_marketing" value="1" />
        <label for="cbx-53" class="cbx flex items-start">
          <span class="pr-4 !mt-1">
            <svg viewBox="0 0 12 10" height="10px" width="12px">
              <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
            </svg>
          </span>
          <span class="font-secundaria text-white  text-[14px]">Acepto recibir comunicaciones publicitarias y promocionales.</span>
        </label>
      </div>
    </div>

    <button type="submit" class="btn-bluehouse gap-3 !bg-white !text-black mt-4 mb-2">
      Enviar consulta
      <img src="<?php echo get_template_directory_uri(); ?>/img/propiedadInterna/email_ico.svg" alt="">
    </button>

    <a href="https://wa.me/529996417052?text=Hola%2C%20estoy%20interesado" target="_blank" class="btn-bluehouse gap-3 !bg-transparent border border-white">
      Contáctanos
      <img src="<?php echo get_template_directory_uri(); ?>/img/propiedadInterna/wsp-white_ico.svg" alt="">
    </a>
  </div>
</form>
<?php if (isset($_GET['form'])): ?>
  <?php if ($_GET['form'] === 'ok'): ?>
    <div class="p-3 mt-3 rounded bg-green-600 text-white">¡Gracias! Tu mensaje fue enviado correctamente.</div>
  <?php else: ?>
    <div class="p-3 mt-3 rounded bg-red-600 text-white">
      Hubo un problema al enviar el formulario.
      <?php if (!empty($_GET['msg'])) echo ' '.esc_html($_GET['msg']); ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <?php
    // -------- Propiedades similares (misma city o property_type) --------
    $tax_q = ['relation' => 'OR'];
    if (!empty($city_names)) {
      $tax_q[] = ['taxonomy' => 'city','field' => 'name','terms' => $city_names];
    }
    if (!empty($ptype_names)) {
      $tax_q[] = ['taxonomy' => 'property_type','field' => 'name','terms' => $ptype_names];
    }

    $rel_args = [
      'post_type'      => 'listings',
      'post_status'    => 'publish',
      'posts_per_page' => 8,
      'post__not_in'   => [$pid],
      'tax_query'      => count($tax_q) > 1 ? $tax_q : [],
      'orderby'        => 'date',
      'order'          => 'DESC',
    ];
    $rel = new WP_Query($rel_args);
  ?>

  <section class="pb-20 pt-40 md:pt-32 mt-20 bg-[#EEEEEE]">
    <div class="container max-w-[1600px]">
        <div class="mb-6 md:mb-10 flex items-end gap-6">
            <div class="flex flex-col" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <h4 class="flex items-center gap-2 font-secundaria text-[16px] mb-2"><img
                        src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> Mejores oportunidades</h4>
                <h1 class="font-principal text-[34px] md:text-[48px] font-normal leading-none">Propiedades similares</h1>
            </div>
            <div class="hidden md:flex items-center gap-4" data-aos="fade-up" data-aos-duration="1000"
                data-aos-once="true">
                <div class="custom-prev-home-propiedades">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                </div>
                <div class="custom-next-home-propiedades">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                </div>
            </div>
        </div>

        <div class="max-w-[1600px] mx-auto paginacionPropiedadesDestacadas">
           <div class="hidden md:block">
              <div class="swiper propiedadesDestacadasSwiper">
                  <div class="swiper-wrapper pb-10 pt-[10px]" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">

                    <?php if ($rel->have_posts()): while ($rel->have_posts()): $rel->the_post();
                      $rid   = get_the_ID();
                      $rimg  = ci_main_image($rid);
                      $rimgs = ci_slider_images($rid);
                      $rprice= get_post_meta($rid, '_ct_price', true);
                      $rcur  = get_post_meta($rid, '_ct_currency', true) ?: 'MXN';
                      $raddr = get_post_meta($rid, '_ct_address', true);
                      $rbeds = get_post_meta($rid, '_ct_bedrooms', true);
                      $rbuilt= get_post_meta($rid, '_ct_construction', true);
                      $rprice_txt = ci_price_fmt($rprice, $rcur);
                    ?>
                      <div class="swiper-slide ">
                          <div class="group cardpropiedades max-w-full bg-white relative flex flex-col sombraCard rounded-t-[20px] rounded-b-[20px] overflow-hidden ">
                              <div class="w-full  h-[200px] relative ">
                                  <div class="swiper imagenCarousel relative ">
                                      <div class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent"></div>

                                      <div class="swiper-wrapper ">
                                          <?php
                                            // hasta 3 imágenes
                                            $to_show = array_slice($rimgs ?: [$rimg], 0, 3);
                                            foreach ($to_show as $ru):
                                          ?>
                                            <div class="swiper-slide ">
                                              <img src="<?php echo esc_url($ru); ?>" class="w-full h-full object-cover object-bottom" alt="<?php echo esc_attr(get_the_title($rid)); ?>">
                                            </div>
                                          <?php endforeach; ?>
                                      </div>
                                      <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
                                  </div>

                               
                              </div>

                              <a href="<?php the_permalink(); ?>" class="px-4 pt-4 pb-2 a-card-propiedades">
                                  <div class="font-secundaria text-[18px] font-medium leading-snug my-1">
                                      <h1 class="block mb-0.5"><?php the_title(); ?></h1>
                                      <span><?php echo esc_html($rprice_txt); ?></span>
                                  </div>
                                  <p class="text-[14px] font-secundaria mb-0.5">
                                      <?php echo esc_html($raddr); ?>
                                  </p>
                                  <div class="text-[14px] font-secundaria flex items-center gap-2">
                                      <span><?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'ct_status', ['fields'=>'names'])) ); ?></span>
                                      <div class="flex items-center gap-2 leading-snug">
                                          <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> <?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'city', ['fields'=>'names'])) ); ?></span>
                                          <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> <?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'property_type', ['fields'=>'names'])) ); ?></span>
                                      </div>
                                  </div>
                                  <div class="mt-6 mb-3 flex items-center justify-between">
                                      <div class="flex items-center gap-4 font-secundaria ">
                                          <?php if ($rbeds !== ''): ?>
                                          <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1.5"><img src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> <?php echo esc_html($rbeds); ?></span>
                                          <?php endif; ?>
                                          <?php if ($rbuilt !== ''): ?>
                                          <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1.5"><img src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> <?php echo esc_html(number_format((float)$rbuilt, 2, '.', '')); ?>m2</span>
                                          <?php endif; ?>
                                      </div>
                                      <span class="text-[14px] font-secundaria text-[#A8A8A8] font-normal pr-3"><?php echo esc_html( get_the_date('j M.') ); ?></span>
                                  </div>
                              </a>
                          </div>
                      </div>
                    <?php endwhile; wp_reset_postdata(); endif; ?>

                  </div>
              </div>
          <!-- Paginación -->
          <div class="swiper-pagination-home-destacadas flex md:hidden items-center justify-center mb-6"
              data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
           </div>

           <div class="w-min mx-auto max-md:hidden" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
              <a href="/propiedades" class="btn-bluehouse "> Ver todas las propiedades </a>
          </div>

                <!-- movil -->
                <div class="flex md:hidden flex-col gap-10">
                  <?php
                    // Reutiliza consulta para móvil (si no hay, no muestra)
                    if (!isset($rel) || !$rel->have_posts()) {
                      $rel = new WP_Query($rel_args);
                    }
                    if ($rel->have_posts()): while ($rel->have_posts()): $rel->the_post();
                      $rid   = get_the_ID();
                      $rimg  = ci_main_image($rid);
                      $rimgs = ci_slider_images($rid);
                      $rprice= get_post_meta($rid, '_ct_price', true);
                      $rcur  = get_post_meta($rid, '_ct_currency', true) ?: 'MXN';
                      $raddr = get_post_meta($rid, '_ct_address', true);
                      $rbeds = get_post_meta($rid, '_ct_bedrooms', true);
                      $rbuilt= get_post_meta($rid, '_ct_construction', true);
                      $rprice_txt = ci_price_fmt($rprice, $rcur);
                      $to_show = array_slice($rimgs ?: [$rimg], 0, 3);
                  ?>
                  <div class="swiper-slide ">
                    <div class="group cardpropiedades max-w-full relative flex flex-col sombraCard rounded-t-[20px] rounded-b-[20px] overflow-hidden ">
                        <div class="w-full  h-[200px] relative ">
                            <div class="swiper imagenCarousel relative ">
                                <div class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent"></div>
                                <div class="swiper-wrapper ">
                                  <?php foreach ($to_show as $ru): ?>
                                    <div class="swiper-slide ">
                                      <img src="<?php echo esc_url($ru); ?>" class="w-full h-full object-cover object-bottom" alt="<?php echo esc_attr(get_the_title($rid)); ?>">
                                    </div>
                                  <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
                            </div>
                          
                        </div>
                        <a href="<?php the_permalink(); ?>" class="px-4 pt-4 pb-2 a-card-propiedades">
                            <div class="font-secundaria text-[18px] font-medium leading-snug">
                                <h1 class="block"><?php the_title(); ?></h1>
                                <span><?php echo esc_html($rprice_txt); ?></span>
                            </div>
                            <hr class="h-[1px] w-full bg-black border-none mt-2 mb-1 opacity-20">
                            <p class="text-[14px] font-secundaria ">
                                <?php echo esc_html($raddr); ?>
                            </p>
                            <hr class="h-[1px] w-full bg-black border-none my-1 opacity-20">
                            <div class="text-[14px] font-secundaria flex items-center gap-2">
                                <span><?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'ct_status', ['fields'=>'names'])) ); ?></span>
                                <div class="flex items-center gap-2 leading-snug">
                                    <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> <?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'city', ['fields'=>'names'])) ); ?></span>
                                    <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt=""> <?php echo esc_html( implode(', ', wp_get_post_terms($rid, 'property_type', ['fields'=>'names'])) ); ?></span>
                                </div>
                            </div>
                            <hr class="h-[1px] w-full bg-black border-none mt-1 mb-2 opacity-20">
                            <div class="mt-6 mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-4 font-secundaria ">
                                    <?php if ($rbeds !== ''): ?>
                                    <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1.5"><img src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> <?php echo esc_html($rbeds); ?></span>
                                    <?php endif; ?>
                                    <?php if ($rbuilt !== ''): ?>
                                    <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1.5"><img src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> <?php echo esc_html(number_format((float)$rbuilt, 2, '.', '')); ?>m2</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-[14px] font-secundaria text-[#A8A8A8] font-normal pr-3"><?php echo esc_html( get_the_date('j M.') ); ?></span>
                            </div>
                        </a>
                    </div>
                  </div>
                  <?php endwhile; wp_reset_postdata(); endif; ?>
                </div>

                <div class="w-min mx-auto md:hidden" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                  <a href="/propiedades" class="btn-bluehouse "> Ver todas las propiedades </a>
              </div>
        </div>
    </div>
  </section>
</main>
<input type="hidden" id="slider-images-json" value='<?php echo esc_attr( wp_json_encode( !empty($images) ? array_values($images) : array_filter([$main_img]) ) ); ?>'>

<?php
endwhile; endif;
get_footer();


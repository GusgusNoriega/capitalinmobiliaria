<?php
/* --------------------------------------------------------------------------
 * Template Name: template propiedades2
 * Descripción  : Selecciona un CPT y muestra n posts con TODOS sus campos.
 * Autor        : Gustavo Noriega
 * -------------------------------------------------------------------------- */

get_header();

/** ========================= Helpers ========================= */
function capi_get($key, $default = null) {
  return isset($_GET[$key]) ? wp_unslash($_GET[$key]) : $default;
}

function capi_get_array($key) {
  if (!isset($_GET[$key])) return [];
  $v = $_GET[$key];
  if (is_array($v)) return array_map('sanitize_text_field', $v);
  // permitir CSV
  return array_filter(array_map('sanitize_text_field', array_map('trim', explode(',', $v))));
}

function capi_num_or_null($v) {
  if ($v === '' || $v === null) return null;
  return is_numeric($v) ? (0 + $v) : null;
}

/** Obtener imágenes robusto: _ct_slider (doble serialize) -> image_to_attach_ids (CSV) -> _thumbnail_url -> featured */
// Normaliza URL quitando la query (?version=...) para deduplicar
function capi_normalize_url($url) {
  $parts = wp_parse_url($url);
  if (!$parts) return $url;
  $scheme = isset($parts['scheme']) ? $parts['scheme'].'://' : '';
  $host   = $parts['host'] ?? '';
  $port   = isset($parts['port']) ? ':'.$parts['port'] : '';
  $path   = $parts['path'] ?? '';
  return $scheme.$host.$port.$path; // sin query, sin fragment
}

function capi_get_property_images($post_id, $limit = null, $include_featured = true) {
  $images = [];

  // 1) _ct_slider (doble serialize posible)
  $raw = get_post_meta($post_id, '_ct_slider', true);
  if (!empty($raw)) {
    $try = maybe_unserialize($raw);
    if (is_string($try) && (strpos($try, 'a:') === 0 || strpos($try, 'i:') === 0)) {
      $try = @maybe_unserialize($try);
    }
    if (is_array($try)) {
      foreach ($try as $id => $url) {
        if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL)) $images[] = $url;
      }
    }
  }

  // 2) image_to_attach_ids (CSV de URLs)
  if (empty($images)) {
    $csv = get_post_meta($post_id, 'image_to_attach_ids', true);
    if (!empty($csv)) {
      $arr = array_map('trim', explode(',', $csv));
      foreach ($arr as $url) {
        if (filter_var($url, FILTER_VALIDATE_URL)) $images[] = $url;
      }
    }
  }

  // 3) _thumbnail_url
  $thumb_meta = get_post_meta($post_id, '_thumbnail_url', true);
  if ($thumb_meta && filter_var($thumb_meta, FILTER_VALIDATE_URL)) {
    // la añadiremos más abajo si $include_featured, para poder priorizarla
  }

  // 4) Destacada de WP
  $thumb_wp = get_the_post_thumbnail_url($post_id, 'large');

  // Si se pide incluir destacada, la ponemos al inicio para priorizar
  if ($include_featured) {
    $feat = $thumb_meta ?: $thumb_wp;
    if ($feat && filter_var($feat, FILTER_VALIDATE_URL)) {
      array_unshift($images, $feat);
    }
  }

  // Deduplicar por URL normalizada (ignorando query params)
  $seen = [];
  $unique = [];
  foreach ($images as $u) {
    $key = capi_normalize_url($u);
    if (isset($seen[$key])) continue;
    $seen[$key] = true;
    $unique[] = $u;
  }

  // Si no quedó nada, usar la destacada de WP o meta como último recurso
  if (empty($unique)) {
    if ($thumb_meta && filter_var($thumb_meta, FILTER_VALIDATE_URL)) $unique[] = $thumb_meta;
    elseif ($thumb_wp) $unique[] = $thumb_wp;
  }

  // Aplicar límite
  if ($limit !== null) {
    $unique = array_slice($unique, 0, (int) $limit);
  }

  return $unique;
}


function capi_format_price($price, $currency) {
  if (!$price) return 'Consultar precio';
  $n = number_format((float)$price, 0, '.', ',');
  // Mostramos símbolo genérico y la moneda si no es USD
  if (strtoupper($currency) === 'USD') return '$' . $n;
  if (strtoupper($currency) === 'MXN') return 'MXN $' . $n;
  if (strtoupper($currency) === 'PEN') return 'S/ ' . $n;
  return $currency . ' $' . $n;
}

/** ========================= Lectura GET ========================= */
$q              = sanitize_text_field( capi_get('q', '') );
$property_types = capi_get_array('property_type'); // array de slugs
$ct_status      = sanitize_text_field( capi_get('ct_status', '') );

$bed_min = capi_num_or_null( capi_get('bedrooms_min', '') );
$bed_max = capi_num_or_null( capi_get('bedrooms_max', '') );

$bath_min = capi_num_or_null( capi_get('bathrooms_min', '') );
$parking_min = capi_num_or_null( capi_get('parking_min', '') );

$price_min = capi_num_or_null( capi_get('price_min', '') );
$price_max = capi_num_or_null( capi_get('price_max', '') );

$surface_type = in_array( capi_get('surface_type', ''), ['construction','lot'], true ) ? capi_get('surface_type') : '';
$surface_min = capi_num_or_null( capi_get('surface_min', '') );
$surface_max = capi_num_or_null( capi_get('surface_max', '') );

$currency = sanitize_text_field( capi_get('currency', '') ); // opcional: USD|MXN|PEN

$sort = capi_get('sort', 'recent'); // price_asc|price_desc|recent
$per_page = max(1, (int) capi_get('per_page', 9));
$paged = max(1, get_query_var('paged') ? get_query_var('paged') : (int) capi_get('paged', 1));

/** ========================= tax_query ========================= */
$tax_query = ['relation' => 'AND'];

if (!empty($property_types)) {
  $tax_query[] = [
    'taxonomy' => 'property_type',
    'field'    => 'slug',
    'terms'    => $property_types,
  ];
}

if (!empty($ct_status)) {
  $tax_query[] = [
    'taxonomy' => 'ct_status',
    'field'    => 'slug',
    'terms'    => [$ct_status],
  ];
}

/** ========================= meta_query ========================= */
$meta_query = ['relation' => 'AND'];


// Dormitorios
if ($bed_min !== null) {
  $meta_query[] = [
    'key'     => '_ct_bedrooms',
    'value'   => $bed_min,
    'type'    => 'NUMERIC',
    'compare' => '>=',
  ];
}
if ($bed_max !== null) {
  $meta_query[] = [
    'key'     => '_ct_bedrooms',
    'value'   => $bed_max,
    'type'    => 'NUMERIC',
    'compare' => '<=',
  ];
}

// Baños (mínimo)
if ($bath_min !== null) {
  $meta_query[] = [
    'key'     => '_ct_bathrooms',
    'value'   => $bath_min,
    'type'    => 'NUMERIC',
    'compare' => '>=',
  ];
}

// Estacionamientos (mínimo)
if ($parking_min !== null) {
  $meta_query[] = [
    'key'     => '_ct_parking_spaces',
    'value'   => $parking_min,
    'type'    => 'NUMERIC',
    'compare' => '>=',
  ];
}

// Precio
if ($price_min !== null) {
  $meta_query[] = [
    'key'     => '_ct_price',
    'value'   => $price_min,
    'type'    => 'NUMERIC',
    'compare' => '>=',
  ];
}
if ($price_max !== null) {
  $meta_query[] = [
    'key'     => '_ct_price',
    'value'   => $price_max,
    'type'    => 'NUMERIC',
    'compare' => '<=',
  ];
}

// Moneda exacta (opcional)
if (!empty($currency)) {
  $meta_query[] = [
    'key'     => '_ct_currency',
    'value'   => strtoupper($currency),
    'compare' => '=',
  ];
}

// Superficie según tipo
if (!empty($surface_type) && ($surface_min !== null || $surface_max !== null)) {
  $surface_key = $surface_type === 'construction' ? '_ct_construction' : '_ct_lot_size';
  if ($surface_min !== null) {
    $meta_query[] = [
      'key'     => $surface_key,
      'value'   => $surface_min,
      'type'    => 'NUMERIC',
      'compare' => '>=',
    ];
  }
  if ($surface_max !== null) {
    $meta_query[] = [
      'key'     => $surface_key,
      'value'   => $surface_max,
      'type'    => 'NUMERIC',
      'compare' => '<=',
    ];
  }
}

/** ========================= orderby ========================= */
$orderby = 'date';
$order   = 'DESC';
$meta_key = '';

if ($sort === 'price_asc') {
  $orderby  = 'meta_value_num';
  $order    = 'ASC';
  $meta_key = '_ct_price';
} elseif ($sort === 'price_desc') {
  $orderby  = 'meta_value_num';
  $order    = 'DESC';
  $meta_key = '_ct_price';
} else {
  // recent (fecha)
  $orderby = 'date';
  $order   = 'DESC';
}

/** ========================= WP_Query ========================= */
$args = [
  'post_type'      => 'listings',
  'post_status'    => 'publish',
  'posts_per_page' => $per_page,
  'paged'          => $paged,
  's'              => $q, // también buscamos por título/contenido
  'tax_query'      => count($tax_query) > 1 ? $tax_query : [],
  'meta_query'     => count($meta_query) > 1 ? $meta_query : [],
  'orderby'        => $orderby,
  'order'          => $order,
];

if ($meta_key) $args['meta_key'] = $meta_key;

$query = new WP_Query($args);

// Para contador "Mostrando X - Y de N"
$total = (int) $query->found_posts;
$from  = $total ? (($paged - 1) * $per_page + 1) : 0;
$to    = min($from + $per_page - 1, $total);

// Utilidad para mantener parámetros en paginación
function capi_pagination_base() {
  global $wp;
  $current_url = home_url(add_query_arg([], $wp->request));
  $args = $_GET;
  unset($args['paged']);
  $glue = strpos($current_url, '?') === false ? '?' : '&';
  return esc_url($current_url) . $glue . http_build_query($args) . (empty($args) ? '' : '&') . 'paged=%#%';
}

?>
<main>
  <!-- encabezado -->
  <div class="bg-[#09A8DD] mt-[94px]">
    <div class="container max-w-[1600px] relative lg:h-[200px]">
      <h1
        class="font-principal text-[30px] max-lg:hidden absolute bottom-[40%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[946px] text-start text-white">
        Lorem ipsum dolor sit amet consectetur. Nisl.</h1>
      <h1 class="font-principal text-[30px] py-10 lg:hidden text-start text-white">
        Lorem ipsum dolor sit amet consectetur. Nisl.</h1>

      <div class="max-lg:hidden absolute -bottom-[80%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-40">
  <div class="bg-white px-4 py-4 rounded-[20px] w-full lg:w-[946px] shadow-xl" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">

    <div class="w-full">
      <form method="get" class="flex items-center justify-between h-fit w-full gap-2">
        <!-- Fijamos estado a venta (comprar) -->
        <input type="hidden" name="ct_status" value="venta" />

        <!-- Dropdown: Tipo de propiedad -->
        <div class="custom-select max-lg:hidden">
          <div class="select-title">
            Inmueble
            <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </div>

          <div class="select-options hidden ">
            <p class="font-secundaria text-[14px] px-3 py-2 font-medium"> Tipo de inmueble</p>

            <div class="flex items-center gap-2 w-full">
              <div class="checkbox-wrapper-50">
                <input type="checkbox" name="property_type[]" value="departamento" id="cbx-11" class="inp-cbx"
                  <?php if (!empty($_GET['property_type'])) { $pts = (array) $_GET['property_type']; checked(in_array('departamento', $pts, true)); } ?> />
                <label for="cbx-11" class="cbx"><span>
                  <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                </span><span class="font-secundaria text-black  text-[14px]"> Departamento</span></label>
              </div>
            </div>

            <div class="flex items-center gap-2 w-full">
              <div class="checkbox-wrapper-50">
                <input type="checkbox" name="property_type[]" value="casa" id="cbx-12" class="inp-cbx"
                  <?php if (!empty($_GET['property_type'])) { $pts = (array) $_GET['property_type']; checked(in_array('casa', $pts, true)); } ?> />
                <label for="cbx-12" class="cbx"><span>
                  <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                </span><span class="font-secundaria text-black  text-[14px]"> Casa</span></label>
              </div>
            </div>

            <div class="flex items-center gap-2 w-full">
              <div class="checkbox-wrapper-50">
                <input type="checkbox" name="property_type[]" value="terreno" id="cbx-13" class="inp-cbx"
                  <?php if (!empty($_GET['property_type'])) { $pts = (array) $_GET['property_type']; checked(in_array('terreno', $pts, true)); } ?> />
                <label for="cbx-13" class="cbx"><span>
                  <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                </span><span class="font-secundaria text-black  text-[14px]">Terreno</span></label>
              </div>
            </div>

            <div class="flex items-center gap-2 w-full">
              <div class="checkbox-wrapper-50">
                <input type="checkbox" name="property_type[]" value="oficina" id="cbx-14" class="inp-cbx"
                  <?php if (!empty($_GET['property_type'])) { $pts = (array) $_GET['property_type']; checked(in_array('oficina', $pts, true)); } ?> />
                <label for="cbx-14" class="cbx"><span>
                  <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                </span><span class="font-secundaria text-black  text-[14px]">Oficina</span></label>
              </div>
            </div>
          </div>
        </div>

        <!-- Input: Buscar por distrito (dirección/ciudad) -->
        <input type="text" name="q" value="<?php echo isset($_GET['q']) ? esc_attr(wp_unslash($_GET['q'])) : ''; ?>"
          class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
          placeholder="Buscar por distrito" />


        <!-- Botón de búsqueda -->
        <button type="button"
          class="w-[125px] h-[52px] px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-modal" data-modal="modalFiltro">
          Más filtros
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14" fill="none">
            <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
            <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
            <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
            <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
          </svg>
        </button>
        <button type="submit" class="hidden md:block min-w-[50px] boton-buscador-fondo">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-search boton-buscador" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"></path>
                                    </svg>
        </button>
      </form>
    </div>

  </div>
</div>

    </div>

    <!-- modal -->
    <div id="modalFiltro" class="modal hidden">
      <div class="modal-content mx-4 !max-w-[500px] bg-red-500">
        <span class="close-modal hidden" data-modal="modalFiltro">&times;</span>
        <div class="max-w-[484px]  bg-white mx-auto  border border-gray-200  rounded-[16px] relative overflow-hidden">
          <h2 class="text-[20px] font-secundaria font-medium text-center mt-3">Filtro</h2>
          <hr class="border-none h-[1px] bg-[#8D8D8D] mt-2 mb-4 mx-4">

          <!-- FORM DEL MODAL: manda más GET -->
          <form method="get" class="overflow-y-scroll h-[500px] px-8 py-6 ">
            <!-- Mantener los GET existentes -->
            <?php
            // mantener ct_status al enviar desde modal
            if ($ct_status): ?>
              <input type="hidden" name="ct_status" value="<?php echo esc_attr($ct_status); ?>">
            <?php endif; ?>
            <?php if (!empty($q)): ?>
              <input type="hidden" name="q" value="<?php echo esc_attr($q); ?>">
            <?php endif; ?>
            <?php foreach ($property_types as $pt): ?>
              <input type="hidden" name="property_type[]" value="<?php echo esc_attr($pt); ?>">
            <?php endforeach; ?>

            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Estado</h2>
              <div class="grid grid-cols-2 items-start">
                <div>
                  <div class="flex items-center gap-2 w-full ">
                    <div class="checkbox-wrapper-50 ">
                      <input type="radio" name="ct_status" value="venta" id="cbx-011" class="inp-cbx" <?php checked($ct_status==='venta'); ?> />
                      <label for="cbx-011" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                      </span><span class="font-secundaria text-black  text-[14px]"> En venta</span></label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="radio" name="ct_status" value="renta" id="cbx-012" class="inp-cbx" <?php checked($ct_status==='renta'); ?> />
                      <label for="cbx-012" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px"><polyline points="1.5 6 4.5 9 10.5 1"></polyline></svg>
                      </span><span class="font-secundaria text-black  text-[14px]">En alquiler</span></label>
                    </div>
                  </div>
                </div>
               
              </div>
            </div>

            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Superficie m<sup>2</sup></h3>
              <div class="flex items-center gap-4">
                <div>
                  <label class="radio-button">
                    <input id="option1" name="surface_type" type="radio" value="construction" <?php checked($surface_type==='construction' || $surface_type===''); ?>>
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Techada</span>
                  </label>
                </div>
                <div>
                  <label class="radio-button">
                    <input id="option2" name="surface_type" type="radio" value="lot" <?php checked($surface_type==='lot'); ?>>
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Total</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="font-secundaria flex items-center gap-2 max-w-[200px] mb-4">
              <input type="number" class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Desde" name="surface_min" value="<?php echo esc_attr($surface_min); ?>">
              <input type="number" class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Hasta" name="surface_max" value="<?php echo esc_attr($surface_max); ?>">
            </div>

            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Baños</h3>
              <fieldset class="space-x-2 font-secundaria flex  items-start justify-start">
                <?php
                $bath_values = [1,2,3,4];
                foreach ($bath_values as $i => $val):
                  $id = 'bano-'.$val;
                  $checked = ($bath_min !== null && (int)$bath_min === $val) || ($bath_min === null && $val === 1);
                ?>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="bathrooms_min" value="<?php echo esc_attr($val); ?>" id="<?php echo esc_attr($id); ?>" class="radio-boxes__input" <?php checked($checked); ?>>
                  <span class="radio-boxes__label"><?php echo esc_html($val === 4 ? '+4' : $val); ?></span>
                </label>
                <?php endforeach; ?>
              </fieldset>
            </div>

            <div class="mb-4">
                <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Habitaciones</h3>
                <fieldset class="space-x-2 font-secundaria flex items-start justify-start">
                    <?php
                    // Asegúrate de tener $bed_min definido antes (p. ej. desde $_GET['bedrooms_min'])
                    // $bed_min = isset($_GET['bedrooms_min']) && $_GET['bedrooms_min'] !== '' ? (int) $_GET['bedrooms_min'] : null;

                    $bed_values = [1,2,3,4];
                    foreach ($bed_values as $i => $val):
                    $id = 'hab-'.$val;
                    $checked = ($bed_min !== null && (int)$bed_min === $val) || ($bed_min === null && $val === 1);
                    ?>
                    <label class="radio-boxes__boxFiltro">
                    <input type="radio"
                            name="bedrooms_min"
                            value="<?php echo esc_attr($val); ?>"
                            id="<?php echo esc_attr($id); ?>"
                            class="radio-boxes__input"
                            <?php checked($checked); ?>>
                    <span class="radio-boxes__label"><?php echo esc_html($val === 4 ? '+4' : $val); ?></span>
                    </label>
                    <?php endforeach; ?>
                </fieldset>
            </div>


            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Estacionamientos</h3>
              <fieldset class="space-x-2 font-secundaria  flex  items-start justify-start">
                <?php
                $park_values = [1,2,3,4];
                foreach ($park_values as $val):
                  $id = 'park-'.$val;
                  $checked = ($parking_min !== null && (int)$parking_min === $val) || ($parking_min === null && $val === 1);
                ?>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="parking_min" value="<?php echo esc_attr($val); ?>" id="<?php echo esc_attr($id); ?>" class="radio-boxes__input" <?php checked($checked); ?>>
                  <span class="radio-boxes__label"><?php echo esc_html($val === 4 ? '+4' : $val); ?></span>
                </label>
                <?php endforeach; ?>
              </fieldset>
            </div>

          

            <div class="sticky bottom-0 flex items-center justify-between shadow-top-filtro px-8 py-3">
              <a class="font-secundaria text-[16px] font-medium pl-4" href="<?php echo esc_url( get_permalink() ); ?>">Limpiar</a>
              <button type="submit" class="btn-bluehouse">Mostrar Resultados</button>
            </div>
          </form>

        </div>
      </div>
    </div>

    <!-- modal responsive -->
    <div id="modalFiltroResponsive" class="modal hidden">
      <div class=" w-full h-screen  relative">
        <span class="close-secondary-modal absolute right-4 top-0 z-20 cursor-pointer text-[30px]" data-modal="modalFiltroResponsive">&times;</span>
        <div class="  bg-white h-full mx-auto  border border-gray-200   relative overflow-hidden">
          <h2 class="text-[20px] font-secundaria font-medium text-start mt-3 px-8">Filtro </h2>
          <hr class="border-none h-[1px] bg-[#8D8D8D] mt-2 mb-4 ">

          <!-- FORM RESPONSIVE (mismos names) -->
          <form method="get" class="overflow-y-scroll min-h-screen px-8 py-6 ">
            <?php if ($ct_status): ?><input type="hidden" name="ct_status" value="<?php echo esc_attr($ct_status); ?>"><?php endif; ?>
            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Estado</h2>
              <!-- Igual que modal principal (por brevedad omitido) -->
            </div>

            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Superficie m<sup>2</sup></h3>
              <div class="flex items-center gap-4">
                <div>
                  <label class="radio-button">
                    <input id="r1" name="surface_type" type="radio" value="construction" <?php checked($surface_type==='construction' || $surface_type===''); ?>>
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Techada</span>
                  </label>
                </div>
                <div>
                  <label class="radio-button">
                    <input id="r2" name="surface_type" type="radio" value="lot" <?php checked($surface_type==='lot'); ?>>
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Total</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="font-secundaria flex items-center gap-2 max-w-[200px] mb-4">
              <input type="number" class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Desde" name="surface_min" value="<?php echo esc_attr($surface_min); ?>">
              <input type="number" class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Hasta" name="surface_max" value="<?php echo esc_attr($surface_max); ?>">
            </div>

            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Baños</h3>
              <fieldset class="space-x-2 font-secundaria flex  items-start justify-start">
                <?php foreach ([1,2,3,4] as $val): $id = 'rb-b-'.$val; ?>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="bathrooms_min" value="<?php echo esc_attr($val); ?>" class="radio-boxes__input" id="<?php echo esc_attr($id); ?>" <?php checked(($bath_min ?? 1) == $val); ?>>
                  <span class="radio-boxes__label"><?php echo esc_html($val === 4 ? '+4' : $val); ?></span>
                </label>
                <?php endforeach; ?>
              </fieldset>
            </div>

            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Estacionamientos</h3>
              <fieldset class="space-x-2 font-secundaria  flex  items-start justify-start">
                <?php foreach ([1,2,3,4] as $val): $id='rb-p-'.$val; ?>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="parking_min" value="<?php echo esc_attr($val); ?>" class="radio-boxes__input" id="<?php echo esc_attr($id); ?>" <?php checked(($parking_min ?? 1) == $val); ?>>
                  <span class="radio-boxes__label"><?php echo esc_html($val === 4 ? '+4' : $val); ?></span>
                </label>
                <?php endforeach; ?>
              </fieldset>
            </div>

            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Características</h2>
              <!-- (placeholder visual) -->
            </div>

            <div class="sticky bottom-0 flex items-center justify-between shadow-top-filtro px-8 py-3">
              <a class="font-secundaria text-[16px] font-medium pl-4" href="<?php echo esc_url( get_permalink() ); ?>">Limpiar</a>
              <button type="submit" class="btn-bluehouse">Mostrar Resultados</button>
            </div>
          </form>

        </div>
      </div>
    </div>

    <section class="pb-20 pt-16 lg:pt-40 bg-[#EEE]">
      <div class="container max-md:px-[10px] max-w-[1600px]">
        <div class="flex flex-col gap-10">
          <!-- Barra responsive + ordenar -->
          <div class="flex md:flex-row flex-col items-start md:items-center gap-2 lg:hidden">
            <form method="get" class="w-full flex gap-2">
              <?php if ($ct_status): ?><input type="hidden" name="ct_status" value="<?php echo esc_attr($ct_status); ?>"><?php endif; ?>
              <input type="text" name="q" value="<?php echo esc_attr($q); ?>"
                class="border  font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
                placeholder="Buscar por distrito" />
              <div class="flex items-center gap-2">
                <button type="button"
                  class="w-[125px] h-[52px] bg-white px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-secondary-modal" data-modal="modalFiltroResponsive">
                  Más filtros
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14" fill="none">
                    <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
                    <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
                    <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
                    <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
                  </svg>
                </button>

                <!-- Ordenar por -->
                <div class="unique-select-container relative" data-name="sort">
                  <button type="button"
                    class="unique-select-trigger font-secundaria text-[14px] relative rounded-full w-full h-[52px] min-w-[150px] max-w-[150px] flex items-center gap-2 bg-white border border-gray-400  px-4 py-2 text-left focus:outline-none">
                    <span class="unique-select-display w-full">
                      <?php
                        echo $sort==='price_asc' ? 'Menor Precio' : ($sort==='price_desc'?'Mayor Precio':'Recientes');
                      ?>
                    </span>
                    <span class="flex items-center  pointer-events-none w-fit">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/arrowFilter.svg" class="w-max h-full object-cover" alt="">
                    </span>
                  </button>
                  <ul class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto" role="listbox">
                    <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="price_asc">Menor Precio</li>
                    <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="price_desc">Mayor Precio</li>
                    <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="recent">Recientes</li>
                  </ul>
                  <input type="hidden" name="sort" value="<?php echo esc_attr($sort); ?>">
                </div>
              </div>
            </form>
          </div>

          <div class="flex flex-col items-start justify-center max-w-[1000px] w-full  mx-auto gap-8">
            <div class="flex items-center justify-between w-full">
              <p class="font-secundaria text-[16px]" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <?php
                if ($total) {
                  printf('Mostrando %d–%d de %d propiedades', $from, $to, $total);
                } else {
                  echo 'No se encontraron propiedades';
                }
                ?>
              </p>

              <!-- Ordenar por (desktop) -->
              <form method="get" class="unique-select-container relative hidden lg:block" data-name="sort">
                <?php if ($ct_status): ?><input type="hidden" name="ct_status" value="<?php echo esc_attr($ct_status); ?>"><?php endif; ?>
                <?php if (!empty($q)): ?><input type="hidden" name="q" value="<?php echo esc_attr($q); ?>"><?php endif; ?>
                <button type="button"
                  class="unique-select-trigger font-secundaria text-[14px] relative  w-full  min-w-[150px] max-w-[150px] flex items-center gap-2  border-b border-gray-400   py-1 text-left focus:outline-none"
                  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                  <span class="unique-select-display w-full">
                    <?php echo $sort==='price_asc' ? 'Menor Precio' : ($sort==='price_desc'?'Mayor Precio':'Recientes'); ?>
                  </span>
                  <span class="flex items-center  pointer-events-none w-fit">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/arrowFilter.svg" class="w-max h-full object-cover" alt="">
                  </span>
                </button>
                <ul class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto" role="listbox">
                  <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="price_asc">Menor Precio</li>
                  <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="price_desc">Mayor Precio</li>
                  <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="recent">Recientes</li>
                </ul>
                <input type="hidden" name="sort" value="<?php echo esc_attr($sort); ?>">
              </form>
            </div>

            <!-- LOOP DE PROPIEDADES -->
            <div class="flex-col flex gap-6 mb-4 w-full h-full relative !z-0">
              <?php if ($query->have_posts()): ?>
                <?php while ($query->have_posts()): $query->the_post(); ?>
                  <?php
                  $pid   = get_the_ID();
                  $imgs  = capi_get_property_images($pid, 3, true);
                  $price = get_post_meta($pid, '_ct_price', true);
                  $show_price = get_post_meta($pid, '_ct_display_listing_price', true) === 'yes';
                  $currency_meta = get_post_meta($pid, '_ct_currency', true);
                  $price_txt = $show_price ? capi_format_price($price, $currency_meta) : 'Consultar precio';

                  $address = get_post_meta($pid, '_ct_address', true);
                  $beds    = get_post_meta($pid, '_ct_bedrooms', true);
                  $baths   = get_post_meta($pid, '_ct_bathrooms', true);
                  $park    = get_post_meta($pid, '_ct_parking_spaces', true);
                  $m2      = get_post_meta($pid, '_ct_construction', true);
                  if (!$m2 || (float)$m2 <= 0) {
                    $m2 = get_post_meta($pid, '_ct_lot_size', true);
                  }

                  $terms_city = get_the_terms($pid, 'city');
                  $terms_status = get_the_terms($pid, 'ct_status');
                  $terms_type = get_the_terms($pid, 'property_type');

                  $status_txt = $terms_status && !is_wp_error($terms_status) ? ucfirst($terms_status[0]->name) : '';
                  $type_txt   = $terms_type && !is_wp_error($terms_type) ? $terms_type[0]->name : '';
                  $city_txt   = $terms_city && !is_wp_error($terms_city) ? $terms_city[0]->name : '';
                  ?>
                  <div class="relative h-full w-full cardpropiedades" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                    <div class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                      <div class="swiper imagenCarousel relative ">
                        <div class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent"></div>

                        <div class="swiper-wrapper ">
                          <?php if (!empty($imgs)): foreach ($imgs as $img): ?>
                            <div class="swiper-slide">
                              <div class="h-[260px] ">
                                <img src="<?php echo esc_url($img); ?>" class="w-full h-full object-cover object-bottom" alt="<?php echo esc_attr(get_the_title()); ?>">
                              </div>
                            </div>
                          <?php endforeach; else: ?>
                            <div class="swiper-slide">
                              <div class="h-[260px] ">
                                <img src="<?php echo esc_url( get_template_directory_uri().'/img/home/photo-home-1.png' ); ?>" class="w-full h-full object-cover object-bottom" alt="Imagen">
                              </div>
                            </div>
                          <?php endif; ?>
                        </div>
                        <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
                      </div>

                      <a href="<?php the_permalink(); ?>" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                        <div class="flex items-center justify-between">
                          <h3 class="font-secundaria text-[16px] text-black font-semibold"><?php the_title(); ?></h3>

                          <div class="hidden md:flex items-center gap-4 font-secundaria ">
                            <?php if ($beds): ?>
                              <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-door-closed fill-color-principal" viewBox="0 0 16 16">
                                    <path d="M3 2a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v13h1.5a.5.5 0 0 1 0 1h-13a.5.5 0 0 1 0-1H3zm1 13h8V2H4z"></path>
                                    <path d="M9 9a1 1 0 1 0 2 0 1 1 0 0 0-2 0"></path>
                                </svg> 
                                <?php echo esc_html($beds); ?>
                              </span>
                            <?php endif; ?>
                            <?php if ($m2): ?>
                              <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrows-fullscreen fill-color-principal" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707m4.344 0a.5.5 0 0 1 .707 0l4.096 4.096V11.5a.5.5 0 1 1 1 0v3.975a.5.5 0 0 1-.5.5H11.5a.5.5 0 0 1 0-1h2.768l-4.096-4.096a.5.5 0 0 1 0-.707m0-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707m-4.344 0a.5.5 0 0 1-.707 0L1.025 1.732V4.5a.5.5 0 0 1-1 0V.525a.5.5 0 0 1 .5-.5H4.5a.5.5 0 0 1 0 1H1.732l4.096 4.096a.5.5 0 0 1 0 .707"></path>
                                </svg> 
                                <?php echo esc_html(number_format((float)$m2, 2)); ?>m2
                              </span>
                            <?php endif; ?>
                          </div>
                        </div>

                        <div class="mb-4">
                          <span class="font-secundaria text-[24px] font-semibold mb-1">
                            <?php echo esc_html($price_txt); ?>
                          </span>
                          <?php if ($address): ?><p class="font-secundaria text-[14px]"><?php echo esc_html($address); ?></p><?php endif; ?>
                          <?php if ($city_txt): ?><p class="text-[14px] font-normal font-secundaria mb-3"><?php echo esc_html($city_txt); ?></p><?php endif; ?>
                          <?php
                          // Texto breve: puedes usar extracto o algo fijo
                          ?>
                          <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">
                            <?php echo esc_html( wp_trim_words( strip_tags(get_the_content()), 20, '…' ) ); ?>
                          </p>
                        </div>

                        <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                          <?php if ($status_txt): ?><span class="flex items-center gap-1"><?php echo esc_html($status_txt); ?></span><?php endif; ?>
                          <?php if ($type_txt): ?>
                            <span class="flex items-center gap-1">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                              <?php echo esc_html($type_txt); ?>
                            </span>
                          <?php endif; ?>
                        </div>

                        <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                          <?php if ($beds): ?>
                            <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> <?php echo esc_html($beds); ?>
                            </span>
                          <?php endif; ?>
                          <?php if ($m2): ?>
                            <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> <?php echo esc_html(number_format((float)$m2, 2)); ?>m2
                            </span>
                          <?php endif; ?>
                        </div>
                      </a>
                    </div>

                    <a href="https://wa.me/529996417052?text=Hola%2C%20estoy%20interesado" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos
                      <img src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt="">
                    </a>
                  </div>
                <?php endwhile; wp_reset_postdata(); ?>
              <?php else: ?>
                <div class="bg-white rounded-[20px] p-6 text-center">No hay propiedades para los filtros seleccionados.</div>
              <?php endif; ?>
            </div>

            <!-- PAGINACIÓN -->
            <?php
            $paginate_links = paginate_links([
              'total'   => max(1, $query->max_num_pages),
              'current' => $paged,
              'base'    => capi_pagination_base(),
              'format'  => '', // ya incluimos paged en base
              'type'    => 'array',
              'end_size'=> 1,
              'mid_size'=> 1,
              'prev_next' => false,
            ]);
            if ($paginate_links && count($paginate_links) > 1):
              // Extraer números limpios (quitamos HTML por defecto)
              $pages = [];
              foreach ($paginate_links as $item) {
                if (preg_match('/>(\d+)</', $item, $m)) {
                  $num = (int)$m[1];
                  if (strpos($item, 'current') !== false) {
                    $pages[] = ['num'=>$num, 'url'=>'', 'current'=>true];
                  } elseif (preg_match('/href=["\']([^"\']+)["\']/', $item, $hm)) {
                    $pages[] = ['num'=>$num, 'url'=>$hm[1], 'current'=>false];
                  }
                }
              }
            ?>
            <div class="relative font-secundaria flex items-center justify-center mx-auto gap-1 " data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
              <div class="absolute bottom-0 w-full h-[2px] bg-[#C1C1C1]"></div>
              <?php foreach ($pages as $p): ?>
                <?php if ($p['current']): ?>
                  <span
                    class="relative w-6 text-center text-[#2AA1E3] font-semibold pb-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-[#2AA1E3] after:content-['']">
                    <?php echo esc_html($p['num']); ?>
                  </span>
                <?php else: ?>
                  <a href="<?php echo esc_url($p['url']); ?>"
                    class="relative w-6 text-center text-[#4A4A4A] hover:text-[#2AA1E3] pb-1 z-10">
                    <?php echo esc_html($p['num']); ?>
                  </a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<input type="hidden" id="slider-images-json" value='<?php echo esc_attr( wp_json_encode( !empty($images) ? array_values($images) : array_filter([$main_img]) ) ); ?>'>

<!-- Script mínimo para tabs -> setear ct_status (no cambia clases) y unique-select -->
<script>
  (function(){
    // Unique-select: escribe en el input hidden dentro del container
    document.querySelectorAll('.unique-select-container').forEach(container => {
      const trigger = container.querySelector('.unique-select-trigger');
      const options = container.querySelector('.unique-select-options');
      let hidden = container.querySelector('input[type="hidden"]');
      if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = container.getAttribute('data-name') || 'value';
        container.appendChild(hidden);
      }
      if (trigger && options) {
        trigger.addEventListener('click', () => {
          options.classList.toggle('hidden');
        });
        options.querySelectorAll('.unique-select-option').forEach(opt => {
          opt.addEventListener('click', () => {
            const val = opt.getAttribute('data-value');
            const display = container.querySelector('.unique-select-display');
            if (display) display.textContent = opt.textContent.trim();
            hidden.value = val;
            options.classList.add('hidden');

            // En "ordenar por", si está dentro de un <form>, envíalo automáticamente
            const form = container.closest('form');
            if (form && (hidden.name === 'sort')) {
              form.submit();
            }
          });
        });
      }
    });

    // Cerrar select al hacer click fuera
    document.addEventListener('click', (e) => {
      document.querySelectorAll('.unique-select-options').forEach(ops => {
        if (!ops.contains(e.target) && !ops.previousElementSibling?.contains?.(e.target)) {
          ops.classList.add('hidden');
        }
      });
    });
  })();
</script>


<?php get_footer(); ?>
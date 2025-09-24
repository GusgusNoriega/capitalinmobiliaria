<?php 
/* --------------------------------------------------------------------------
 * Template Name: template propiedades
 * Descripción  : Selecciona un CPT y muestra n posts con TODOS sus campos.
 * Autor        : Gustavo noriega
 * -------------------------------------------------------------------------- */
  
  /*
  ACF: Grupo 'Página: Propiedades (listado)'

  Encabezado:
  - encabezado_titulo (text)                 // Título grande del encabezado
  - encabezado_titulo_movil (text)           // Título alterno para móvil (opcional)
  - encabezado_color_fondo (color_picker)    // Color de fondo de la banda
  - encabezado_altura (number)               // Altura del header (px)
  - encabezado_mostrar_tabs (true_false)     // Mostrar/ocultar tabs "Comprar/Alquilar"

  Tabs (repeater) tabs_busqueda
  - tab_slug (text)                          // ID/slug (ej: home, pricing, about)
  - tab_titulo (text)                        // Texto del tab (ej: Comprar)
  - tab_estado_busqueda (select)             // Mapea a ct_status: venta, renta, vacio
  - tab_placeholder_busqueda (text)          // Placeholder del input de texto
  - tab_mostrar_dropdown_tipo (true_false)
  - tab_tipos (taxonomy property_type, multiple) // Opciones disponibles en el dropdown
  - tab_mostrar_dormitorios (true_false)
  - tab_dorm_min (number)
  - tab_dorm_max (number)
  - tab_mostrar_precio (true_false)
  - tab_moneda (select: MXN, USD)
  - tab_precio_min (number)
  - tab_precio_max (number)
  - tab_boton_filtros_texto (text)           // Texto botón "Más filtros"
  - tab_boton_ver_resultados_texto (text)    // Texto del CTA interno
  - tab_boton_limpiar_texto (text)           // Texto de "Limpiar"

  Filtro modal (grupo) filtro_modal
  - modal_titulo (text)                      // "Filtro"
  - modal_secciones (repeater)
    - sec_titulo (text)                      // "Estado", "Superficie", etc.
    - sec_tipo (select: checkboxes, radios, rango_num, select, texto)
    - sec_taxonomia (text)                   // Para taxonomías (ej: ct_status)
    - sec_opciones (repeater)                // Si no es taxonomía, define opciones
      - opt_label (text)
      - opt_value (text)
    - sec_rango_min (number)                 // Para rango_num
    - sec_rango_max (number)
    - sec_unidad (text)                      // Ej: m2
  - modal_btn_limpiar (text)
  - modal_btn_ver (text)

  Ordenar por (grupo)
  - ordenar_label (text)                     // "Ordenar por"
  - ordenar_opciones (repeater)
    - ord_label (text)                       // "Menor Precio", "Mayor Precio", "Recientes"
    - ord_value (text)                       // price_asc, price_desc, date_desc
  - ordenar_default (text)                   // valor por defecto

  Listado (grupo)
  - listado_mostrar_conteo (true_false)      // Mostrar "Mostrando N propiedades"
  - listado_conteo_texto (text)              // Plantilla: "Mostrando %d propiedades"
  - listado_items_por_pagina (number)
  - listado_activar_paginacion (true_false)
  - listado_boton_contacto_texto (text)      // Texto de botón "Contáctanos"
  - listado_boton_contacto_url (url)         // Enlace (WhatsApp o página)

  Tarjeta de propiedad (grupo)
  - card_mostrar_badge (true_false)
  - card_mostrar_ciudad (true_false)
  - card_mostrar_tipo (true_false)
  - card_mostrar_banos (true_false)
  - card_mostrar_dormitorios (true_false)
  - card_mostrar_area (true_false)
  - card_txt_moneda (text)                   // Símbolo/abreviatura moneda
  - card_formato_precio (text)               // Formato, ej: "$%s"
  - card_label_recientes (text)              // Etiqueta por fecha
  - card_fecha_formato (text)                // j M., d/m/Y, etc.
  - card_btn_contacto_texto (text)
  - card_btn_contacto_url (url)

  CTA inferior:
  - cta_inferior_mostrar (true_false)
  - cta_inferior_texto (text)
  - cta_inferior_btn_texto (text)
  - cta_inferior_btn_url (url)

  Notas:
  - Las búsquedas deben mapear a querystring: ct_status, property_type, q (texto/ciudad), precio_min, precio_max, dorm_min, dorm_max, order.
  - Si prefieres un shortcode de buscador, agrega:
    - buscador_shortcode (text) para reemplazar el bloque superior.
  */
  get_header();?>
  <main>
    <!-- encabezado -->
    <div class="bg-[#09A8DD] mt-[94px]">
      <div class="container max-w-[1600px] relative lg:h-[200px]">
        <h1
          class="font-principal text-[30px] max-lg:hidden absolute bottom-[40%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[946px] text-start text-white">
          Lorem ipsum dolor sit amet consectetur. Nisl.</h1>
          <h1
          class="font-principal text-[30px] py-10 lg:hidden text-start text-white">
          Lorem ipsum dolor sit amet consectetur. Nisl.</h1>
        <div class="max-lg:hidden absolute -bottom-[80%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-40">
          <div class="bg-white px-4 py-4 rounded-[20px] w-full lg:w-[946px] shadow-xl" data-aos="fade-up" data-aos-duration="1000"
            data-aos-once="true">
            <ul class="tabs font-principal text-[#8D8D8D] max-w-[311px] mb-6">
              <li data-tab-target="#home" class="active tab text-[20px] flex-1 text-center">
                Comprar
              </li>
            </ul>

            <div class="w-full">
              <div id="home" data-tab-content class="active tab-content">
                <div class="flex items-center justify-between h-fit w-full gap-2 ">
                  <!-- Dropdown: Tipo de propiedad -->
                  <div class="custom-select max-lg:hidden">
                    <!-- Título -->
                    <div class="select-title">
                      Inmueble
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options hidden ">
                      <p class="font-secundaria text-[14px] px-3 py-2 font-medium"> Tipo de inmueble</p>

                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-11" class="inp-cbx" />
                          <label for="cbx-11" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Departamento</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-12" class="inp-cbx" />
                          <label for="cbx-12" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Casa</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-13" class="inp-cbx" />
                          <label for="cbx-13" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-14" class="inp-cbx" />
                          <label for="cbx-14" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Oficina</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>







                  <!-- Input: Buscar por distrito -->
                  <input type="text"
                    class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
                    placeholder="Buscar por distrito" />



                  <!-- Botón de búsqueda -->
                  <button
                    class="w-[125px] h-[52px] px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-modal" data-modal="modalFiltro">
                    Más filtros <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14"
                      fill="none">
                      <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
                      <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
                      <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
                      <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
                    </svg>
                  </button>
                  
                 
                  
                </div>
              </div>
              <div id="pricing" data-tab-content class="tab-content">
                <div class="flex items-center justify-between h-fit w-full gap-2 ">
                  <!-- Dropdown: Tipo de propiedad -->
                  <div class="custom-select max-lg:hidden">
                    <!-- Título -->
                    <div class="select-title">
                      Inmueble
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options hidden ">
                      <p class="font-secundaria text-[14px] px-3 py-2 font-medium"> Tipo de inmueble</p>

                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-11" class="inp-cbx" />
                          <label for="cbx-11" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Departamento</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-12" class="inp-cbx" />
                          <label for="cbx-12" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Casa</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-13" class="inp-cbx" />
                          <label for="cbx-13" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-14" class="inp-cbx" />
                          <label for="cbx-14" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Oficina</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>







                  <!-- Input: Buscar por distrito -->
                  <input type="text"
                    class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
                    placeholder="Buscar por distrito" />


                  <div class="custom-select2  max-lg:hidden">
                    <!-- Título -->
                    <div class="select-title2">
                      Dormitorios
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options2 hidden ">
                      <p class="font-secundaria text-[14px] px-6 pb-4 pt-4 font-medium">Dormitorios</p>

                      <div class="flex gap-2 px-6 pb-8">
                        <div class="unique-select-container relative" data-name="DormitorioMinimo">
                          <button
                            class="unique-select-trigger font-secundaria text-[14px] relative rounded-[8px] w-full h-[45px] min-w-[130px] max-w-[130px] flex items-center gap-2 bg-white border border-gray-400  px-2 py-1 text-left focus:outline-none  "
                            aria-haspopup="listbox"
                            aria-expanded="false"
                          >
                            <span class="unique-select-display w-full">Mínimo</span>
                            <span class="flex items-center  pointer-events-none w-fit">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max rotate-90 h-full object-cover" alt="">
                            </span>
                          </button>
                          <ul
                            class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                            role="listbox"
                          >
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">1</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">2</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">3</li>
                          </ul>
                          <input type="hidden" name="DormitorioMinimo" value="">
                        </div>
                        <div class="unique-select-container relative" data-name="DormitorioMaximo">
                          <button
                            class="unique-select-trigger font-secundaria text-[14px] relative rounded-[8px] w-full h-[45px] min-w-[130px] max-w-[130px] flex items-center gap-2 bg-white border border-gray-400  px-2 py-1 text-left focus:outline-none  "
                            aria-haspopup="listbox"
                            aria-expanded="false"
                          >
                            <span class="unique-select-display w-full">Máximo</span>
                            <span class="flex items-center  pointer-events-none w-fit">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max rotate-90 h-full object-cover" alt="">
                            </span>
                          </button>
                          <ul
                            class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                            role="listbox"
                          >
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">1</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">2</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">3</li>
                          </ul>
                          <input type="hidden" name="DormitorioMaximo" value="">
                        </div>
                      </div>

                      <!-- Botones -->
                      <div class="sticky bottom-0 flex shadow-top-filtro items-center gap-4 justify-end px-3 py-3">
                        <button class="text-[14px] text-gray-600 hover:underline">Limpiar</button>
                        <button class="bg-[#6b859e] text-white px-4 py-4 leading-none rounded-full text-[14px] hover:bg-[#5a748b]">
                          Ver resultados
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="custom-select3 max-lg:hidden relative !px-0">
                    <!-- Título -->
                    <div class="select-title3 ">
                      Precio
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options3 hidden ">
                      <p class="font-secundaria text-[14px] px-6 pb-2 pt-4 font-medium">Precio</p>
                          <!-- Moneda -->
                      <div class="flex items-center px-6 gap-4">
                        <div>
                          <label class="radio-button">
                            <input id="option1" name="radio-group" type="radio">
                            <span class="radio-checkmark"></span>
                            <span class="radio-label !font-secundaria !text-[16px]">Soles</span>
                          </label>
                        </div>
            
                        <div>
                          <label class="radio-button">
                            <input id="option2" name="radio-group" type="radio">
                            <span class="radio-checkmark"></span>
                            <span class="radio-label !font-secundaria !text-[16px]">USD</span>
                          </label>
                        </div>
            
            
                      </div>
                  
                      

                      <!-- Inputs de rango de precios -->
                      <div class="flex gap-2 px-6 pt-4 pb-10">
                        <input type="number"   min="0" placeholder="Desde"
                          class="price-input  border border-[#959595] rounded-[8px] px-3 py-3 w-full text-[14px] focus:border-[#6b859e] outline-none" />
                        <input type="number" min="0" placeholder="Hasta"
                          class="price-input border border-[#959595] rounded-[8px] px-3 py-3 w-full text-[14px] focus:border-[#6b859e] outline-none" />
                      </div>
                      <!-- Botones -->
                      <div class="sticky bottom-0 flex shadow-top-filtro items-center gap-4 justify-end px-3 py-3">
                        <button class="text-[14px] text-gray-600 hover:underline">Limpiar</button>
                        <button class="bg-[#6b859e] text-white px-4 py-4 leading-none rounded-full text-[14px] hover:bg-[#5a748b]">
                          Ver resultados
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Botón de búsqueda -->
                  <button
                    class="w-[125px] h-[52px] px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-modal" data-modal="modalFiltro">
                    Más filtros <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14"
                      fill="none">
                      <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
                      <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
                      <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
                      <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
                    </svg>
                  </button>
                  
                 
                  
                </div>
              </div>
              <div id="about" data-tab-content class="tab-content">
                <div class="flex items-center justify-between h-fit w-full gap-2 ">
                  <!-- Dropdown: Tipo de propiedad -->
                  <div class="custom-select max-lg:hidden">
                    <!-- Título -->
                    <div class="select-title">
                      Inmueble
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options hidden ">
                      <p class="font-secundaria text-[14px] px-3 py-2 font-medium"> Tipo de inmueble</p>

                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-11" class="inp-cbx" />
                          <label for="cbx-11" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Departamento</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-12" class="inp-cbx" />
                          <label for="cbx-12" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]"> Casa</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-13" class="inp-cbx" />
                          <label for="cbx-13" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                          </label>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 w-full">
                        <div class="checkbox-wrapper-50">
                          <input type="checkbox" value="opcion1" id="cbx-14" class="inp-cbx" />
                          <label for="cbx-14" class="cbx"><span>
                              <svg viewBox="0 0 12 10" height="10px" width="12px">
                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                              </svg></span><span class="font-secundaria text-black  text-[14px]">Oficina</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>







                  <!-- Input: Buscar por distrito -->
                  <input type="text"
                    class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
                    placeholder="Buscar por distrito" />


                  <div class="custom-select2  max-lg:hidden">
                    <!-- Título -->
                    <div class="select-title2">
                      Dormitorios
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options2 hidden ">
                      <p class="font-secundaria text-[14px] px-6 pb-4 pt-4 font-medium">Dormitorios</p>

                      <div class="flex gap-2 px-6 pb-8">
                        <div class="unique-select-container relative" data-name="DormitorioMinimo">
                          <button
                            class="unique-select-trigger font-secundaria text-[14px] relative rounded-[8px] w-full h-[45px] min-w-[130px] max-w-[130px] flex items-center gap-2 bg-white border border-gray-400  px-2 py-1 text-left focus:outline-none  "
                            aria-haspopup="listbox"
                            aria-expanded="false"
                          >
                            <span class="unique-select-display w-full">Mínimo</span>
                            <span class="flex items-center  pointer-events-none w-fit">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max rotate-90 h-full object-cover" alt="">
                            </span>
                          </button>
                          <ul
                            class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                            role="listbox"
                          >
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">1</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">2</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">3</li>
                          </ul>
                          <input type="hidden" name="DormitorioMinimo" value="">
                        </div>
                        <div class="unique-select-container relative" data-name="DormitorioMaximo">
                          <button
                            class="unique-select-trigger font-secundaria text-[14px] relative rounded-[8px] w-full h-[45px] min-w-[130px] max-w-[130px] flex items-center gap-2 bg-white border border-gray-400  px-2 py-1 text-left focus:outline-none  "
                            aria-haspopup="listbox"
                            aria-expanded="false"
                          >
                            <span class="unique-select-display w-full">Máximo</span>
                            <span class="flex items-center  pointer-events-none w-fit">
                              <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max rotate-90 h-full object-cover" alt="">
                            </span>
                          </button>
                          <ul
                            class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                            role="listbox"
                          >
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">1</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">2</li>
                            <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">3</li>
                          </ul>
                          <input type="hidden" name="DormitorioMaximo" value="">
                        </div>
                      </div>

                      <!-- Botones -->
                      <div class="sticky bottom-0 flex shadow-top-filtro items-center gap-4 justify-end px-3 py-3">
                        <button class="text-[14px] text-gray-600 hover:underline">Limpiar</button>
                        <button class="bg-[#6b859e] text-white px-4 py-4 leading-none rounded-full text-[14px] hover:bg-[#5a748b]">
                          Ver resultados
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="custom-select3 max-lg:hidden relative !px-0">
                    <!-- Título -->
                    <div class="select-title3 ">
                      Precio
                      <svg class="arrow-icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7L9 10L12 7" stroke="#333" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>

                    <!-- Opciones de checkbox -->
                    <div class="select-options3 hidden ">
                      <p class="font-secundaria text-[14px] px-6 pb-2 pt-4 font-medium">Precio</p>
                          <!-- Moneda -->
                      <div class="flex items-center px-6 gap-4">
                        <div>
                          <label class="radio-button">
                            <input id="option1" name="radio-group" type="radio">
                            <span class="radio-checkmark"></span>
                            <span class="radio-label !font-secundaria !text-[16px]">Soles</span>
                          </label>
                        </div>
            
                        <div>
                          <label class="radio-button">
                            <input id="option2" name="radio-group" type="radio">
                            <span class="radio-checkmark"></span>
                            <span class="radio-label !font-secundaria !text-[16px]">USD</span>
                          </label>
                        </div>
            
            
                      </div>
                  
                      

                      <!-- Inputs de rango de precios -->
                      <div class="flex gap-2 px-6 pt-4 pb-10">
                        <input type="number"   min="0" placeholder="Desde"
                          class="price-input  border border-[#959595] rounded-[8px] px-3 py-3 w-full text-[14px] focus:border-[#6b859e] outline-none" />
                        <input type="number" min="0" placeholder="Hasta"
                          class="price-input border border-[#959595] rounded-[8px] px-3 py-3 w-full text-[14px] focus:border-[#6b859e] outline-none" />
                      </div>
                      <!-- Botones -->
                      <div class="sticky bottom-0 flex shadow-top-filtro items-center gap-4 justify-end px-3 py-3">
                        <button class="text-[14px] text-gray-600 hover:underline">Limpiar</button>
                        <button class="bg-[#6b859e] text-white px-4 py-4 leading-none rounded-full text-[14px] hover:bg-[#5a748b]">
                          Ver resultados
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Botón de búsqueda -->
                  <button
                    class="w-[125px] h-[52px] px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-modal" data-modal="modalFiltro">
                    Más filtros <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14"
                      fill="none">
                      <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
                      <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
                      <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
                      <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
                    </svg>
                  </button>
                  
                 
                  
                </div>
              </div>
            </div>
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
    
          <div class="overflow-y-scroll h-[500px] px-8 py-6 ">
            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Estado</h2>
              <div class="grid grid-cols-2 items-start">
                <div>
                  <div class="flex items-center gap-2 w-full ">
                    <div class="checkbox-wrapper-50 ">
                      <input type="checkbox" value="opcion1" id="cbx-011" class="inp-cbx" />
                      <label for="cbx-011" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> En construcción</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-012" class="inp-cbx" />
                      <label for="cbx-012" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> A estrenar</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-013" class="inp-cbx" />
                      <label for="cbx-013" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2 w-full">
                  <div class="checkbox-wrapper-50">
                    <input type="checkbox" value="opcion1" id="cbx-014" class="inp-cbx" />
                    <label for="cbx-014" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px">
                          <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                        </svg></span><span class="font-secundaria text-black  text-[14px]">En planos</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Superficie m<sup>2 </h3>
              <div class="flex items-center gap-4">
                <div>
                  <label class="radio-button">
                    <input id="option1" name="radio-group" type="radio">
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Techada</span>
                  </label>
                </div>
    
                <div>
                  <label class="radio-button">
                    <input id="option2" name="radio-group" type="radio">
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Total</span>
                  </label>
                </div>
    
    
              </div>
            </div>
    
            <div class="font-secundaria flex items-center gap-2 max-w-[200px] mb-4">
              <input type="number"
                class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Desde" name="" id="">
              <input type="number"
                class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Hasta" name="" id="">
            </div>
    
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Baños</h3>
              <fieldset class="space-x-2 font-secundaria flex  items-start justify-start">
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion1" class="radio-boxes__input" checked>
                  <span class="radio-boxes__label">1</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">2</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">3</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">+4</span>
                </label>
    
    
              </fieldset>
            </div>
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Estacionamientos</h3>
              <fieldset class="space-x-2 font-secundaria  flex  items-start justify-start">
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion1" class="radio-boxes__input" checked>
                  <span class="radio-boxes__label">1</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">2</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">3</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">+4</span>
                </label>
    
    
              </fieldset>
            </div>
    
            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Características</h2>
              <div class="grid grid-cols-2 items-start justify-start">
                <div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-121" class="inp-cbx" />
                      <label for="cbx-121" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> En construcción</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-122" class="inp-cbx" />
                      <label for="cbx-122" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> A estrenar</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-123" class="inp-cbx" />
                      <label for="cbx-123" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2 w-full">
                  <div class="checkbox-wrapper-50">
                    <input type="checkbox" value="opcion1" id="cbx-124" class="inp-cbx" />
                    <label for="cbx-124" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px">
                          <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                        </svg></span><span class="font-secundaria text-black  text-[14px]">En planos</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
    
          </div>
    
          <div class="sticky bottom-0 flex items-center justify-between shadow-top-filtro px-8 py-3">
            <button class="font-secundaria text-[16px] font-medium pl-4">Limpiar</button>
            <button class="btn-bluehouse">Mostrar Resultados</button>
          </div>
    
    
        </div>
      </div>
    </div>
    
    <!-- modal responsive -->

    <div id="modalFiltroResponsive" class="modal hidden" >
      <div class=" w-full h-screen  relative">
        <span class="close-secondary-modal absolute right-4 top-0 z-20 cursor-pointer text-[30px]" data-modal="modalFiltroResponsive">&times;</span>
        <div class="  bg-white h-full mx-auto  border border-gray-200   relative overflow-hidden">
          <h2 class="text-[20px] font-secundaria font-medium text-start mt-3 px-8">Filtro </h2>
          <hr class="border-none h-[1px] bg-[#8D8D8D] mt-2 mb-4 ">
    
          <div class="overflow-y-scroll min-h-screen px-8 py-6 ">
            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Estado</h2>
              <div class="grid grid-cols-2 items-start">
                <div>
                  <div class="flex items-center gap-2 w-full ">
                    <div class="checkbox-wrapper-50 ">
                      <input type="checkbox" value="opcion1" id="cbx-011" class="inp-cbx" />
                      <label for="cbx-011" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> En construcción</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-012" class="inp-cbx" />
                      <label for="cbx-012" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> A estrenar</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-013" class="inp-cbx" />
                      <label for="cbx-013" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2 w-full">
                  <div class="checkbox-wrapper-50">
                    <input type="checkbox" value="opcion1" id="cbx-014" class="inp-cbx" />
                    <label for="cbx-014" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px">
                          <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                        </svg></span><span class="font-secundaria text-black  text-[14px]">En planos</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Superficie m<sup>2 </h3>
              <div class="flex items-center gap-4">
                <div>
                  <label class="radio-button">
                    <input id="option1" name="radio-group" type="radio">
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Techada</span>
                  </label>
                </div>
    
                <div>
                  <label class="radio-button">
                    <input id="option2" name="radio-group" type="radio">
                    <span class="radio-checkmark"></span>
                    <span class="radio-label !font-secundaria !text-[14px]">Total</span>
                  </label>
                </div>
    
    
              </div>
            </div>
    
            <div class="font-secundaria flex items-center gap-2 max-w-[200px] mb-4">
              <input type="number"
                class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Desde" name="" id="">
              <input type="number"
                class="border border-[#8D8D8D] w-full rounded-[6px] px-2 py-3 placeholder:text-[#8D8D8D] placeholder:font-normal placeholder:text-[14px]"
                min="0" placeholder="Hasta" name="" id="">
            </div>
    
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Baños</h3>
              <fieldset class="space-x-2 font-secundaria flex  items-start justify-start">
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion1" class="radio-boxes__input" checked>
                  <span class="radio-boxes__label">1</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">2</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">3</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionBaño1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">+4</span>
                </label>
    
    
              </fieldset>
            </div>
            <div class="mb-4">
              <h3 class="font-secundaria text-[16px] font-semibold mb-4 text-start">Estacionamientos</h3>
              <fieldset class="space-x-2 font-secundaria  flex  items-start justify-start">
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion1" class="radio-boxes__input" checked>
                  <span class="radio-boxes__label">1</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">2</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">3</span>
                </label>
                <label class="radio-boxes__boxFiltro">
                  <input type="radio" name="opcionEstacionamiento1" value="opcion2" class="radio-boxes__input">
                  <span class="radio-boxes__label">+4</span>
                </label>
    
    
              </fieldset>
            </div>
    
            <div class="mb-6">
              <h2 class="font-secundaria text-[16px] font-semibold mb-3 text-start">Características</h2>
              <div class="grid grid-cols-2 items-start justify-start">
                <div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-121" class="inp-cbx" />
                      <label for="cbx-121" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> En construcción</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-122" class="inp-cbx" />
                      <label for="cbx-122" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]"> A estrenar</span>
                      </label>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 w-full">
                    <div class="checkbox-wrapper-50">
                      <input type="checkbox" value="opcion1" id="cbx-123" class="inp-cbx" />
                      <label for="cbx-123" class="cbx"><span>
                          <svg viewBox="0 0 12 10" height="10px" width="12px">
                            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                          </svg></span><span class="font-secundaria text-black  text-[14px]">Terreno</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2 w-full">
                  <div class="checkbox-wrapper-50">
                    <input type="checkbox" value="opcion1" id="cbx-124" class="inp-cbx" />
                    <label for="cbx-124" class="cbx"><span>
                        <svg viewBox="0 0 12 10" height="10px" width="12px">
                          <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                        </svg></span><span class="font-secundaria text-black  text-[14px]">En planos</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
    
          </div>
    
          <div class="sticky bottom-0 flex items-center justify-between shadow-top-filtro px-8 py-3">
            <button class="font-secundaria text-[16px] font-medium pl-4">Limpiar</button>
            <button class="btn-bluehouse">Mostrar Resultados</button>
          </div>
    
    
        </div>
      </div>
    </div>

    <section class="pb-20 pt-16 lg:pt-40 bg-[#EEE]">
      <div class="container max-md:px-[10px] max-w-[1600px]">
        <div class="flex flex-col gap-10">
          <div class="flex
          md:flex-row flex-col items-start md:items-center gap-2 lg:hidden">
            <input type="text"
            class="border  font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full placeholder:text-[14px]"
            placeholder="Buscar por distrito" />
           <div class="flex items-center gap-2">
            <button
            class="w-[125px] h-[52px] bg-white px-4 flex items-center whitespace-nowrap gap-2 font-secundaria text-[14px] rounded-full border border-[#959595] open-secondary-modal" data-modal="modalFiltroResponsive">
            Más filtros <svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14"
              fill="none">
              <line x1="0.5" y1="3.4212" x2="17.5" y2="3.4212" stroke="black" stroke-linecap="round" />
              <line x1="0.5" y1="11.4212" x2="17.5" y2="11.4212" stroke="black" stroke-linecap="round" />
              <circle cx="5.5" cy="3.4212" r="2" fill="white" stroke="black" />
              <circle cx="12.5" cy="11.4212" r="2" fill="white" stroke="black" />
            </svg>
          </button>
          <div class="unique-select-container relative" data-name="tipoPropiedad">
            <button
              class="unique-select-trigger font-secundaria text-[14px] relative rounded-full w-full h-[52px] min-w-[150px] max-w-[150px] flex items-center gap-2 bg-white border border-gray-400  px-4 py-2 text-left focus:outline-none  "
              aria-haspopup="listbox"
              aria-expanded="false"
            >
              <span class="unique-select-display w-full">Ordenar por</span>
              <span class="flex items-center  pointer-events-none w-fit">
                <img src="<?php echo get_template_directory_uri(); ?>/img/arrowFilter.svg" class="w-max h-full object-cover" alt="">
              </span>
            </button>
            <ul
              class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
              role="listbox"
            >
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">Menor Precio</li>
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">Mayor Precio</li>
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">Recientes</li>
            </ul>
            <input type="hidden" name="tipoPropiedad" value="">
          </div>
           </div>

          </div>
          <div class="flex flex-col items-start justify-center max-w-[1000px] w-full  mx-auto gap-8">
            <div class="flex items-center justify-between w-full">
              <p class="font-secundaria text-[16px]" data-aos="fade-up"
            data-aos-duration="1000" data-aos-once="true">Mostrando 100 propiedades</p>
           
        
          <div class="unique-select-container relative hidden lg:block" data-name="tipoPropiedad" >
            <button
              class="unique-select-trigger font-secundaria text-[14px] relative  w-full  min-w-[150px] max-w-[150px] flex items-center gap-2  border-b border-gray-400   py-1 text-left focus:outline-none  "
              aria-haspopup="listbox"
              aria-expanded="false"
              data-aos="fade-up"
            data-aos-duration="1000" data-aos-once="true"
            >
              <span class="unique-select-display w-full">Ordenar por</span>
              <span class="flex items-center  pointer-events-none w-fit">
                <img src="<?php echo get_template_directory_uri(); ?>/img/arrowFilter.svg" class="w-max h-full object-cover" alt="">
              </span>
            </button>
            <ul
              class="unique-select-options absolute z-20 font-secundaria text-[14px] mt-2 w-full bg-white border border-[#DFDFDF] rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
              role="listbox"
            >
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion1">Menor Precio</li>
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion2">Mayor Precio</li>
              <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="opcion3">Recientes</li>
            </ul>
            <input type="hidden" name="tipoPropiedad" value="">
          </div>
          
        
          
        </div>
            <div class="flex-col flex gap-6 mb-4 w-full h-full relative !z-0">
              <div class="relative h-full w-full cardpropiedades"  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div
                  class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                  <div class="swiper imagenCarousel relative ">
                    <div
                      class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent">
                    </div>

                    
                    <div class="swiper-wrapper ">

                      <div class="swiper-slide ">

                        <div class="h-[260px] ">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-1.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 1">
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 2">
                        </div>

                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-3.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 3">
                        </div>

                      </div>
                    </div>
                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000"
                      data-aos-once="true"></div>

                  </div>

                  <a href="/propiedadesInterna.html" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                    <div class="flex items-center justify-between">
                      <h3 class="font-secundaria text-[16px] text-black font-semibold">Nombre de proyecto</h3>

                      <div class="hidden md:flex items-center gap-4 font-secundaria ">
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                      </div>
                    </div>
                    <div class="mb-4">
                      <span class="font-secundaria text-[24px] font-semibold mb-1">$152,000</span>
                      <p class="font-secundaria text-[14px]  "> Calle Las Lilas 1520</p>
                      <p class="text-[14px] font-normal font-secundaria mb-3">Santiago de Surco, Lima</p>
                      <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">Lorem ipsum dolor sit amet consectetur. Fermentum
                        morbi arcu facilisis id fusce leo</p>
                    </div>
                    <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                      <span class="flex items-center gap-1"> Alquiler</span>
                      <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                        Departamento</span>
                    </div>
                    <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                    </div>

                  </a>


                </div>
                <a href="/" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos <img
                    src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt=""></a>
              </div>
              <div class="relative h-full w-full cardpropiedades"  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div
                  class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                  <div class="swiper imagenCarousel relative ">
                    <div
                      class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent">
                    </div>

                   
                    <div class="swiper-wrapper ">

                      <div class="swiper-slide ">

                        <div class="h-[260px] ">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-1.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 1">
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 2">
                        </div>

                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-3.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 3">
                        </div>

                      </div>
                    </div>
                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000"
                      data-aos-once="true"></div>

                  </div>

                  <a href="/propiedadesInterna.html" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                    <div class="flex items-center justify-between">
                      <h3 class="font-secundaria text-[16px] text-black font-semibold">Nombre de proyecto</h3>

                      <div class="hidden md:flex items-center gap-4 font-secundaria ">
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                      </div>
                    </div>
                    <div class="mb-4">
                      <span class="font-secundaria text-[24px] font-semibold mb-1">$152,000</span>
                      <p class="font-secundaria text-[14px]  "> Calle Las Lilas 1520</p>
                      <p class="text-[14px] font-normal font-secundaria mb-3">Santiago de Surco, Lima</p>
                      <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">Lorem ipsum dolor sit amet consectetur. Fermentum
                        morbi arcu facilisis id fusce leo</p>
                    </div>
                    <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                      <span class="flex items-center gap-1"> Alquiler</span>
                      <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                        Departamento</span>
                    </div>
                    <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                    </div>

                  </a>


                </div>
                <a href="/" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos <img
                    src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt=""></a>
              </div>
              <div class="relative h-full w-full cardpropiedades"  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div
                  class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                  <div class="swiper imagenCarousel relative ">
                    <div
                      class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent">
                    </div>

                   
                    <div class="swiper-wrapper ">

                      <div class="swiper-slide ">

                        <div class="h-[260px] ">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-1.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 1">
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 2">
                        </div>

                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-3.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 3">
                        </div>

                      </div>
                    </div>
                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000"
                      data-aos-once="true"></div>

                  </div>

                  <a href="/propiedadesInterna.html" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                    <div class="flex items-center justify-between">
                      <h3 class="font-secundaria text-[16px] text-black font-semibold">Nombre de proyecto</h3>

                      <div class="hidden md:flex items-center gap-4 font-secundaria ">
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                      </div>
                    </div>
                    <div class="mb-4">
                      <span class="font-secundaria text-[24px] font-semibold mb-1">$152,000</span>
                      <p class="font-secundaria text-[14px]  "> Calle Las Lilas 1520</p>
                      <p class="text-[14px] font-normal font-secundaria mb-3">Santiago de Surco, Lima</p>
                      <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">Lorem ipsum dolor sit amet consectetur. Fermentum
                        morbi arcu facilisis id fusce leo</p>
                    </div>
                    <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                      <span class="flex items-center gap-1"> Alquiler</span>
                      <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                        Departamento</span>
                    </div>
                    <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                    </div>

                  </a>


                </div>
                <a href="/" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos <img
                    src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt=""></a>
              </div>
              <div class="relative h-full w-full cardpropiedades"  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div
                  class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                  <div class="swiper imagenCarousel relative ">
                    <div
                      class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent">
                    </div>

                   
                    <div class="swiper-wrapper ">

                      <div class="swiper-slide ">

                        <div class="h-[260px] ">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-1.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 1">
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 2">
                        </div>

                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-3.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 3">
                        </div>

                      </div>
                    </div>
                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000"
                      data-aos-once="true"></div>

                  </div>

                  <a href="/propiedadesInterna.html" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                    <div class="flex items-center justify-between">
                      <h3 class="font-secundaria text-[16px] text-black font-semibold">Nombre de proyecto</h3>

                      <div class="hidden md:flex items-center gap-4 font-secundaria ">
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                      </div>
                    </div>
                    <div class="mb-4">
                      <span class="font-secundaria text-[24px] font-semibold mb-1">$152,000</span>
                      <p class="font-secundaria text-[14px]  "> Calle Las Lilas 1520</p>
                      <p class="text-[14px] font-normal font-secundaria mb-3">Santiago de Surco, Lima</p>
                      <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">Lorem ipsum dolor sit amet consectetur. Fermentum
                        morbi arcu facilisis id fusce leo</p>
                    </div>
                    <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                      <span class="flex items-center gap-1"> Alquiler</span>
                      <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                        Departamento</span>
                    </div>
                    <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                    </div>

                  </a>


                </div>
                <a href="/" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos <img
                    src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt=""></a>
              </div>
              <div class="relative h-full w-full cardpropiedades"  data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div
                  class="grid grid-cols-1 md:grid-cols-[0.55fr_1fr]  bg-white overflow-hidden rounded-[20px] relative">
                  <div class="swiper imagenCarousel relative ">
                    <div
                      class="absolute inset-x-0 bottom-0 h-[100px] z-10 pointer-events-none bg-gradient-to-t from-black/30 to-transparent">
                    </div>

                    <div class="swiper-wrapper ">

                      <div class="swiper-slide ">

                        <div class="h-[260px] ">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-1.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 1">
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 2">
                        </div>

                      </div>
                      <div class="swiper-slide">
                        <div class="h-[260px]">
                          <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-3.png" class="w-full h-full object-cover object-bottom"
                            alt="Imagen 3">
                        </div>

                      </div>
                    </div>
                    <div class="swiper-pagination !bottom-2" data-aos="fade-up" data-aos-duration="1000"
                      data-aos-once="true"></div>

                  </div>

                  <a href="/propiedadesInterna.html" class="px-4 pt-5 pb-[26px] md:pb-5 a-card-propiedades">
                    <div class="flex items-center justify-between">
                      <h3 class="font-secundaria text-[16px] text-black font-semibold">Nombre de proyecto</h3>

                      <div class="hidden md:flex items-center gap-4 font-secundaria ">
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                        <span class="flex items-center gap-2 text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                      </div>
                    </div>
                    <div class="mb-4">
                      <span class="font-secundaria text-[24px] font-semibold mb-1">$152,000</span>
                      <p class="font-secundaria text-[14px]  "> Calle Las Lilas 1520</p>
                      <p class="text-[14px] font-normal font-secundaria mb-3">Santiago de Surco, Lima</p>
                      <p class="text-[14px] md:text-[16px] font-secundaria max-w-[440px] truncate">Lorem ipsum dolor sit amet consectetur. Fermentum
                        morbi arcu facilisis id fusce leo</p>
                    </div>
                    <div class="flex items-center gap-2 leading-snug font-secundaria text-[14px]">
                      <span class="flex items-center gap-1"> Alquiler</span>
                      <span class="flex items-center gap-1"><img src="<?php echo get_template_directory_uri(); ?>/img/home/point_ico.svg" alt="">
                        Departamento</span>
                    </div>
                    <div class="flex md:hidden mt-6 items-center gap-2 lg:gap-4 font-secundaria ">
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/bed_ico.svg" alt=""> 3</span>
                      <span class="flex items-center gap-2 text-[14px] sm:text-[16px] bg-[#EAF4FF] rounded-[4px] px-2 py-1"><img
                          src="<?php echo get_template_directory_uri(); ?>/img/home/distance_ico.svg" alt=""> 182.00m2</span>
                    </div>

                  </a>


                </div>
                <a href="/" class="btn-bluehouse gap-2 !absolute !right-2 md:!right-4 !bottom-4">Contáctanos <img
                    src="<?php echo get_template_directory_uri(); ?>/img/wsp-boton_ico.svg" alt=""></a>
              </div>
            </div>

            <div class="relative font-secundaria flex items-center justify-center mx-auto gap-1 " data-aos="fade-up"
            data-aos-duration="1000" data-aos-once="true">
              <!-- Border gris continuo -->
              <div class="absolute bottom-0 w-full h-[2px] bg-[#C1C1C1]"></div>

              <!-- Números de página -->
              <button
                class="relative w-6 text-center text-[#2AA1E3] font-semibold pb-1 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-[#2AA1E3] after:content-['']">1</button>
              <button class="relative w-6 text-center text-[#4A4A4A] hover:text-[#2AA1E3] pb-1 z-10">2</button>
              <button class="relative w-6 text-center text-[#4A4A4A] hover:text-[#2AA1E3] pb-1 z-10">3</button>
            </div>



          </div>

        </div>
      </div>

    </section>
</main>
<?php get_footer();?>
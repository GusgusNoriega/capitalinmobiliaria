<?php
/*
ACF: Grupo 'Página: Inicio'

Banner principal (repeater): home_banners
- banner_imagen (image)
- banner_titulo (text)
- banner_titulo_tamano (number) [px]
- banner_overlay_color (color_picker)
- banner_overlay_opacidad (number) [0-1]
- banner_alineacion_titulo (select: left,center,right)

Propiedades destacadas:
- destacados_subtitulo (text)
- destacados_titulo (text)
- destacados_btn_texto (text)
- destacados_btn_url (url)
- destacados_cantidad (number)
- destacados_fuente (select: auto,manual)
- destacados_seleccion (relationship -> listings) [condicional si manual]

CTA beneficios compra/alquiler:
- cta_benef_subtitulo (text)
- cta_benef_titulo (text)
- cta_benef_btn_texto (text)
- cta_benef_btn_url (url)
- cta_benef_imagen_derecha (image)

Tarjetas beneficios (repeater): home_beneficios
- beneficio_numero (text)
- beneficio_icono (image)
- beneficio_titulo (text)
- beneficio_descripcion (textarea)
- beneficio_url (url)

Testimonios:
- testimonios_subtitulo (text)
- testimonios_titulo (text)
- testimonios_items (repeater)
  - test_titulo (text)
  - test_rating (number 1-5)
  - test_texto (textarea)
  - test_autor (text)
  - test_imagen (image)
  - test_imagen_derecha (image)

CTA propietarios:
- prop_subtitulo (text)
- prop_titulo (text)
- prop_btn_texto (text)
- prop_btn_url (url)
- prop_imagen (image)

Tarjetas beneficios 2 (repeater): home_beneficios_secundarios
- beneficio2_numero (text)
- beneficio2_icono (image)
- beneficio2_titulo (text)
- beneficio2_descripcion (textarea)
- beneficio2_url (url)

Bloque 'Conversemos':
- conv_titulo (text)
- conv_descripcion (text)
- conv_form_shortcode (text)
- conv_imagen_lateral (image)
- conv_mostrar_politicas (true_false)
*/
get_header();?>
<main>
    <?php get_template_part('sections/index/banner'); ?>
    <?php get_template_part('sections/index/destacados'); ?>
    <?php get_template_part('sections/index/cta-beneficios'); ?>
    <?php get_template_part('sections/index/beneficios'); ?>
    <?php get_template_part('sections/index/testimonios'); ?>
    <?php get_template_part('sections/index/cta-propietarios'); ?>
    <?php get_template_part('sections/index/beneficios-secundarios'); ?>
    <?php get_template_part('sections/index/conversemos'); ?>
</main>
<script>
   /* ==== PARCHE: evitar envíos accidentales al hacer click en tabs/controles ====
   - Solo dispara la búsqueda cuando se hace click en .js-search-btn
   - Bloquea que el click en .unique-select-trigger dispare la redirección previa
   - No toca nada de tu JS existente; se añade al final
============================================================================= */

(() => {
  'use strict';

  // --------- CONFIG LOCAL (ajusta si hace falta) ----------
  const CFG = {
    BASE_PATH: '/propiedades/',
    STATUS_MAP: { home: 'venta', pricing: 'renta', about: null },
    CITY_PARAM: 'q',
    TIPO_PROP_PARAM: 'property_type',
    ABOUT_REDIRECT: null
  };
  // -------------------------------------------------------

  // Build URL con los valores del tab activo
  function buildUrl(tab) {
    const id = tab.id;
    const p = new URLSearchParams();

    const status = CFG.STATUS_MAP[id];
    if (status) p.set('ct_status', status);

    const tipo = tab.querySelector('input[name="tipoPropiedad"]')?.value?.trim();
    if (tipo) p.set(CFG.TIPO_PROP_PARAM, tipo);

    const district = tab.querySelector('input[type="text"]')?.value?.trim();
    if (district) p.set(CFG.CITY_PARAM, district);

    const qs = p.toString();
    return CFG.BASE_PATH + (qs ? '?' + qs : '');
  }

  // Disparar búsqueda (solo desde el botón de buscar)
  function doSearchFrom(btn) {
    const tab = btn.closest('.tab-content');
    if (!tab) return;
    if (tab.id === 'about' && CFG.ABOUT_REDIRECT) {
      window.location.href = CFG.ABOUT_REDIRECT;
      return;
    }
    window.location.href = buildUrl(tab);
  }

  function initSafeSearch() {
    // 1) Asegura que SOLO el botón .js-search-btn pueda disparar la búsqueda
    document.querySelectorAll('.tab-content .js-search-btn').forEach((btn) => {
      // Evita submit si algún día lo meten dentro de <form>
      if (!btn.type) btn.type = 'button';

      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        doSearchFrom(btn);
      });
    });

    // 2) Enter en el input de distrito (solo dentro del tab actual)
    document.querySelectorAll('.tab-content input[type="text"]').forEach((input) => {
      input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          e.stopPropagation();
          const tab = input.closest('.tab-content');
          const btn = tab?.querySelector('.js-search-btn');
          if (btn) doSearchFrom(btn);
        }
      });
    });

    // 3) PARCHE CRÍTICO:
    //    Si por código previo se enganchó un listener de "enviar" al PRIMER <button>
    //    del tab (p. ej., el .unique-select-trigger), interceptamos ese click en FASE
    //    DE CAPTURA y evitamos la redirección, manteniendo el toggle del menú.
    document.querySelectorAll('.tab-content .unique-select-container').forEach((cont) => {
      const trigger = cont.querySelector('.unique-select-trigger');
      const menu = cont.querySelector('.unique-select-options');
      if (!trigger || !menu) return;

      trigger.addEventListener('click', (e) => {
        // Toggle manual del desplegable (sustituye al handler que bloqueamos)
        menu.classList.toggle('hidden');
        // Bloquea cualquier listener previo que intente redirigir
        e.stopImmediatePropagation();
        e.preventDefault();
      }, true); // <-- CAPTURE para que corra ANTES que los listeners previos
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSafeSearch);
  } else {
    initSafeSearch();
  }
})();

</script>
<?php get_footer();?>
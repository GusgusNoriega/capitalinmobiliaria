<?php
/*
Campos ACF necesarios:
- form_shortcode (text) // Opcional: si se define, reemplaza el HTML del form por el shortcode
- form_btn_texto (text) // Texto del botón principal (ej. "Enviar")
- form_politicas_texto (text) // Texto "He leído y acepto las Políticas de privacidad."
- form_politicas_url (url) // URL de políticas
- form_marketing_texto (text) // Texto "Acepto recibir comunicaciones publicitarias y promocionales."
*/
?>
<div class=" py-10   max-w-[934px] px-6 max-lg:mx-auto  relative ">

    <?php if (get_field('form_shortcode')): ?>
      <?php echo do_shortcode(get_field('form_shortcode')); ?>
    <?php else: ?>
      <form class="max-w-[650px] w-full  font-principal flex flex-col gap-7" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
        <div class="group">
          <input required="true" class="main-input" type="text">
          <span class="highlight-span"></span>
          <label class="lebal-input-text">Nombres  y Apellidos</label>
        </div>

        <div class="flex sm:flex-row flex-col items-center gap-7 sm:gap-10 w-full">
          <div class="group  w-full">
            <input required="true" class="main-input" type="text">
            <span class="highlight-span"></span>
            <label class="lebal-input-text">Correo electrónico</label>
          </div>
          <div class="group  w-full">
            <input required="true" class="main-input" type="text">
            <span class="highlight-span"></span>
            <label class="lebal-input-text">Teléfono</label>
          </div>
        </div>

        <div class="group  w-full">
          <input required="true" class="main-input" type="text">
          <span class="highlight-span"></span>
          <label class="lebal-input-text">Mensaje</label>
        </div>

        <div class="flex flex-col gap-2.5" >
          <div class="flex items-center ">
            <div class="checkbox-wrapper-47">
              <input type="checkbox" id="cbx-46" class="inp-cbx" />
              <label for="cbx-46" class="cbx flex gap-2">
                <span>
                  <svg viewBox="0 0 12 10" height="10px" width="12px">
                    <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                  </svg>
                </span>
                <span class="font-principal text-black  text-p flex-1 w-full">
                  <?php echo get_field('form_politicas_texto') ?: 'He leído y acepto las'; ?>
                  <a href="<?php echo get_field('form_politicas_url') ?: '#'; ?>" class="underline"><strong>Políticas de privacidad.</strong></a>
                </span>
              </label>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <div class="checkbox-wrapper-47 ">
              <input type="checkbox" id="cbx-10" class="inp-cbx" />
              <label for="cbx-10" class="cbx flex gap-2">
                <span class="">
                  <svg viewBox="0 0 12 10" height="10px" width="12px">
                    <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                  </svg>
                </span>
                <span class="font-principal text-black  text-p flex-1 w-full">
                  <?php echo get_field('form_marketing_texto') ?: 'Acepto recibir comunicaciones publicitarias y promocionales.'; ?>
                </span>
              </label>
            </div>
          </div>
        </div>
        <button type="button" class="btn-bluehouse  !w-min max-lg:mx-auto !px-10 open-modal" data-modal="modalNotificacion">
          <?php echo get_field('form_btn_texto') ?: 'Enviar'; ?>
        </button>
      </form>
    <?php endif; ?>

  </div>
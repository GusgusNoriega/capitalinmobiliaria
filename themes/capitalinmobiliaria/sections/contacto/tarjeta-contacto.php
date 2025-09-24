<?php
/*
Campos ACF necesarios:
- contacto_email (text)
- contacto_telefono (text)
- contacto_horario (text)
- contacto_whatsapp (text)
- contacto_btn_texto (text) // Texto del botón "Deseo ser contactado"
- contacto_modal_id (text) // ID de modal (por defecto: "modalContacto") si se desea personalizar
- hero_imagen_fondo (image) // Imagen de la sección principal si se requiere cambiar el banner
*/
?>
<div class="relative  flex items-center justify-end mt-20" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
  <div class="w-full h-[400px] lg:h-auto max-w-[814px] -mb-6 lg:pr-6">
    <?php $imagen = get_field('hero_imagen_fondo'); ?>
    <img src="<?php echo $imagen ? $imagen['url'] : get_template_directory_uri() . '/img/contacto/banner-contacto.png'; ?>" class="h-full w-full object-cover" alt="">
  </div>
  <div class="bg-white w-[90%] max-w-[369px] absolute -top-[50%] max-lg:right-1/2 max-lg:transform max-lg:translate-x-[50%] lg:right-[8%] px-6 py-8 shadow-lg rounded-[16px]">
    <div class="flex flex-col gap-4 mb-6 font-secundaria text-[16px] font-normal">
      <span class="flex items-center gap-2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/contacto/message_ico.svg" alt="">
        <?php echo get_field('contacto_email') ?: 'info@capitalinmobiliaria.mx'; ?>
      </span>
      <span class="flex items-center gap-2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/contacto/call_ico.svg" alt="">
        <?php echo get_field('contacto_telefono') ?: '(051)999-99999'; ?>
      </span>
      <span class="flex items-center gap-2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/contacto/time_ico.svg" alt="">
        <?php echo get_field('contacto_horario') ?: 'Lunes a Viernes 8:00 am - 5:00pm'; ?>
      </span>
      <span class="flex items-center gap-2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/contacto/wsp_ico.svg" alt="">
        <?php echo get_field('contacto_whatsapp') ?: '(051)999 999 999'; ?>
      </span>
    </div>
    <span class="btn-bluehouse  w-min mx-auto !px-10 open-modal" data-modal="<?php echo get_field('contacto_modal_id') ?: 'modalContacto'; ?>">
      <?php echo get_field('contacto_btn_texto') ?: 'Deseo ser contactado'; ?>
    </span>
  </div>
</div>
<?php
/*
Campos ACF necesarios:
- hero_titulo (text)
- hero_descripcion (text)
*/
?>
<div class="px-4">
  <h1 class="font-principal text-h1 text-black text-center  max-w-[650px] mx-auto leading-tight mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
    <?php echo get_field('hero_titulo') ?: 'Contacta con nosotros'; ?>
  </h1>
  <p class="font-secundaria text-p text-black text-center" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
    <?php echo get_field('hero_descripcion') ?: '¿Listo para encontrar tu hogar? Déjanos tus datos para comunicarnos contigo.'; ?>
  </p>
</div>
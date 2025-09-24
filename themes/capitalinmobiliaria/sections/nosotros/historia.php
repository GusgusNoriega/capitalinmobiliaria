<?php
// Campos ACF para la sección Historia
$historia_etiqueta = get_field('historia_etiqueta');
$historia_imagen = get_field('historia_imagen');
$historia_titulo = get_field('historia_titulo');
$historia_texto = get_field('historia_texto');
$historia_btn_texto = get_field('historia_btn_texto');
$historia_btn_url = get_field('historia_btn_url');
?>

<section class="bg-[#eee]">
  <div class="container max-w-[1600px]">
    <div class="grid grid-cols-1 lg:grid-cols-2 max-w-[900px] mx-auto gap-x-10" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
  <div class="  relative mb-6 lg:mb-0 mx-auto lg:mx-0">
    <span class="flex lg:hidden items-center gap-2 font-adicional justify-center mb-6 text-p"><img src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> <?php echo esc_html($historia_etiqueta); ?></span>
    <img src="<?php echo esc_url($historia_imagen['url']); ?>" alt="">
    <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute rounded-[20px] -top-6 right-6" alt="">

  </div>
  <div class="flex flex-col max-lg:items-center gap-3">
    <span class="hidden lg:flex items-center justify-start gap-2 font-adicional text-p"><img src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> <?php echo esc_html($historia_etiqueta); ?></span>
    <h1 class="font-principal text-h3 leading-tight text-center lg:text-start max-lg:max-w-[476px]"><?php echo esc_html($historia_titulo); ?></h1>
    <p class="font-secundaria text-p text-center lg:text-start max-lg:max-w-[540px]"><?php echo esc_html($historia_texto); ?></p>
    <a href="<?php echo esc_url($historia_btn_url); ?>" class="btn-bluehouse w-min mt-6 mx-auto md:mx-0">
      <?php echo esc_html($historia_btn_texto); ?>
    </a>
   </div>

 </div>

</section>
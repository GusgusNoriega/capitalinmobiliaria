<?php
// Campos ACF para la sección Socios
$socios_etiqueta = get_field('socios_etiqueta');
$socios_titulo = get_field('socios_titulo');
$socios_items = get_field('socios_items'); // Repeater
?>

<section class="mt-44 md:mt-40 relative bg-[#eee]">
  <div class="container   max-w-[1600px]  paginacionSociosNostros" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
    <span class="flex items-center justify-center gap-2 font-adicional text-p mb-2 relative z-20 "><img src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> <?php echo esc_html($socios_etiqueta); ?></span>
    <p class="font-principal text-h3 font-normal text-center relative z-20"><?php echo esc_html($socios_titulo); ?></p>
    <div class="swiper nosotrosSociosSwiper  !pt-10 !pb-6 ">
      <div class="swiper-wrapper ">
        <?php if ($socios_items): ?>
          <?php foreach ($socios_items as $item): ?>
            <div class="swiper-slide ">
              <div class=" flex lg:flex-row flex-col items-center max-w-[664px] mx-auto bg-white text-center lg:text-start rounded-[16px] sombraSociosNosotros pb-8 lg:pb-0 px-6 ">
                <img src="<?php echo esc_url($item['socio_logo']['url']); ?>" alt="">
                <p class="font-secundaria text-p max-w-[382px]"><?php echo esc_html($item['socio_texto']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
    <div class="swiper-pagination-nosotros-socios flex items-center justify-center mt-8"></div>
    <img src="<?php echo get_template_directory_uri(); ?>/img/nosotros/house-adorno.svg" class="absolute -top-[50%] left-[50%] max-md:transform max-md:translate-x-[-50%] md:left-[20%]" alt="">
  </div>
</section>
<?php
// Campos ACF para la sección Hero
$hero_subtitulo = get_field('hero_subtitulo');
$hero_titulo = get_field('hero_titulo');
$hero_parrafo = get_field('hero_parrafo');
$hero_icono_izq = get_field('hero_icono_izq');
$hero_texto_izq = get_field('hero_texto_izq');
$hero_imagen_central = get_field('hero_imagen_central');
$hero_icono_der = get_field('hero_icono_der');
$hero_texto_der = get_field('hero_texto_der');
?>

<section class="pb-20 pt-40 fondoNosotros" >
    <div class="container max-w-[1600px]">
      <div class="flex flex-col gap-10">
        <div >
          <h3 class="flex items-center text-white gap-2 justify-center font-adicional text-p mb-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"><img src="<?php echo get_template_directory_uri(); ?>/img/home/house-white_ico.svg" alt=""> <?php echo esc_html($hero_subtitulo); ?></h3>
          <h1 class="font-principal text-h1 text-white text-center relative max-w-[650px] mx-auto leading-tight" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"><?php echo esc_html($hero_titulo); ?> <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute -top-12 md:-top-6 -right-4 md:right-6" alt=""></h1>
          <p class="font-secundaria text-p text-white text-center" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"><?php echo esc_html($hero_parrafo); ?></p>
        </div>
        <div class="flex flex-col gap-8 md:gap-0 lg:flex-row items-center justify-center ">
          <div class="w-[307px] space-y-4 flex flex-col items-center justify-center " data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="relative w-[90px] h-[90px] md:w-[120px] md:h-[120px] flex items-center justify-center">
              <img src="<?php echo get_template_directory_uri(); ?>/img/nosotros/circle-white_ico.svg" class="absolute z-10" alt="">
              <img src="<?php echo esc_url($hero_icono_izq['url']); ?>" class="absolute z-20" alt="">
            </div>

            <p class="text-center font-secundaria leading-tight max-w-[250px]">
              <?php echo esc_html($hero_texto_izq); ?>
            </p>
          </div>
          <div data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"> <img src="<?php echo esc_url($hero_imagen_central['url']); ?>" alt=""></div>
          <div class="w-[307px] space-y-4 flex flex-col items-center justify-center " data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            <div class="relative w-[90px] h-[90px] md:w-[120px] md:h-[120px] flex items-center justify-center">
              <img src="<?php echo get_template_directory_uri(); ?>/img/nosotros/circle-white_ico.svg" class="absolute z-10" alt="">
              <img src="<?php echo esc_url($hero_icono_der['url']); ?>" class="absolute z-20 md:top-7" alt="">
            </div>

            <p class="text-center font-secundaria leading-tight">
              <?php echo esc_html($hero_texto_der); ?>
            </p>
          </div>
        </div>
        <p class="text-[24px] md:text-[30px] font-principal text-center max-w-[900px] mx-auto leading-none mt-20" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"> "Queremos simplificar el proceso de búsqueda y adquisición de propiedades para que más personas cumplan sus sueños."</p>
      </div>
    </div>

</section>
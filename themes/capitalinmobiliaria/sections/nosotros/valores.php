<?php
// Campos ACF para la sección Valores
$valores = get_field('valores'); // Repeater
?>

<section class="pb-20 bg-[#eee]">
  <div class="container max-w-[1600px]" >
      <div class="flex flex-col items-center justify-center gap-10">
        <span class="flex items-center gap-2 font-adicional text-p" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"><img src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> Nuestros valores</span>
        <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-[250px] mb-28" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
          <?php if ($valores): ?>
            <?php foreach ($valores as $valor): ?>
              <div class="flex items-center justify-center flex-col gap-4">
                <div class="bg-[#09A8DD] size-28 md:size-32 flex items-center justify-center  rounded-full">
                  <img src="<?php echo esc_url($valor['valor_icono']['url']); ?>" alt="">
                </div>
                <h3 class="font-adicional text-h3"><?php echo esc_html($valor['valor_titulo']); ?></h3>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
  </div>
</section>
<?php
/*
Propiedades destacadas:
- destacados_subtitulo (text)
- destacados_titulo (text)
- destacados_btn_texto (text)
- destacados_btn_url (url)
- destacados_cantidad (number)
- destacados_fuente (select: auto,manual)
- destacados_seleccion (relationship -> listings) [condicional si manual]
*/
?>
        <section class="pb-20 pt-40 md:pt-32">
            <div class="container max-w-[1600px]">
                <div class="mb-6 md:mb-10 flex items-end gap-6">
                    <div class="flex flex-col" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                        <h4 class="flex items-center gap-2 font-secundaria text-[16px] mb-2"><img
                                src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> Mejores oportunidades</h4>
                        <h1 class="font-principal text-[34px] md:text-[48px] font-normal leading-none">Propiedades
                            destacadas</h1>
                    </div>
                    <div class="hidden md:flex items-center gap-4" data-aos="fade-up" data-aos-duration="1000"
                        data-aos-once="true">

                        <div class="custom-prev-home-propiedades">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                        </div>
                        <div class="custom-next-home-propiedades">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                        </div>
                    </div>
                </div>
                <div class="max-w-[1600px] mx-auto paginacionPropiedadesDestacadas">
                    <div class="swiper propiedadesDestacadasSwiper  ">
                        <div class="swiper-wrapper pb-10 pt-[10px] " data-aos="fade-up" data-aos-duration="1000"
                            data-aos-once="true">

                           <?php
                            // imprime N tarjetas como slides
                            if ( function_exists('gn_listings_swiper_slides') ) {
                                gn_listings_swiper_slides([
                                    'posts_per_page' => 6, // ajusta
                                ]);
                            }
                            ?>
                        </div>
                    </div>
                    <!-- Paginacin -->
                    <div class="swiper-pagination-home-destacadas flex md:hidden items-center justify-center mb-6"
                        data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
                </div>



                <div class="flex md:hidden items-center justify-center gap-4 mb-8" data-aos="fade-up"
                    data-aos-duration="1000" data-aos-once="true">

                    <div class="custom-prev-home-propiedades">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                    </div>
                    <div class="custom-next-home-propiedades">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                    </div>
                </div>
                <div class="w-min mx-auto" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                    <a href="https://capitalinmobiliaria.mx/propiedades/" class="btn-bluehouse"> Ver todas las propiedades </a>
                </div>
            </div>

        </section>
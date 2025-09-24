<?php
/*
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
*/
?>
        <section class="bg-[#EEE]  ">
            <div class="max-w-[1000px]   container px-0 w-full mx-auto py-20 relative  "
                data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                <div class="flex flex-col md:-mb-[10%] relative z-20">
                    <h4 class="flex items-center gap-2 justify-center lg:justify-start font-secundaria text-[16px] mb-2"><img
                            src="<?php echo get_template_directory_uri(); ?>/img/home/house_ico.svg" alt=""> Testimonios</h4>
                    <h1 class="font-principal text-[32px] md:text-[48px] text-center lg:text-start font-normal leading-none mb-10">
                        ¿Qué dicen de nosotros?</h1>
                    <div class="hidden lg:flex items-center gap-4">

                        <div class="custom-prev-home-nosotros-Desktop">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                        </div>
                        <div class="custom-next-home-nosotros-Desktop">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                        </div>
                    </div>
                </div>
                <div class="absolute hidden md:flex lg:hidden items-center gap-4 top-[calc(35%+10px)] z-20">

                    <div class="custom-prev-home-nosotros">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                    </div>
                    <div class="custom-next-home-nosotros">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                    </div>
                </div>
                
                <div class="hidden
                md:block paginationHomeNosotrosDesktop">
                <div class="swiper homeNosotrosSwiper">
                    <!-- Contenedor de los slides -->
                    <div class="swiper-wrapper">

                       
                        <div class="swiper-slide  ">
                            <div class="flex items-center justify-center h-[439px] w-full ">
                                <div
                                    class=" flex flex-col items-start justify-start gap-2 bg-white max-w-[650px] w-full px-6 py-6 rounded-2xl -mr-[5%] -mb-[30%] lg:-mb-[10%] relative z-10 shadow-lg">
                                    <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                    <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                    </div>
                                    <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                        consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                        sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                        Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                        facilisis.</p>
                                    <span class="text-[16px] font-secundaria">Marta</span>
                                </div>
                                <div class="h-[439px] min-w-fit relative  flex items-center justify-center">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 left-8" alt="">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="object-cover h-full w-full" alt="">
                                </div>
                            </div>
                            
                        </div>
                        <div class="swiper-slide  ">
                            <div class="flex items-center justify-center  w-full ">
                                <div
                                    class=" flex flex-col items-start justify-start gap-2 bg-white max-w-[650px] w-full px-6 py-6 rounded-2xl -mr-[5%] -mb-[30%] lg:-mb-[10%] relative z-10 shadow-lg">
                                    <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                    <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                    </div>
                                    <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                        consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                        sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                        Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                        facilisis.</p>
                                    <span class="text-[16px] font-secundaria">Marta</span>
                                </div>
                                <div class="h-[439px] min-w-fit relative  flex items-center justify-center">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 left-8" alt="">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="object-cover h-full w-full" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide  ">
                            <div class="flex items-center justify-center  w-full ">
                                <div
                                    class=" flex flex-col items-start justify-start gap-2 bg-white max-w-[650px] w-full px-6 py-6 rounded-2xl -mr-[5%] -mb-[30%] lg:-mb-[10%] relative z-10 shadow-lg">
                                    <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                    <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                    </div>
                                    <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                        consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                        sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                        Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                        facilisis.</p>
                                    <span class="text-[16px] font-secundaria">Marta</span>
                                </div>
                                <div class="h-[439px] min-w-fit relative  flex items-center justify-center">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 left-8" alt="">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/photo-home-2.png" class="object-cover h-full w-full" alt="">
                                </div>
                            </div>
                        </div>

                    </div>


                </div>
                <div class="swiper-pagination-home-nosotrosDesktop flex items-center justify-center mt-10  relative z-20 "></div>

                </div>

                <div class="block md:hidden pb-20 paginationHomeNosotros ">
                    <div class="swiper homeNosotrosSwiperMovil">
                        <!-- Contenedor de los slides -->
                        <div class="swiper-wrapper">
    
                            <div class="swiper-slide  ">
                                <div class="flex flex-col-reverse items-center justify-center w-full h-full ">
                                    <div
                                        class=" flex flex-col items-start justify-start h-full gap-2 -mt-[15%] bg-white max-w-[400px] mx-6 px-6 py-6 rounded-2xl  relative z-10 shadow-lg">
                                        <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                        <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        </div>
                                        <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                            consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                            sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                            Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                            facilisis.</p>
                                        <span class="text-[16px] font-secundaria">Marta</span>
                                    </div>
                                    <div class="w-full relative h-[350px]  flex items-center justify-center">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 right-8" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/banner-1.png" class="object-cover h-full w-full" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide  ">
                                <div class="flex flex-col-reverse items-center justify-center w-full h-full ">
                                    <div
                                        class=" flex flex-col items-start justify-start h-full gap-2 -mt-[15%] bg-white max-w-[400px] mx-6 px-6 py-6 rounded-2xl  relative z-10 shadow-lg">
                                        <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                        <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        </div>
                                        <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                            consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                            sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                            Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                            facilisis.</p>
                                        <span class="text-[16px] font-secundaria">Marta</span>
                                    </div>
                                    <div class="w-full relative h-[350px]  flex items-center justify-center">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 left-8" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/banner-1.png" class="object-cover h-full w-full" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide  ">
                                <div class="flex flex-col-reverse items-center justify-center w-full h-full ">
                                    <div
                                        class=" flex flex-col items-start justify-start h-full gap-2 -mt-[15%] bg-white max-w-[400px] mx-6 px-6 py-6 rounded-2xl  relative z-10 shadow-lg">
                                        <h2 class="text-[22px] font-semibold font-secundaria">Los mejores alquileres</h2>
                                        <div class="flex items-center gap-2"><img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/home/star_ico.svg" alt="">
                                        </div>
                                        <p class="font-secundaria text-[16px] font-normal">Lorem ipsum dolor sit amet
                                            consectetur. Pharetra et lectus eu eget. Sagittis justo etiam auctor sit integer
                                            sit odio convallis. Justo morbi consequat sed justo velit nibh in nulla ornare.
                                            Suscipit tristique amet eros lacinia. Ornare etiam non consequat praesent. Augue
                                            facilisis.</p>
                                        <span class="text-[16px] font-secundaria">Marta</span>
                                    </div>
                                    <div class="w-full relative h-[350px]  flex items-center justify-center">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/adorno-1_ico.svg" class="absolute top-0 left-8" alt="">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/home/banner-1.png" class="object-cover h-full w-full" alt="">
                                    </div>
                                </div>
                            </div>
    
                        </div>
    
    
                    </div>
                    <div class="swiper-pagination-home-nosotros flex items-center justify-center mt-10  relative z-20 "></div>
            </div>
           
            </div>
        </section>
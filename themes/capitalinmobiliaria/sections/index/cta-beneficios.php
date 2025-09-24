<?php
/*
CTA beneficios compra/alquiler:
- cta_benef_subtitulo (text)
- cta_benef_titulo (text)
- cta_benef_btn_texto (text)
- cta_benef_btn_url (url)
- cta_benef_imagen_derecha (image)
*/
?>
        <section class="bg-color-principal relative">
            <div class="container max-w-[1600px] h-[250px] md:h-[200px] py-8">
                <div class="flex flex-col justify-center md:flex-row items-center md:gap-10 lg:gap-0 md:justify-between w-full h-full" data-aos="fade-up"
                    data-aos-duration="1000" data-aos-once="true">
                    <div class="h-full flex items-center md:items-start justify-center flex-col gap-2 text-white">
                        <h4 class="flex items-center gap-1 font-secundaria text-[16px] leading-none"> <img
                                src="<?php echo get_template_directory_uri(); ?>/img/home/house-white_ico.svg" class="object-cover mb-1" alt=""> Beneficios de
                            compra y alquiler</h4>
                        <h1
                            class="font-principal text-center text-[34px] md:text-[40px] lg:text-[48px] max-w-[400px] lg:max-w-[600px] xl:max-w-[900px] mb-4 md:mb-0  md:text-start font-normal leading-none ">
                            Te
                            acompaamos a encontrar tu hogar ideal</h1>
                    </div>
                    <div class="w-min md:mr-auto xl:mx-auto lg:pt-10">
                        <a href="https://capitalinmobiliaria.mx/nosotros/" class="btn-bluehouse-line "> Conócenos </a>
                    </div>
                </div>
            </div>
            <img src="<?php echo get_template_directory_uri(); ?>/img/home/house-ornament.png" class="absolute hidden md:block bottom-0 right-0" alt="">
        </section>
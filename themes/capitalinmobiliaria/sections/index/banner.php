<?php
/*
Banner principal (repeater): home_banners
- banner_imagen (image)
- banner_titulo (text)
- banner_titulo_tamano (number) [px]
- banner_overlay_color (color_picker)
- banner_overlay_opacidad (number) [0-1]
- banner_alineacion_titulo (select: left,center,right)
*/
?>
        <section class="relative">
            <div class="swiper bannerSwiper">
                <!-- Contenedor de los slides -->
                <div class="swiper-wrapper">
                    <div class="swiper-slide relative bannerUrL1">
                        <div class="bg-[#00000099] absolute inset-0"></div>
                        <h1
                            class="absolute bottom-[200px] left-1/2 transform -translate-x-1/2 z-10 font-principal text-[50px] md:text-[70px] text-white leading-none text-center">
                            Encuentra tu hogar
                        </h1>
                    </div>
                    <div class="swiper-slide relative bannerUrL2">
                        <div class="bg-[#00000099] absolute inset-0"></div>
                        <h1
                            class="absolute bottom-[200px] left-1/2 transform -translate-x-1/2 z-10 font-principal text-[50px] md:text-[70px] text-white leading-none text-center">
                            Encuentra tu hogar
                        </h1>
                    </div>
                    <div class="swiper-slide relative bannerUrL3">
                        <div class="bg-[#00000099] absolute inset-0"></div>
                        <h1
                            class="absolute bottom-[200px] left-1/2 transform -translate-x-1/2 z-10 font-principal text-[50px] md:text-[70px] text-white leading-none text-center">
                            Encuentra tu hogar
                        </h1>
                    </div>
                </div>

                <!-- Paginacin -->
                <div class="swiper-pagination !bottom-36" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-once="true"></div>

                <!-- Botones de navegacin -->
                <!-- Flechas personalizadas -->
                <div class="custom-next max-md:hidden">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-right-carrusel_ico.svg" alt="" />
                </div>
                <div class="custom-prev max-md:hidden">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/arrow-left-carrusel_ico.svg" alt="" />
                </div>
            </div>

            <div class="absolute left-1/2 -bottom-[100px] md:-bottom-10 transform -translate-x-1/2 z-10">
                <div class="bg-white px-7 pt-4 pb-6 rounded-[20px] min-w-[340px] max-w-full sm:w-[350px] md:w-[680px] lg:w-[725px] shadow-xl"
                    data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                    <ul class="tabs font-principal text-[#8D8D8D] max-w-[311px] mb-6">
                        <li data-tab-target="#home" class="active tab text-[18px] lg:text-[20px] flex-1 text-center">
                            Comprar
                        </li>
                        <li data-tab-target="#pricing" class="tab text-[18px] lg:text-[20px] flex-1 text-center">
                            Alquilar
                        </li>

                    </ul>

                    <div class="w-full">
                        <div id="home" data-tab-content class="active tab-content w-full">
                            <div class="flex flex-col md:flex-row items-center justify-between h-fit w-full gap-2 ">


                                <div class="unique-select-container relative w-full md:w-min" data-name="tipoPropiedad">
                                    <button
                                      class="unique-select-trigger font-secundaria text-[#8D8D8D] text-[16px] relative rounded-full w-full h-[52px] min-w-full max-w-full md:min-w-[220px] md:max-w-[300px] flex items-center gap-2 bg-white border border-gray-400  px-4 py-2 text-left focus:outline-none  "
                                      aria-haspopup="listbox"
                                      aria-expanded="false"
                                    >
                                      <span class="unique-select-display w-full">Tipo de propiedad</span>
                                      <span class="flex items-center  pointer-events-none w-fit">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max h-full rotate-90 object-cover" alt="">
                                      </span>
                                    </button>
                                    <ul
                                      class="unique-select-options absolute z-20 font-secundaria  text-[16px] mt-2 w-full bg-white  rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                                      role="listbox"
                                    >
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="">Tipo de propiedad</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="casa">Casa</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="departamento">Departamento</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="terreno">Terreno</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="oficina">Oficina</li>
                                    </ul>
                                    <input type="hidden" name="tipoPropiedad" value="">
                                  </div>

                                <!-- Input: Buscar por distrito -->
                                <input type="text"
                                    class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full"
                                    placeholder="Buscar por titulo" />

                                <!-- Botn de bǧsqueda -->
                                <button class="hidden md:block min-w-[50px] boton-buscador-fondo js-search-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-search boton-buscador" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div id="pricing" data-tab-content class="tab-content">
                            <div class="flex flex-col md:flex-row items-center justify-between h-fit w-full gap-2 ">


                                <div class="unique-select-container relative w-full md:w-min" data-name="tipoPropiedad">
                                    <button
                                      class="unique-select-trigger font-secundaria text-[#8D8D8D] text-[16px] relative rounded-full w-full h-[52px] min-w-full max-w-full md:min-w-[220px] md:max-w-[300px] flex items-center gap-2 bg-white border border-gray-400  px-4 py-2 text-left focus:outline-none  "
                                      aria-haspopup="listbox"
                                      aria-expanded="false"
                                    >
                                      <span class="unique-select-display w-full">Tipo de propiedad</span>
                                      <span class="flex items-center  pointer-events-none w-fit">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" class="w-max h-full rotate-90 object-cover" alt="">
                                      </span>
                                    </button>
                                    <ul
                                      class="unique-select-options absolute z-20 font-secundaria  text-[16px] mt-2 w-full bg-white  rounded-[12px] shadow-[0px_47px_13px_0px_rgba(94,_128,_158,_0.00),_0px_30px_12px_0px_rgba(94,_128,_158,_0.01),_0px_17px_10px_0px_rgba(94,_128,_158,_0.05),_0px_7px_7px_0px_rgba(94,_128,_158,_0.09),_0px_2px_4px_0px_rgba(94,_128,_158,_0.10)] hidden max-h-60 overflow-auto"
                                      role="listbox"
                                    >
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="">Tipo de propiedad</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="casa">Casa</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="departamento">Departamento</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="terreno">Terreno</li>
                                        <li class="unique-select-option px-4 py-2 hover:bg-[#EEEEEE] cursor-pointer" data-value="oficina">Oficina</li>
                                    </ul>
                                    <input type="hidden" name="tipoPropiedad" value="">
                                  </div>

                                <!-- Input: Buscar por distrito -->
                                <input type="text"
                                    class="border font-secundaria border-[#8D8D8D] placeholder:text-[#8D8D8D] focus:outline-none focus:border-[#8D8D8D] rounded-full py-[12px] px-[16px] w-full"
                                    placeholder="Buscar por titulo" />

                                <!-- Botn de bǧsqueda -->
                                <button class="hidden md:block min-w-[50px] boton-buscador-fondo js-search-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-search boton-buscador" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<?php
/*
Bloque 'Conversemos':
- conv_titulo (text)
- conv_descripcion (text)
- conv_form_shortcode (text)
- conv_imagen_lateral (image)
- conv_mostrar_politicas (true_false)
*/
?>
        <section class="bg-[#EEE] pt-20 pb-32">
            <div class="max-w-[1600px] mx-auto  px-4">
                <div class="bg-color-principal py-10 px-8 md:px-10 rounded-[20px] max-w-[934px] mx-auto relative" data-aos="fade-up"
                    data-aos-duration="1000" data-aos-once="true">
                    <h1
                        class="font-principal text-[34px] text-center md:text-[48px] mb-4 max-w-[750px] text-white md:text-start font-normal leading-none">
                        Conversemos</h1>
                    <p class="text-white text-[14px] md:text-[16px] text-center md:text-start font-secundaria mb-6">¿Listo para encontrar tu hogar? Déjanos
                        tus datos para comunicarnos contigo.</p>
                    <form class="max-w-[650px] font-secundaria flex flex-col gap-7 mt-6">
                        <div class="flex flex-col md:flex-row items-center gap-10">
                            <div class="groupWhite  w-full">
                                <input required="true" class="main-input-white" type="text">
                                <span class="highlight-span"></span>
                                <label class="lebal-input-text-white ">Nombres y Apellidos</label>
                              </div>
                            
                                <div class="groupWhite  w-full">
                                    <input required="true" class="main-input-white" type="text">
                                    <span class="highlight-span"></span>
                                    <label class="lebal-input-text-white ">Correo electrónico</label>
                                  </div>
                           
                        </div>
                        <div class="flex flex-col md:flex-row items-center gap-10 mb-2">
                            <div class="groupWhite  w-full">
                                <input required="true" class="main-input-white" type="text">
                                <span class="highlight-span"></span>
                                <label class="lebal-input-text-white ">Mensaje</label>
                              </div>
                              <div class="groupWhite  w-full">
                                <input required="true" class="main-input-white" type="text">
                                <span class="highlight-span"></span>
                                <label class="lebal-input-text-white ">Teléfono</label>
                              </div>
                           
                        </div>

                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center ">
                                <div class="checkbox-wrapper-46">
                                    <input type="checkbox" id="cbx-46" class="inp-cbx" />
                                    <label for="cbx-46" class="cbx flex "><span>
                                            <svg viewBox="0 0 12 10" height="10px" width="12px">
                                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                                            </svg></span><span class="font-secundaria text-white  text-[14px] flex-1 w-full">He leído y
                                            acepto las
                                            <a href="/" class="font-semibold underline ">Políticas de privacidad.</a></span>
                                    </label>
                                </div>

                            </div>
                            <div class="flex items-center gap-2">
                                <div class="checkbox-wrapper-46">
                                    <input type="checkbox" id="cbx-10" class="inp-cbx" />
                                    <label for="cbx-10" class="cbx flex "><span>
                                            <svg viewBox="0 0 12 10" height="10px" width="12px">
                                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                                            </svg></span><span class="font-secundaria text-white  text-[14px] flex-1 w-full">Acepto recibir
                                            comunicaciones publicitarias y promocionales.</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-bluehouse !bg-white !text-black !w-min !px-10 mx-auto md:mx-0">
                            Enviar
                        </button>
                    </form>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/home/home_foto_4.png"
                        class="absolute -right-[18%] top-1/2 transform translate-y-[-35%] hidden xl:block" alt="">
                </div>
            </div>
        </section>
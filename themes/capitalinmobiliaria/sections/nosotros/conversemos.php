<?php
// Campos ACF para la sección Conversemos
$conv_color_fondo = get_field('conv_color_fondo');
$conv_titulo = get_field('conv_titulo');
$conv_descripcion = get_field('conv_descripcion');
$conv_form_shortcode = get_field('conv_form_shortcode');
$conv_imagen_lateral = get_field('conv_imagen_lateral');
$conv_mostrar_politicas = get_field('conv_mostrar_politicas');
?>

<section class="bg-[#EEE] pt-20 pb-32">
    <div class="max-w-[1600px] mx-auto  px-4">
        <div class="bg-[#09A8DD] py-10 px-8 md:px-10 rounded-[20px] max-w-[934px] mx-auto relative" style="background-color: <?php echo esc_attr($conv_color_fondo); ?>" data-aos="fade-up"
            data-aos-duration="1000" data-aos-once="true">
            <h1
                class="font-principal text-h1 text-center md:text-start mb-4 max-w-[750px] text-white font-normal leading-none">
                <?php echo esc_html($conv_titulo); ?></h1>
            <p class="text-white text-p text-center md:text-start font-secundaria mb-6"><?php echo esc_html($conv_descripcion); ?></p>
            <?php if ($conv_form_shortcode): ?>
                <?php echo do_shortcode($conv_form_shortcode); ?>
            <?php else: ?>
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

                    <?php if ($conv_mostrar_politicas): ?>
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center ">
                                <div class="checkbox-wrapper-46">
                                    <input type="checkbox" id="cbx-46" class="inp-cbx" />
                                    <label for="cbx-46" class="cbx flex "><span>
                                            <svg viewBox="0 0 12 10" height="10px" width="12px">
                                                <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
                                            </svg></span><span class="font-secundaria text-white  text-p flex-1 w-full">He leído y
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
                                            </svg></span><span class="font-secundaria text-white  text-p flex-1 w-full">Acepto recibir
                                            comunicaciones publicitarias y promocionales.</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="btn-bluehouse !bg-white !text-black !w-min !px-10 mx-auto md:mx-0">
                        Enviar
                    </button>
                </form>
            <?php endif; ?>
            <img src="<?php echo esc_url($conv_imagen_lateral['url']); ?>"
                class="absolute -right-[18%] top-1/2 transform translate-y-[-35%] hidden xl:block" alt="">
        </div>
    </div>
</section>
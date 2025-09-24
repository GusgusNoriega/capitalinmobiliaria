<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/output.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
     <title><?php bloginfo('name'); ?> | <?php wp_title(); ?></title>
    <?php wp_head();?>

</head>

<body>
    <header id="header" class="header-transition fixed top-0 w-full h-[92px] z-50 lg:py-4 text-white">
        <div class="container max-w-[1600px] flex items-center justify-between w-full h-full " data-aos="fade-down"
            data-aos-duration="1000" data-aos-once="true">
            <a href="/">
                <img class="logo-principal" src="<?php echo get_template_directory_uri(); ?>/img/logo-bluehouse.png" alt="" />
            </a>
            <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => 'nav',
                    'container_class'=> '',             // evita "menu-xxx-container"
                    'container_id'   => '',
                    'menu_class'     => 'hidden lg:flex items-center gap-6 font-secundaria',
                    'items_wrap'     => '<ul class="hidden lg:flex items-center gap-6 font-secundaria">%3$s</ul>', // sin id extra
                    'fallback_cb'    => '__return_false',
                    'depth'          => 2,
                    'walker'         => new GN_Walker_Nav(),
                ]);
            ?>

            <div class="hidden lg:flex cora items-center gap-10">

                <a href="https://capitalinmobiliaria.mx/propiedades/" class="btn-bluehouse">Propiedades</a>

            </div>

            <div class="block lg:hidden">

                <label class="burger" for="btn_menu">
                    <input type="checkbox" id="btn_menu">
                    <span class="burger-bar bg-white"></span>
                    <span class="burger-bar bg-white"></span>
                    <span class="burger-bar bg-white"></span>
                </label>

            </div>
        </div>
        <div class="fixed inset-0 z-[999]  pointer-events-none">
            <div id="menu-responsive"
                class="mt-[92px]  fixed bg-white transform translate-x-full transition-transform duration-300 ease-in-out font-gothic  h-[calc(100vh-82px)] w-full pointer-events-auto">
                <div class="h-full   flex flex-col justify-between">
                    <?php
                        wp_nav_menu([
                            'theme_location' => 'mobile',
                            'container'      => 'div', // o 'nav' si prefieres
                            'container_class'=> '',
                            'container_id'   => '',
                            // Envolvemos los "items" en tu contenedor requerido:
                            'items_wrap'     => '<div class="flex flex-col">%3$s</div>',
                            'fallback_cb'    => '__return_false',
                            'depth'          => 2,
                            'walker'         => new GN_Walker_Nav_Mobile(),
                        ]);
                    ?>
                </div>
            </div>
        </div>
    </header>
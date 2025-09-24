 <?php 
/* --------------------------------------------------------------------------
 * Template Name: template nosotros
 * Descripción  : template de nosotros
 * Autor        : Gustavo noriega
 * -------------------------------------------------------------------------- */
  
  /*
  ACF: Grupo 'Página: Nosotros'

  Hero:
  - hero_subtitulo (text)            // "Sobre nosotros"
  - hero_titulo (text)               // "Construimos tus sueños ..."
  - hero_parrafo (text)              // "mientras construimos una relación..."
  - hero_icono_izq (image)           // círculo + ícono persona mensaje
  - hero_texto_izq (textarea)        // bloque izquierdo bajo icono
  - hero_imagen_central (image)      // banner central
  - hero_icono_der (image)           // círculo + ícono personas
  - hero_texto_der (textarea)        // bloque derecho bajo icono

  Nuestros valores (repeater): valores
  - valor_icono (image)
  - valor_titulo (text)

  Historia:
  - historia_etiqueta (text)         // "Historia"
  - historia_imagen (image)
  - historia_titulo (text)
  - historia_texto (textarea)
  - historia_btn_texto (text)
  - historia_btn_url (url)

  Socios:
  - socios_etiqueta (text)           // "Nuestros socios"
  - socios_titulo (text)
  - socios_items (repeater)
    - socio_logo (image)
    - socio_texto (textarea)

  CTA Conversemos:
  - conv_color_fondo (color_picker)  // por defecto #09A8DD
  - conv_titulo (text)
  - conv_descripcion (text)
  - conv_form_shortcode (text)       // opcional: usar un shortcode en vez del HTML del form
  - conv_imagen_lateral (image)
  - conv_mostrar_politicas (true_false)
  */
  get_header();?>
 <main class="bg-[#eee]">

   <?php get_template_part('sections/nosotros/hero'); ?>
   <?php get_template_part('sections/nosotros/valores'); ?>
   <?php get_template_part('sections/nosotros/historia'); ?>
   <?php get_template_part('sections/nosotros/socios'); ?>
   <?php get_template_part('sections/nosotros/conversemos'); ?>

   </main>
    <?php get_footer();?>
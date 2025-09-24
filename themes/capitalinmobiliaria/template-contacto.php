<?php
/*
ACF: Grupo 'Página: Contacto'

Hero:
- hero_titulo (text)
- hero_descripcion (text)

Formulario principal:
- form_shortcode (text)                 // Opcional: si se define, reemplaza el HTML del form por el shortcode
- form_btn_texto (text)                 // Texto del botón principal (ej. "Enviar")

Consentimientos (checkboxes):
- form_politicas_texto (text)           // Texto "He leído y acepto las Políticas de privacidad."
- form_politicas_url (url)              // URL de políticas
- form_marketing_texto (text)           // Texto "Acepto recibir comunicaciones publicitarias y promocionales."

Tarjeta de contacto (caja blanca sobre la imagen):
- contacto_email (text)
- contacto_telefono (text)
- contacto_horario (text)
- contacto_whatsapp (text)
- contacto_btn_texto (text)             // Texto del botón "Deseo ser contactado"
- contacto_modal_id (text)              // ID de modal (por defecto: "modalContacto") si se desea personalizar

Modal de notificación (agradecimiento) - ID: modalNotificacion
- modal_ok_titulo (text)                // Título del modal
- modal_ok_texto (textarea)             // Texto del modal
- modal_ok_btn_texto (text)             // Texto del botón de cierre o acción
- modal_ok_btn_url (url)                // URL del botón (opcional), si vacío cierra modal

Modal "Deseo ser contactado" - ID: modalContacto
- mc_titulo (text)
- mc_label_nombre (text)
- mc_label_dni (text)
- mc_label_telefono (text)
- mc_label_fecha (text)
- mc_franjas (repeater)
  - franja_texto (text)                 // Ej: "08:00 - 10:00"
- mc_btn_texto (text)                   // Texto del botón (ej. "Agendar")

Fondo/Imagen:
- hero_imagen_fondo (image)             // Imagen de la sección principal si se requiere cambiar el banner
*/
?>
<?php 
/* --------------------------------------------------------------------------
 * Template Name: template contacto
 * Descripción  : template de contacto
 * Autor        : Gustavo noriega
 * -------------------------------------------------------------------------- */
  
  get_header();?>
<main>

   <section class=" pt-40 bg-[#EEE]">
     <div class="container max-w-[1600px] px-0">
       <div class="flex flex-col gap-10">
         <?php get_template_part('sections/contacto/hero'); ?>
         <div class="max-w-[1200px] flex flex-col gap-28 lg:gap-0 mx-auto overflow-hidden">
           <?php get_template_part('sections/contacto/formulario'); ?>
           <?php get_template_part('sections/contacto/modal-notificacion'); ?>
           <?php get_template_part('sections/contacto/tarjeta-contacto'); ?>
           <?php get_template_part('sections/contacto/modal-contacto'); ?>
         </div>
       </div>
     </div>
   </section>

</main>
<?php get_footer();?>
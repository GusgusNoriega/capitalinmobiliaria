<?php
/*
Campos ACF necesarios:
- modal_ok_titulo (text) // Título del modal
- modal_ok_texto (textarea) // Texto del modal
- modal_ok_btn_texto (text) // Texto del botón de cierre o acción
- modal_ok_btn_url (url) // URL del botón (opcional), si vacío cierra modal
*/
?>
<!-- modal -->
<div id="modalNotificacion" class="modal ">
  <div class="modal-content mx-4 !max-w-[500px] bg-red-500">
    <span class="close-modal absolute right-4 cursor-pointer text-[40px]" data-modal="modalNotificacion">&times;</span>
    <div class="bg-white max-w-[550px] h-[250px] flex flex-col gap-6 justify-center items-center px-10">
      <?php if (get_field('modal_ok_titulo')): ?>
        <h3><?php echo get_field('modal_ok_titulo'); ?></h3>
      <?php endif; ?>
      <p class="text-[16px] lg:text-[20px] font-secundaria leading-tight">
        <?php echo get_field('modal_ok_texto') ?: 'Gracias, hemos recibido tus datos correctamente. Un asesor se pondrá en contacto con usted.'; ?>
      </p>
      <?php $btn_url = get_field('modal_ok_btn_url') ?: '/'; ?>
      <a href="<?php echo $btn_url; ?>" class="btn-bluehouse">
        <?php echo get_field('modal_ok_btn_texto') ?: 'Volver al inicio'; ?>
      </a>
    </div>
  </div>
</div>
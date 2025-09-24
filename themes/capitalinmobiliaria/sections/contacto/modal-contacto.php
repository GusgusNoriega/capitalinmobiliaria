<?php
/*
Campos ACF necesarios:
- mc_titulo (text)
- mc_label_nombre (text)
- mc_label_dni (text)
- mc_label_telefono (text)
- mc_label_fecha (text)
- mc_franjas (repeater)
  - franja_texto (text) // Ej: "08:00 - 10:00"
- mc_btn_texto (text) // Texto del botón (ej. "Agendar")
*/
?>
<!-- modal -->
<div id="modalContacto" class="modal ">
  <div class="modal-content mx-4 !max-w-[500px] bg-red-500">
    <span class="close-modal absolute right-4 cursor-pointer text-[40px]" data-modal="modalContacto">&times;</span>
    <div class="bg-white max-w-[550px] h-[620px] flex flex-col gap-6 justify-center items-center px-16 py-10">
      <div class=" w-full">
        <h3 class="text-[30px] font-principal mb-6 text-black">
          <?php echo get_field('mc_titulo') ?: 'Deseo ser contactado'; ?>
        </h3>
        <div class="flex flex-col gap-7 min-w-full justify-center items-center font-secundaria">
          <div class="group  w-full">
            <input required="true" class="main-input" type="text">
            <span class="highlight-span"></span>
            <label class="lebal-input-text">
              <?php echo get_field('mc_label_nombre') ?: 'Nombres y Apellidos*'; ?>
            </label>
          </div>

          <div class="group  w-full">
            <input required="true" class="main-input" type="text">
            <span class="highlight-span"></span>
            <label class="lebal-input-text">
              <?php echo get_field('mc_label_dni') ?: 'Dni*'; ?>
            </label>
          </div>

          <div class="group  w-full">
            <input required="true" class="main-input" type="text">
            <span class="highlight-span"></span>
            <label class="lebal-input-text">
              <?php echo get_field('mc_label_telefono') ?: 'Ingresa tu número* ej.(51)900888999'; ?>
            </label>
          </div>

          <div class="group  w-full flex flex-col">
            <label class=" text-start  w-full text-[#5E5E5E]">
              <?php echo get_field('mc_label_fecha') ?: 'Fecha'; ?>
            </label>
            <input required="true" class="main-input " type="date">
            <span class="highlight-span"></span>
          </div>

          <div class="custom-select-oficial w-full" >
            <select>
              <option value="0">Selecciona una franja horaria*</option>
              <?php if (have_rows('mc_franjas')): ?>
                <?php while (have_rows('mc_franjas')): the_row(); ?>
                  <option value="<?php echo get_sub_field('franja_texto'); ?>"><?php echo get_sub_field('franja_texto'); ?></option>
                <?php endwhile; ?>
              <?php else: ?>
                <option value="1">08:00 - 10:00</option>
                <option value="2">10:00 - 12:00</option>
              <?php endif; ?>
            </select>
          </div>

          <button type="button" class="btn-bluehouse mt-10">
            <?php echo get_field('mc_btn_texto') ?: 'Agendar'; ?>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
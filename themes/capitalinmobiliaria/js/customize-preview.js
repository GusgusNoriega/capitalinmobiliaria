(function (api) {
  const setVar = (name, val, fallback) => {
    document.documentElement.style.setProperty(name, val || fallback);
  };

  api('color_principal', value => {
    value.bind(v => setVar('--color-principal', v, '#ff6600'));
  });

  api('btn_bg', value => {
    value.bind(v => setVar('--btn-bg', v, '#ff6600'));
  });

  api('btn_text', value => {
    value.bind(v => setVar('--btn-text', v, '#ffffff'));
  });

  api('btn_bg_hover', value => {
    value.bind(v => setVar('--btn-bg-hover', v, '#e05500'));
  });

  api('bg_tabs', value => {
    value.bind(v => setVar('--bg-tabs', v, '#EAF4FF'));
  });

  // Tipografía
  api('fuente_principal', value => {
    value.bind(v => setVar('--font-principal', `'${v}', sans-serif`, "'Philosopher', sans-serif"));
  });

  api('fuente_secundaria', value => {
    value.bind(v => setVar('--font-secundaria', `'${v}', sans-serif`, "'Inter', sans-serif"));
  });

  api('fuente_adicional', value => {
    value.bind(v => setVar('--font-adicional', `'${v}', sans-serif`, "'Poppins', sans-serif"));
  });

  api('tamano_h1', value => {
    value.bind(v => setVar('--size-h1', `${v}px`, '48px'));
  });

  api('tamano_h2', value => {
    value.bind(v => setVar('--size-h2', `${v}px`, '40px'));
  });

  api('tamano_h3', value => {
    value.bind(v => setVar('--size-h3', `${v}px`, '32px'));
  });

  api('tamano_h4', value => {
    value.bind(v => setVar('--size-h4', `${v}px`, '24px'));
  });

  api('tamano_h5', value => {
    value.bind(v => setVar('--size-h5', `${v}px`, '20px'));
  });

  api('tamano_h6', value => {
    value.bind(v => setVar('--size-h6', `${v}px`, '16px'));
  });

  api('tamano_p', value => {
    value.bind(v => setVar('--size-p', `${v}px`, '16px'));
  });

})(wp.customize);

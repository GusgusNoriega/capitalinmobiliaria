<?php
/**
 * Manejo del formulario de contacto de propiedades
 */
add_action('template_redirect', function () {
  // Solo procesar si viene nuestro formulario y el nonce es válido
  if (
    !empty($_POST['capitali_action']) &&
    $_POST['capitali_action'] === 'send_form' &&
    isset($_POST['capitali_form_nonce']) &&
    wp_verify_nonce($_POST['capitali_form_nonce'], 'capitali_form')
  ) {
    // Sanitizar datos
    $nombre    = isset($_POST['nombre']) ? sanitize_text_field($_POST['nombre']) : '';
    $email     = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $telefono  = isset($_POST['telefono']) ? sanitize_text_field($_POST['telefono']) : '';
    $dni       = isset($_POST['dni']) ? sanitize_text_field($_POST['dni']) : '';
    $mensaje   = isset($_POST['message']) ? wp_strip_all_tags($_POST['message']) : '';
    $prop_tit  = isset($_POST['propiedad_titulo']) ? sanitize_text_field($_POST['propiedad_titulo']) : '';
    $prop_link = isset($_POST['propiedad_enlace']) ? esc_url_raw($_POST['propiedad_enlace']) : '';
    // URL de origen (página desde donde se envía el formulario)
    $origen_url = !empty($_POST['form_origin'])
      ? esc_url_raw($_POST['form_origin'])
      : ( wp_get_referer() ? esc_url_raw(wp_get_referer()) : home_url('/') );

    // Checkboxes
    $acepta_terminos = !empty($_POST['acepta_terminos']) ? 'Sí' : 'No';
    $acepta_marketing = !empty($_POST['acepta_marketing']) ? 'Sí' : 'No';

    // Validaciones básicas
    $errores = [];
    if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
    if (!is_email($email)) $errores[] = 'El email no es válido.';
    if ($acepta_terminos !== 'Sí') $errores[] = 'Debes aceptar los términos y condiciones.';

    // Redirección base (volver a la misma página)
    $redirect_to = $origen_url ?: home_url('/');

    if (!empty($errores)) {
      wp_safe_redirect(add_query_arg(['form' => 'error', 'msg' => urlencode(implode(' ', $errores))], $redirect_to));
      exit;
    }

    // Construir el correo (HTML)
    $to = 'capitalinmobiliaria.21@gmail.com';
    $subject = 'Nueva consulta desde la web';
    $body  = '<h2>Nuevo formulario recibido</h2>';
    $body .= '<table cellspacing="0" cellpadding="6" border="1" style="border-collapse:collapse">';
    $body .= '<tr><td><strong>Nombre</strong></td><td>' . esc_html($nombre) . '</td></tr>';
    $body .= '<tr><td><strong>Email</strong></td><td>' . esc_html($email) . '</td></tr>';
    $body .= '<tr><td><strong>Teléfono</strong></td><td>' . esc_html($telefono) . '</td></tr>';
    $body .= '<tr><td><strong>DNI</strong></td><td>' . esc_html($dni) . '</td></tr>';
    $body .= '<tr><td><strong>Mensaje</strong></td><td>' . nl2br(esc_html($mensaje)) . '</td></tr>';
    $body .= '<tr><td><strong>Propiedad</strong></td><td>' . esc_html($prop_tit) . '</td></tr>';
    $body .= '<tr><td><strong>Enlace de la propiedad</strong></td><td><a href="' . esc_url($prop_link) . '">' . esc_html($prop_link) . '</a></td></tr>';
    $body .= '<tr><td><strong>URL de origen</strong></td><td><a href="' . esc_url($origen_url) . '">' . esc_html($origen_url) . '</a></td></tr>';
    $body .= '<tr><td><strong>Acepta Términos</strong></td><td>' . esc_html($acepta_terminos) . '</td></tr>';
    $body .= '<tr><td><strong>Acepta Marketing</strong></td><td>' . esc_html($acepta_marketing) . '</td></tr>';
    $body .= '</table>';

    $headers = ['Content-Type: text/html; charset=UTF-8'];
    if ($email) {
      $headers[] = 'Reply-To: ' . $nombre . ' <' . $email . '>';
    }

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
      wp_safe_redirect(add_query_arg(['form' => 'ok'], $redirect_to));
    } else {
      wp_safe_redirect(add_query_arg(['form' => 'error', 'msg' => urlencode('No se pudo enviar el correo. Inténtalo de nuevo.')], $redirect_to));
    }
    exit;
  }
});
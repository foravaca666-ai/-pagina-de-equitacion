<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Recopilar los datos del formulario
  $name = $_POST["name"];
  $email = $_POST["email"];
  $message = $_POST["message"];

  // 2. Validar los datos (opcional, pero recomendado)
  if (empty($name) || empty($email) || empty($message)) {
    echo "<p style='color: red;'>Por favor, completa todos los campos del formulario.</p>";
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<p style='color: red;'>Por favor, introduce una dirección de correo electrónico válida.</p>";
    exit;
  }

  // 3. Configurar los datos del correo electrónico
  $to = "foravaca@hotmail.com"; // Reemplaza con tu dirección de correo electrónico
  $subject = "Nuevo mensaje del formulario de contacto";
  $body = "Nombre: " . $name . "\n";
  $body .= "Email: " . $email . "\n";
  $body .= "Mensaje: " . $message;

  $headers = "From: " . $email . "\r\n";
  $headers .= "Reply-To: " . $email . "\r\n";

  // 4. Enviar el correo electrónico
  if (mail($to, $subject, $body, $headers)) {
    // 5. Mostrar un mensaje de éxito
    echo "<p style='color: green;'>Mensaje enviado correctamente. ¡Gracias!</p>";
  } else {
    // 6. Mostrar un mensaje de error
    echo "<p style='color: red;'>Error al enviar el mensaje. Por favor, inténtalo de nuevo más tarde.</p>";
  }
} else {
  // Si alguien intenta acceder al archivo directamente
  echo "<p style='color: red;'>Acceso no permitido.</p>";
}
?>
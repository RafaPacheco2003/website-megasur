<?php

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los valores enviados del formulario
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];
    //$captcha = $_POST['captcha'];

    // Validar el captcha
    // Aquí deberías agregar la lógica para validar el captcha ingresado por el usuario

    // Procesar los datos del formulario
    // Aquí puedes realizar cualquier operación que necesites con los datos del formulario, como enviar un correo electrónico, guardarlos en una base de datos, etc.

    // Ejemplo de envío de correo electrónico usando la función mail() de PHP
    //$destinatario = 'luarmkt.merida@gmail.com';
    $destinatario = 'angelpanti@gmegasur.com.mx';

    $email_bcc = 'megasursistemas456@gmail.com';

    $asunto_email = 'Nuevo mensaje de formulario de contacto';
    $cuerpo_email = "Nombre: $nombre\nTeléfono: $telefono\nEmail: $email\nAsunto: $asunto\nMensaje: $mensaje";




    $headers = 'From: '.$email."\r\n".
    'Reply-To: '.$email."\r\n" .
    'Bcc: '.$email_bcc."\r\n" .
    'X-Mailer: PHP/' . phpversion();


    if (mail($destinatario, $asunto_email, $cuerpo_email, $headers)) {
        // El correo se envió exitosamente
        echo 'Gracias por enviar el formulario. Nos pondremos en contacto contigo pronto.';
        header('Location: https://megasur.com.mx/contacto_gracias.html');
    } else {
        // Hubo un error al enviar el correo
        echo 'Lo sentimos, ha ocurrido un error al enviar el formulario. Por favor, intenta nuevamente.';
        header('Location: https://megasur.com.mx/contacto.html');
    }
} else {
    // Redireccionar si se intenta acceder directamente a procesar_formulario.php sin enviar el formulario
    header('Location: https://megasur.com.mx/contacto.html');
    exit();
}

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

<title>Formulario</title>

</head>

<body>
<?php

$Nombre = $_POST['nombre'];
$Email = $_POST['email'];
$Telefono = $_POST['telefono'];
$archivo = $_FILES['adjunto'];

if ($Nombre=='' || $Email=='' || $Telefono=='') {

    echo "<script>alert('Los campos marcados con * son obligatorios');location.href ='https://luarmarketing.com.mx/megasur/aplica-al-puesto.php/';</script>";

} else {


    require 'PHPMailer2/class.phpmailer.php';
    require 'PHPMailer2/class.smtp.php'; //incluimos la clase para envíos por SMTP
    $mail = new PHPMailer();

    $mail->From     = $Email;
    $mail->FromName = $Nombre;
    $mail->AddAddress("angelpanti@gmegasur.com.mx");
    $mail->AddCC("megasursistemas456@gmail.com");
    $mail->AddCC("");// Dirección a la que llegaran los mensajes.

    // Aquí van los datos que apareceran en el correo que reciba

    $mail->WordWrap = 50;
    $mail->IsHTML(true);
    $mail->Subject  =  "Bolsa de Trabajo";
    $mail->Body     =  "Nombre: $Nombre \n<br />".
    "Email: $Email \n<br />".
    "Teléfono: $Telefono \n<br />";
    $mail->AddAttachment($archivo['tmp_name'], $archivo['name'], "base64");



    // Datos del servidor SMTP

    $mail->IsSMTP();
    $mail->Host = 'mxa.web-hostingmx.com';   /*Servidor SMTP*/
    $mail->SMTPSecure = 'ssl';   /*Protocolo SSL o TLS*/
    $mail->Port = 465;   /*Puerto de conexión al servidor SMTP*/
    $mail->SMTPAuth = true;   /*Para habilitar o deshabilitar la autenticación*/
    $mail->Username = 'info@gmegasur.com.mx';   /*Usuario, normalmente el correo electrónico*/
    $mail->Password = 'megasurdw9';   /*Tu contraseña*/
    $mail->From = 'info@gmegasur.com.mx';   /*Correo electrónico que estamos autenticando*/
    $mail->FromName = 'Formulario de Contacto';   /*Puedes poner tu nombre, el de tu empresa, nombre de tu web, etc.*/
    $mail->CharSet = 'UTF-8';   /*Codificación del mensaje*/


    if ($mail->Send()) {
        echo "<script>alert('Formulario enviado exitosamente, le responderemos lo más pronto posible.');location.href ='https://luarmarketing.com.mx/megasur/contacto_gracias.html';</script>";
    } else {
        echo "<script>alert('Error al enviar el formulario');location.href ='javascript:history.back()';</script>";
    }

}

?>
</body>
</html>
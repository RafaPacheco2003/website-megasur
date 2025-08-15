<?php


// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los valores enviados del formulario

    // require_once('PHPMailer/config.php');



    if (! $_POST
    || trim($_POST['nombre'])   === ''
    || trim($_POST['telefono'])     === ''
    || trim($_POST['email'])     === ''
    || trim($_POST['direccion']) === ''
    || trim($_POST['empresa']) === ''
    || trim($_POST['rfc']) === ''
    ) {
        header("Location: https://luarmarketing.com.mx/megasur/beneficios-solicitud.php/");
    } else {

        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $email = $_POST['email'];
        $direccion = $_POST['direccion'];
        $empresa = $_POST['empresa'];
        $rfc = $_POST['rfc'];

        //$captcha = $_POST['captcha'];




    }


    require_once('PHPMailer/PHPMailerAutoload.php');


    $mail = new PHPMailer();

    //$mail->SMTPDebug    = 3;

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

    $mail->ClearAllRecipients();

    $mail->AddAddress("angelpanti@gmegasur.com.mx");
    $mail->AddCC("");
    $mail->AddCC("");

    $mail->IsHTML(true);  //podemos activar o desactivar HTML en mensaje
    $mail->Subject = 'Solicitud de Monedero';

    $msg = "<h2>Nombre del Contacto : ". $nombre ."</h2>
<p>Telefono: " . $telefono . "</p>
<p>email: " . $email . "</p>
<p>Direccion: " . $direccion . "</p>
<p>Empresa: " . $empresa . "</p>
<p>RFC: " . $rfc . "</p>
";

    $mail->Body    = $msg;

    if ($mail->Send()) {
        echo "<script>alert('Formulario Enviado');location.href ='https://luarmarketing.com.mx/megasur/contacto_gracias.html';</script>";
    } else {
        echo "<script>alert('Error al enviar el formulario');location.href ='javascript:history.back()';</script>";
    }

    //$mail->Send();
}

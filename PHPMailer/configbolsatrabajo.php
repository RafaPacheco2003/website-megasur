<?php


// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los valores enviados del formulario

    // require_once('PHPMailer/config.php');



    if (! $_POST
    || trim($_POST['nombre'])   === ''
    || trim($_POST['telefono'])     === ''
    || trim($_POST['email'])     === ''
    || trim($_POST['adjunto'])     === ''

    ) {
        header("Location: https://luarmarketing.com.mx/megasur/aplica-al-puesto.php");
    } else {

        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $email = $_POST['email'];
        $file = $_FILES['adjunto'];




        //$captcha = $_POST['captcha'];




    }


    require_once('PHPMailer/PHPMailerAutoload.php');


    $mail = new PHPMailer();

    //$mail->SMTPDebug    = 3;

    $mail->IsSMTP();
    $mail->Host = 'mail.bitcardstore.mx';   /*Servidor SMTP*/
    $mail->SMTPSecure = 'tls';   /*Protocolo SSL o TLS*/
    $mail->Port = 587;   /*Puerto de conexión al servidor SMTP*/
    $mail->SMTPAuth = true;   /*Para habilitar o deshabilitar la autenticación*/
    $mail->Username = 'no-reply@bitcardstore.mx';   /*Usuario, normalmente el correo electrónico*/
    $mail->Password = 'N0r3pl12020@';   /*Tu contraseña*/
    $mail->From = 'no-reply@bitcardstore.mx';   /*Correo electrónico que estamos autenticando*/
    $mail->FromName = 'Formulario Bolsa Trabajo';   /*Puedes poner tu nombre, el de tu empresa, nombre de tu web, etc.*/
    $mail->CharSet = 'UTF-8';   /*Codificación del mensaje*/

    $mail->ClearAllRecipients();

    $mail->AddAddress("marioneto82@hotmail.com");
    $mail->AddCC("marioneto82@gmail.com");
    $mail->AddCC("mario.boeta@binarypixeltechnologies.com.mx");

    $mail->IsHTML(true);  //podemos activar o desactivar HTML en mensaje
    $mail->Subject = 'Solicitud de Empleo';

    $msg = "<h2>Nombre del Contacto : ". $nombre ."</h2>
<p>Telefono: " . $telefono . "</p>
<p>email: " . $email . "</p>

";

    $mail->Body    = $msg;

    if (isset($_FILES['adjunto'])) {

        //get file details we need
        $file_tmp_name    = $_FILES['adjunto']['tmp_name'];
        $file_name        = $_FILES['adjunto']['name'];
        $file_size        = $_FILES['adjunto']['size'];
        $file_type        = $_FILES['adjunto']['type'];
        $file_error       = $_FILES['adjunto']['error'];

        //verifica que el archivo sea un pdf o docx de no más de 2mb
        if (($file_size < 9097153) && (($file_type == 'application/pdf') || ($file_type == 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'))) {

            $mail->addAttachment($file_tmp_name, $file_name);

        } else {

            $output = json_encode(array('type'=>'error', 'text' => 'Error: Sólo se permiten archivos en formato pdf/docx con un tamaño máximo de 2mb'));
            die($output);

        }
    }



    if ($mail->Send()) {
        echo "<script>alert('Formulario Enviado');location.href ='https://luarmarketing.com.mx/megasur/contacto_gracias.html';</script>";
    } else {
        echo "<script>alert('Error al enviar el formulario');location.href ='javascript:history.back()';</script>";
    }

    //$mail->Send();
}

<?php
session_start();
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['enviar'])){
    $correo_cliente = $_POST['correo'];   // correo del cliente
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'leoneldiaz8620@gmail.com'; // tu correo
        $mail->Password   = 'mzrfkkorwdjldicj';         // tu App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('leoneldiaz8620@gmail.com', 'Pollos El Rey');
        $mail->addAddress('leoneldiaz8620@gmail.com');  // aquí va tu correo personal
        $mail->addReplyTo($correo_cliente, 'Cliente');  // para responder directamente al cliente

        $mail->isHTML(true);
        $mail->Subject = "Mensaje de cliente: $asunto";
        $mail->Body    = "
            <strong>Correo del cliente:</strong> $correo_cliente<br>
            <strong>Mensaje:</strong><br>$mensaje
        ";

        $mail->send();

        $_SESSION['mensaje'] = "Mensaje enviado correctamente. ¡Gracias por contactarnos!";
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Error al enviar mensaje: {$mail->ErrorInfo}";
    }

    header("Location: index.php#contacto");
    exit;
}
?>

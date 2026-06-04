<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarCorreoRecuperacion($email, $resetLink) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'antonort733@gmail.com';         // 👉 TU CORREO GMAIL
        $mail->Password   = 'yfwj ocbt lrqb xzuu';  // 👉 TU CONTRASEÑA O CLAVE DE APLICACIÓN
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Remitente y destinatario
        $mail->setFrom('antonort733@gmail.com', 'DreamConnect');
        $mail->addAddress($email);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = 'Recuperar contraseña - DreamConnect';
        $mail->Body    = "Hola,<br><br>Haz clic en el siguiente enlace para restablecer tu contraseña:<br><a href='$resetLink'>$resetLink</a><br><br>Si no solicitaste este cambio, ignora este mensaje.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

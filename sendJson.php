<?php
// Encabezados para CORS y JSON
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
/**
 * Envío de formulario con PHPMailer + botón regresar
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargamos Composer autoload para usar PHPMailer
require 'vendor/autoload.php';

// Validamos que los datos llegaron vía POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tomamos los datos del formulario enviados por POST
    // htmlspecialchars convierte caracteres especiales en entidades HTML, evitando scripts maliciosos
    $name    = htmlspecialchars($_POST['name'] ?? '');      // Si 'name' no viene, usamos cadena vacía
    $email   = htmlspecialchars($_POST['email'] ?? '');     // Igual para el correo
    $message = htmlspecialchars($_POST['message'] ?? '');   // Igual para el mensaje

    // Verificar que los campos no estén vacíos
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success'=>false,'error'=>'todos los parametros son necesarios']);
        exit();
    }

    // ==============================
    // Configuración SMTP
    // ==============================
    $mailHost     = 'smtp.gmail.com';
    $mailUsername = '25droa13@gmail.com';   // Usuario
    $mailPassword = 'biag uwai thpz yriw';  // Pass de aplicación
    $mailPort     = /*465;*/587;

    $mail = new PHPMailer(true);

    try {
        // -------------------------------
        // Configuración del servidor SMTP
        // -------------------------------
        $mail->isSMTP();
        $mail->CharSet    = 'utf-8';
        $mail->Host       = $mailHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailUsername;
        $mail->Password   = $mailPassword;
        $mail->SMTPSecure = /*PHPMailer::ENCRYPTION_SMTPS;*/PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $mailPort;

        // -------------------------------
        // Remitente y destinatario
        // -------------------------------
        // Usamos nuestro correo como remitente para evitar spam
        $mail->setFrom($mailUsername, 'Correo de recuperacion de contraseña');

        // Destinatario (tú mismo) lo normal es que un usuario llene el formulario y te llega a ti el correo
        //$mail->addAddress($mailUsername, 'Admin'); //por eso hay que invertirlo ya que lo necesito para recuperar contraseñas
        $mail->addAddress($email, $name);// la cambiamos por esto.
        // Reply-To: el correo del visitante
        // Así si respondes el correo, va directo al usuario
        //$mail->addReplyTo($email, $name);// tambien hay que cambiarlo
        $mail->addReplyTo($mailUsername, 'Servidor de Jacea');
        // -------------------------------
        // Contenido del correo
        // -------------------------------
        $mail->isHTML(true); // Permitimos HTML
        $mail->Subject = 'Solicitaste recuperar tu contraseña?';

        // Cuerpo en HTML
        $mail->Body    = /*"
            <h3>Has recibido un nuevo mensaje:</h3>
            <p><strong>Nombre:</strong> {$name}</p>
            <p><strong>Correo:</strong> {$email}</p>
            <p><strong>Mensaje:</strong><br>{$message}</p>
        ";*///cambiamos esto por:
        "
            <h3>Solicitaste recuperar tu contraseña?</h3>
            <p><strong>Nombre:</strong> {$name}</p>
            <p><strong>Correo:</strong> {$email}</p>
            <p><strong>Mensaje:</strong><br>{$message}</p>
        ";

        // Cuerpo en texto plano (para clientes que no soportan HTML)
        $mail->AltBody = "Nombre: {$name}\nCorreo: {$email}\nMensaje: {$message}";

        // -------------------------------
        // Enviar correo
        // -------------------------------
        $mail->send();

        echo json_encode(['success'=>true,'resultado'=>'correo enviado corectamente']);
    } catch (Exception $e) {
        echo json_encode(['success'=>false,'error'=> $mail->ErrorInfo ?? 'error 0.97']);
    }
} else {
    // Si alguien intenta acceder directamente por GET
    echo json_encode(['success'=>false,'error'=>'Metodo no permitido']);
}
?>
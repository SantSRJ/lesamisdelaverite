<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$interes = isset($_POST['interes']) ? trim($_POST['interes']) : '';
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

if (empty($nombre) || empty($email) || empty($mensaje)) {
    echo json_encode(['success' => false, 'message' => 'Campos requeridos vacíos']);
    exit;
}

// Datos de conexión SMTP de Hostinger
$smtp_host = 'smtp.hostinger.com'; // O el que te dio Hostinger
$smtp_port = 587; // O 465
$smtp_user = 'info@lesamisdelaverite74.com';
$smtp_pass = 'Spartacus16/10/2025'; // IMPORTANTE: Coloca aquí tu contraseña del email

// Crear el mensaje
$to = "info@lesamisdelaverite74.com";
$subject = "Nuevo mensaje de contacto de " . $nombre;

$body = "NUEVO MENSAJE DE CONTACTO\n\n";
$body .= "Nombre: " . $nombre . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Teléfono: " . $telefono . "\n";
$body .= "Interés: " . $interes . "\n";
$body .= "\n---MENSAJE---\n\n";
$body .= $mensaje;

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "From: " . $email . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

// Intentar enviar
if (@mail($to, $subject, $body, $headers)) {
    echo json_encode(['success' => true, 'message' => 'Mensaje enviado correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al enviar el email']);
}
?>


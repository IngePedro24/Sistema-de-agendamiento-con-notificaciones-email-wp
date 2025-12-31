<?php
require __DIR__ . '/helpers/mailer.php';

$ok = enviarCorreo(
    ['gerencia1.genesis@gmail.com'], // envíate a ti mismo
    '🚀 Prueba Gmail SMTP - Sistema de Agendamiento',
    '<h3>✅ Si ves este correo, el envío funciona</h3><p>Enviado desde PHP + PHPMailer</p>'
);

echo $ok ? "Correo enviado correctamente" : "Error al enviar";

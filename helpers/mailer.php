<?php
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';

function enviarCorreo(array $toEmails, string $subject, string $htmlBody, string $altBody = ''): bool {
    if (empty($toEmails)) return true;

    $cfg = require __DIR__ . '/email.php';

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $cfg['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $cfg['username'];
        $mail->Password = $cfg['password'];
        $mail->Port = (int)$cfg['port'];

        if (($cfg['secure'] ?? '') === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif (($cfg['secure'] ?? '') === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }

        $mail->CharSet = 'UTF-8';
        $mail->setFrom($cfg['from_email'], $cfg['from_name']);
        $mail->isHTML(true);

        foreach ($toEmails as $email) {
            $mail->addAddress($email);
        }

        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);

        return $mail->send();
    } catch (Throwable $e) {
        error_log("Error enviando correo: " . $e->getMessage());
        return false;
    }
}

function correosPorRoles(PDO $conexion, array $roles): array {
    if (empty($roles)) return [];

    $placeholders = implode(',', array_fill(0, count($roles), '?'));

    $sql = "
        SELECT DISTINCT correo
        FROM usuario
        WHERE id_rol IN ($placeholders)
          AND correo IS NOT NULL
          AND correo <> ''
    ";
    $stmt = $conexion->prepare($sql);
    $stmt->execute($roles);
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'correo');
}

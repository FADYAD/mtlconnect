<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Générer un code de réinitialisation aléatoire
    $resetCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

    // Créer une nouvelle instance de PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Remplacez par votre serveur SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'alouyvanjude@gmail.com'; // Remplacez par votre adresse e-mail SMTP
        $mail->Password = '15012844Da0544747240Da'; // Remplacez par votre mot de passe SMTP
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destinataire
        $mail->setFrom('no-reply@example.com', 'No Reply');
        $mail->addAddress($email);

        // Contenu de l'e-mail
        $mail->isHTML(false);
        $mail->Subject = 'Code de réinitialisation de mot de passe';
        $mail->Body = "Votre code de réinitialisation de mot de passe est : $resetCode";

        $mail->send();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi de l\'e-mail: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>

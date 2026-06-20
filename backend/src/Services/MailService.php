<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Service de notification par e-mail (F2 / F3)
 * Conforme à la feuille de route technique - Utilise PHPMailer
 */
class MailService
{
    /**
     * Configuration SMTP centralisée
     */
    private function createMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);

        // Paramètres issus du fichier .env
        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'] ?? 'localhost';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['MAIL_USER'] ?? '';
        $mail->Password   = $_ENV['MAIL_PASS'] ?? '';
        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'] ?? PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $_ENV['MAIL_PORT'] ?? 587;
        
        $mail->CharSet    = 'UTF-8'; // Crucial pour les accents (Congo, Diplôme, Réussite)

        // Identité de l'expéditeur conforme au projet
        $mail->setFrom(
            $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@e-dec.cg', 
            $_ENV['MAIL_FROM_NAME'] ?? 'E-DEC Congo Official'
        );

        return $mail;
    }

    /**
     * Notification de mise à jour de statut (F2 / F3)
     * 
     * @param string $email Email du destinataire (Table 4.1)
     * @param string $nom Nom du candidat (Table 4.2)
     * @param string $statut Nouveau statut (Table 4.5)
     * @param string $typeDoc Type de document (attestation_reussite, diplome_original...)
     * @param string|null $motif Motif du rejet éventuel (Table 4.5)
     */
    public function sendStatusUpdate(string $email, string $nom, string $statut, string $typeDoc, ?string $motif = null): bool
    {
        try {
            $mail = $this->createMailer();
            $mail->addAddress($email, $nom);
            $mail->isHTML(true);

            // Formatage du nom du document pour l'affichage
            $docLabel = str_replace('_', ' ', ucfirst($typeDoc));
            $mail->Subject = "E-DEC : Mise à jour de votre demande de $docLabel";

            // Template HTML professionnel
            $body = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #004d00; padding: 20px; max-width: 600px;'>
                    <h2 style='color: #004d00; border-bottom: 2px solid #004d00;'>E-DEC CONGO</h2>
                    <p>Bonjour <strong>$nom</strong>,</p>
                    <p>Le statut de votre demande de <strong>$docLabel</strong> a été mis à jour par la Direction des Examens et Concours.</p>
                    
                    <div style='background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <p style='margin: 0;'>Nouveau statut : <strong style='color: #a37a00;'>" . strtoupper($statut) . "</strong></p>
                    </div>
            ";

            // Logique de contenu selon le statut (F2 / F3)
            if ($statut === 'validé') {
                $body .= "<p style='color: #004d00;'><strong>Félicitations !</strong> Votre document est désormais disponible. Vous pouvez le télécharger sur votre portail ou vérifier son authenticité via le QR Code officiel.</p>";
            } elseif ($statut === 'rejeté' && !empty($motif)) {
                $body .= "<p style='color: #cc0000;'><strong>Motif du rejet :</strong> $motif</p>
                          <p>Nous vous invitons à soumettre une nouvelle demande en tenant compte de ces remarques.</p>";
            } else {
                $body .= "<p>Votre dossier est actuellement en cours d'instruction par nos services.</p>";
            }

            $body .= "
                    <br>
                    <p>Cordialement,<br><strong>L'équipe E-DEC</strong><br>Modernisation du Service Public</p>
                    <p style='font-size: 8pt; color: #999; margin-top: 30px; border-top: 1px solid #eee;'>
                        Ceci est un message automatique. Merci de ne pas y répondre.
                    </p>
                </div>
            ";

            $mail->Body = $body;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Erreur PHPMailer F2/F3 : " . $e->getMessage());
            return false;
        }
    }
}
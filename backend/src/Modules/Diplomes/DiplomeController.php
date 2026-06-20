<?php

namespace App\Modules\Diplomes;

use App\core\Request;
use App\core\Response;
use App\Services\PdfService;
use App\Services\QrCodeService;
use App\Services\MailService;

class DiplomeController
{
    private DiplomeService $service;

    public function __construct()
    {
        $this->service = new DiplomeService();
    }

    /**
     * GET /diplomes/{id}/pdf
     * Télécharger le PDF du diplôme signé (Candidat)
     */
    public function download(string $id, Response $response, array $user): void
    {
        // On récupère le chemin du fichier via le service
        $diplome = $this->service->getByIdForUser($id, $user['id']);

        if (!$diplome) {
            $response->error("Diplôme introuvable ou vous n'avez pas l'autorisation d'y accéder.", 403);
            return;
        }

        $filePath = __DIR__ . '/../../..' . $diplome['pdf_url'];

        if (!file_exists($filePath)) {
            $response->error("Le fichier physique du diplôme est introuvable sur le serveur.", 404);
            return;
        }

        // Envoi du fichier pour téléchargement
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Diplome_' . $diplome['code_candidat'] . '.pdf"');
        readfile($filePath);
        exit;
    }

    /**
     * GET /verify/{token}
     * Vérifier l'authenticité d'un diplôme via son token QR (Public)
     */
    public function verify(string $token, Response $response): void
    {
        $data = $this->service->getByToken($token);

        if (!$data) {
            $response->error("Jeton de vérification invalide ou diplôme inexistant.", 404);
            return;
        }

        if (!(bool)$data['valide']) {
            $response->error("Ce diplôme a été révoqué par l'administration.", 403, [
                'code_candidat' => $data['code_candidat'],
                'date_emission' => $data['date_emission']
            ]);
            return;
        }

        $response->success($data, "Authenticité confirmée : ce diplôme est officiel.");
    }

    /**
     * POST /diplomes/generer/{demande_id}
     * Générer le diplôme PDF + QR code pour une demande validée (Admin)
     */
    public function generate(string $demandeId, Request $request, Response $response): void
    {
        try {
            // 1. Récupération des données métiers
            $data = $this->service->getCompleteDataForDiploma($demandeId);

            if (!$data) {
                $response->error("Données de la demande introuvables.", 404);
                return;
            }

            // 2. Génération du QR Code (Base64)
            $qrService = new QrCodeService();
            $qrBase64 = $qrService->generateBase64($data['token_qr']);

            // 3. Génération du PDF binaire via TCPDF
            $pdfService = new PdfService();
            $pdfBinary = $pdfService->generateDiploma($data, $qrBase64);

            // 4. Sauvegarde physique (storage/diplomes/)
            $filename = "diplome_" . $data['code_candidat'] . "_" . time() . ".pdf";
            $pdfPath = $pdfService->save($pdfBinary, $filename);

            // 5. Mise à jour BDD (Hash SHA-256 + Statut Validé) - Règle 5.2
            $this->service->finalizeDiplome($demandeId, $pdfBinary, $pdfPath);

            // 6. Notification Mail (PHPMailer)
            $mailService = new MailService();
            $mailService->sendStatusUpdate($data['email'], $data['prenom'], $data['examen_nom'], 'validé');

            $response->success([
                'pdf_url' => $pdfPath,
                'token_qr' => $data['token_qr']
            ], "Diplôme généré avec succès et notifié par e-mail.");

        } catch (\Exception $e) {
            error_log("Erreur F3 : " . $e->getMessage());
            $response->error("Échec de la génération : " . $e->getMessage(), 500);
        }
    }
}
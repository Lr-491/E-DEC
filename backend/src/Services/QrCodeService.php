<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Exception;

/**
 * Service de génération de QR Code pour la vérification des diplômes (F3)
 * Basé sur les UUID v4 générés par PostgreSQL (Règle 5.2)
 */
class QrCodeService
{
    /**
     * Construit l'URL de vérification publique
     */
    public function getVerificationUrl(string $token): string
    {
        // Nettoyage de l'URL de base pour éviter les doubles slashes
        $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/');
        
        // Conforme à l'endpoint défini dans la section 3.4 de la feuille de route
        return $baseUrl . "/verify/" . $token;
    }

    /**
     * Génère une image QR Code en Base64 pour inclusion dans le PDF
     * 
     * @param string $token Le token_qr (UUID) stocké en base de données
     * @return string Data URI (image/png;base64,...)
     * @throws Exception
     */
    public function generateBase64(string $token): string
    {
        try {
            $url = $this->getVerificationUrl($token);

            $result = Builder::create()
                ->writer(new PngWriter())
                ->writerOptions([])
                ->data($url)
                ->encoding(new Encoding('UTF-8'))
                // Niveau HIGH : crucial car un diplôme papier peut être corné ou taché
                ->errorCorrectionLevel(ErrorCorrectionLevel::High)
                ->size(250)
                ->margin(10)
                ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
                ->build();

            return $result->getDataUri();
            
        } catch (Exception $e) {
            error_log("Erreur de génération QR Code : " . $e->getMessage());
            throw new Exception("Impossible de générer le code de vérification sécurisé.");
        }
    }
}
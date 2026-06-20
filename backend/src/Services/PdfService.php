<?php

namespace App\Services;

// Utilisation de la bibliothèque TCPDF installée via Composer
use TCPDF;
use Exception;

/**
 * Service de génération des documents officiels (F3)
 * Conforme à la règle de sécurité 5.2 (Hachage)
 */
class PdfService
{
    /**
     * Génère le document binaire du diplôme
     * 
     * @param array $data Informations issues des tables candidats, examens et resultats
     * @param string $qrCodeBase64 Image QR Code générée par QrCodeService
     * @return string Contenu binaire du PDF (pour calcul du Hash SHA-256)
     */
    public function generateDiploma(array $data, string $qrCodeBase64): string
    {
        // 1. Initialisation (Portrait, Millimètres, A4)
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // 2. Métadonnées officielles (Utile pour la légalisation numérique)
        $pdf->SetCreator('E-DEC CONGO');
        $pdf->SetAuthor('Direction des Examens et Concours');
        $pdf->SetTitle('Diplôme National - ' . ($data['code_candidat'] ?? 'Numérique'));
        $pdf->SetKeywords('E-DEC, Congo, Diplôme, Officiel, DEC');

        // 3. Mise en page (Suppression des bordures par défaut)
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->AddPage();

        // 4. Template HTML (Conforme au standing d'un service public moderne)
        $html = "
        <div style=\"border: 4px solid #004d00; padding: 25px; text-align: center; color: #333;\">
            <br><br>
            <h1 style=\"color: #004d00; font-size: 22pt; margin-bottom: 0;\">RÉPUBLIQUE DU CONGO</h1>
            <p style=\"font-size: 9pt; margin-top: 0;\"><i>Unité - Travail - Progrès</i></p>
            <p style=\"font-size: 10pt;\">__________________________________________________</p>
            
            <br><br>
            <h2 style=\"font-size: 16pt; margin-bottom: 5px;\">MINISTÈRE DE L'ENSEIGNEMENT TECHNIQUE</h2>
            <h2 style=\"font-size: 18pt; margin-top: 0;\">DIPLÔME NATIONAL DU</h2>
            <h1 style=\"color: #a37a00; font-size: 22pt;\">" . strtoupper($data['examen_nom'] ?? 'EXAMEN NATIONAL') . "</h1>
            
            <br><br>
            <p style=\"font-size: 13pt;\">La Direction des Examens et Concours certifie que :</p>
            <h2 style=\"font-size: 20pt; color: #000;\">M. / Mme " . strtoupper($data['nom'] ?? '') . " " . ($data['prenom'] ?? '') . "</h2>
            
            <p style=\"font-size: 12pt;\">
                Né(e) le " . ($data['date_naissance'] ?? '...') . " à " . ($data['lieu_naissance'] ?? '...') . "<br>
                Code Candidat Officiel : <strong>" . ($data['code_candidat'] ?? 'NON_DÉFINI') . "</strong>
            </p>
            
            <br>
            <p style=\"font-size: 14pt;\">A été déclaré(e) <strong>ADMIS(E)</strong></p>
            <p style=\"font-size: 12pt;\">Session de l'année <strong>" . ($data['annee'] ?? date('Y')) . "</strong></p>

            <br><br><br>
            <table width=\"100%\" cellpadding=\"10\">
                <tr>
                    <td width=\"60%\" style=\"text-align: left; font-size: 11pt;\">
                        <p>Délivré à Brazzaville, le " . date('d/m/Y') . "</p>
                        <p><strong>Le Directeur des Examens et Concours</strong></p>
                        <br><br>
                        <p style=\"font-size: 8pt; color: #666;\"><i>Document électronique sécurisé par empreinte SHA-256</i></p>
                    </td>
                    <td width=\"40%\" style=\"text-align: right;\">
                        <img src=\"" . $qrCodeBase64 . "\" width=\"110\" height=\"110\">
                        <br>
                        <p style=\"font-size: 7pt; color: #444;\">Scannez pour vérifier l'authenticité sur e-dec.cg</p>
                    </td>
                </tr>
            </table>
        </div>";

        // 5. Génération
        $pdf->writeHTML($html, true, false, true, false, '');

        // 6. Sortie en binaire (Option 'S')
        // Permet au contrôleur de faire : $hash = hash('sha256', $pdfBinary);
        return $pdf->Output('', 'S');
    }

    /**
     * Sauvegarde le fichier sur le stockage sécurisé
     * 
     * @return string Chemin relatif pour stockage en base de données (Table 4.6)
     */
    public function save(string $binaryContent, string $filename): string
    {
        $storageDir = __DIR__ . '/../../storage/diplomes/';
        
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $fullPath = $storageDir . $filename;
        
        if (file_put_contents($fullPath, $binaryContent) === false) {
            throw new Exception("Erreur lors de l'écriture du fichier PDF sur le disque.");
        }
        
        return "/storage/diplomes/" . $filename;
    }
}
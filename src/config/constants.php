<?php

/**
 * Constantes Globales de l'application E-DEC
 * Aligné avec les contraintes du schéma PostgreSQL
 */

return [
    // Meta data
    'APP_NAME'      => 'E-DEC Backend',
    'APP_VERSION'   => '1.0.0',
    'APP_ENV'       => $_ENV['APP_ENV'] ?? 'production',

    // Rôles Utilisateurs (doit correspondre au CHECK de la table utilisateurs)
    'ROLE_CANDIDAT'     => 'candidat',
    'ROLE_ADMIN'        => 'admin',
    'ROLE_VERIFICATEUR' => 'verificateur',

    // Statuts des Demandes (doit correspondre au CHECK de la table demandes)
    'STATUS_PENDING'    => 'en_attente',
    'STATUS_PROCESS'    => 'en_traitement',
    'STATUS_VALIDATED'  => 'validé',
    'STATUS_REJECTED'   => 'rejeté',

    // Types de documents
    'DOC_ATTESTATION'   => 'attestation_reussite',
    'DOC_DIPLOMA'       => 'diplome_original',
    'DOC_TRANSCRIPT'    => 'releve_notes',

    // Sécurité & JWT
    'JWT_EXPIRY'        => 8 * 3600, // 8 heures (conforme feuille de route 5.1)
    
    // Chemins de stockage (pour la génération PDF F3)
    'PATH_PDF_STORAGE'  => dirname(__DIR__, 2) . '/storage/diplomes/',
    'PATH_PHOTOS'       => dirname(__DIR__, 2) . '/storage/photos/',
];
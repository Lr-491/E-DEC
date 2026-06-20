-- =============================================================
-- SCHEMA E-DEC - CONFORME FEUILLE DE ROUTE TECHNIQUE (MVP)
-- =============================================================

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- 4.1 Table : utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL, -- Hash bcrypt
    role VARCHAR(20) NOT NULL CHECK (role IN ('candidat', 'admin', 'verificateur')),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 4.2 Table : candidats
CREATE TABLE IF NOT EXISTS candidats (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    utilisateur_id UUID REFERENCES utilisateurs(id) ON DELETE CASCADE,
    code_candidat VARCHAR(20) UNIQUE NOT NULL, -- Ex: PNR2025001
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    lieu_naissance VARCHAR(150),
    telephone VARCHAR(20),
    photo_url TEXT
);

-- 4.3 Table : examens
CREATE TABLE IF NOT EXISTS examens (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    nom VARCHAR(150) NOT NULL, -- Ex: BAC Série A 2025
    annee SMALLINT NOT NULL,
    type_examen VARCHAR(50), -- BEPC, BAC, BEP, CAP
    date_publication DATE,
    publie BOOLEAN DEFAULT FALSE
);

-- 4.4 Table : resultats
CREATE TABLE IF NOT EXISTS resultats (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    candidat_id UUID REFERENCES candidats(id) ON DELETE CASCADE,
    examen_id UUID REFERENCES examens(id) ON DELETE CASCADE,
    centre_examen VARCHAR(150),
    note_finale DECIMAL(4,2),
    mention VARCHAR(30), -- Admis, Passable, AB, B, TB
    admis BOOLEAN NOT NULL -- TRUE = reçu
);

-- 4.5 Table : demandes
CREATE TABLE IF NOT EXISTS demandes (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    candidat_id UUID REFERENCES candidats(id) ON DELETE CASCADE,
    type_document VARCHAR(50) NOT NULL CHECK (type_document IN ('attestation_reussite', 'diplome_original', 'releve_notes')),
    statut VARCHAR(30) DEFAULT 'en_attente' CHECK (statut IN ('en_attente', 'en_traitement', 'validé', 'rejeté')),
    motif_rejet TEXT,
    traite_par UUID REFERENCES utilisateurs(id), -- Admin ayant traité la demande
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 4.6 Table : diplomes
CREATE TABLE IF NOT EXISTS diplomes (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    demande_id UUID REFERENCES demandes(id) ON DELETE CASCADE,
    candidat_id UUID REFERENCES candidats(id) ON DELETE CASCADE,
    hash_sha256 VARCHAR(64) UNIQUE NOT NULL, -- Empreinte du PDF
    token_qr UUID UNIQUE DEFAULT gen_random_uuid(), -- Token de vérification
    pdf_url TEXT, -- Chemin de stockage sécurisé
    date_emission DATE DEFAULT CURRENT_DATE,
    valide BOOLEAN DEFAULT TRUE -- FALSE = révoqué
);

-- Index pour optimiser les performances (mentionnés en roadmap)
CREATE INDEX IF NOT EXISTS idx_candidats_code ON candidats(code_candidat);
CREATE INDEX IF NOT EXISTS idx_demandes_statut ON demandes(statut);
CREATE INDEX IF NOT EXISTS idx_diplomes_token ON diplomes(token_qr);
CREATE INDEX IF NOT EXISTS idx_resultats_candidat ON resultats(candidat_id);
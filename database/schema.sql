-- ============================================================
-- État Civil — Mairie de Cotonou
-- Schéma de base de données MySQL 8 (Format UUID)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS etat_civil
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE etat_civil;

-- ────────────────────────────────────────────────────────────
-- Communes
-- ────────────────────────────────────────────────────────────
CREATE TABLE communes (
    id          CHAR(36)     PRIMARY KEY,
    code        VARCHAR(20)  NOT NULL UNIQUE,
    name        VARCHAR(120) NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Arrondissements
-- ────────────────────────────────────────────────────────────
CREATE TABLE arrondissements (
    id          CHAR(36)     PRIMARY KEY,
    commune_id  CHAR(36)     NOT NULL,
    code        VARCHAR(20)  NOT NULL UNIQUE,
    name        VARCHAR(120) NOT NULL,
    status      ENUM('active', 'inactive') DEFAULT 'active',
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_arrond_commune_code (commune_id, code),
    UNIQUE KEY uk_arrond_commune_name (commune_id, name),
    CONSTRAINT fk_arrond_commune FOREIGN KEY (commune_id) REFERENCES communes(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Rôles utilisateurs
-- ────────────────────────────────────────────────────────────
CREATE TABLE roles (
    id          CHAR(36)     PRIMARY KEY,
    code        VARCHAR(50)  NOT NULL UNIQUE,
    name        VARCHAR(100) NOT NULL,
    description TEXT,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Utilisateurs
-- ────────────────────────────────────────────────────────────
CREATE TABLE users (
    id                   CHAR(36)     PRIMARY KEY,
    role_id              CHAR(36)     NOT NULL,
    arrondissement_id    CHAR(36)     NULL,
    username             VARCHAR(50)  NOT NULL UNIQUE,
    email                VARCHAR(150) UNIQUE,
    phone                VARCHAR(30),
    first_name           VARCHAR(100) NOT NULL,
    last_name            VARCHAR(100) NOT NULL,
    password_hash        VARCHAR(255) NOT NULL,
    status               ENUM('pending','active','suspended','blocked') DEFAULT 'pending',
    must_change_password BOOLEAN      DEFAULT TRUE,
    last_login_at        DATETIME     NULL,
    created_by           CHAR(36)     NULL,
    created_at           DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_user_role (role_id),
    INDEX idx_user_arrond (arrondissement_id),
    INDEX idx_user_status (status),

    CONSTRAINT fk_user_role    FOREIGN KEY (role_id)           REFERENCES roles(id) ON DELETE RESTRICT,
    CONSTRAINT fk_user_arrond  FOREIGN KEY (arrondissement_id) REFERENCES arrondissements(id) ON DELETE SET NULL,
    CONSTRAINT fk_user_creator FOREIGN KEY (created_by)        REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Personnes (Base pour tous les participants)
-- ────────────────────────────────────────────────────────────
CREATE TABLE persons (
    id               CHAR(36) PRIMARY KEY,
    npi              VARCHAR(30)  UNIQUE,
    national_id      VARCHAR(60)  UNIQUE,
    last_name        VARCHAR(120),
    first_names      VARCHAR(255),
    sex              ENUM('M','F','unknown') DEFAULT 'unknown',
    date_of_birth    DATE,
    place_of_birth   VARCHAR(255),
    nationality      VARCHAR(100),
    marital_status   ENUM('single','married','divorced','widowed','unknown') DEFAULT 'unknown',
    profession       VARCHAR(150),
    domicile         VARCHAR(255),
    phone            VARCHAR(30),
    email            VARCHAR(150),
    father_full_name VARCHAR(255),
    mother_full_name VARCHAR(255),
    created_at       DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_person_name (last_name, first_names),
    INDEX idx_person_dob (date_of_birth),
    INDEX idx_person_national_id (national_id),
    INDEX idx_person_npi (npi)
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Actes d'état civil (table principale)
-- ────────────────────────────────────────────────────────────
CREATE TABLE civil_records (
    id                   CHAR(36) PRIMARY KEY,
    record_type          ENUM('birth','marriage','death') NOT NULL,
    record_number        VARCHAR(60)  NOT NULL UNIQUE,
    commune_id           CHAR(36) NOT NULL,
    arrondissement_id    CHAR(36) NOT NULL,
    status               ENUM('draft','validated','rejected','cancelled','amended','archived') DEFAULT 'draft',
    declaration_date     DATE,
    registration_date    DATE,
    declared_by_user_id  CHAR(36) NULL,
    validated_by_user_id CHAR(36) NULL,
    source_registry_ref  VARCHAR(120),
    qr_token             CHAR(64)     UNIQUE,
    pdf_file_path        VARCHAR(255),
    pdf_hash             CHAR(64),
    remarks              TEXT,
    locked_at            DATETIME     NULL,
    created_at           DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_record_type_number (record_type, record_number),
    INDEX idx_record_arrond_type (arrondissement_id, record_type),
    INDEX idx_record_reg_date (registration_date),
    INDEX idx_record_decl_date (declaration_date),
    INDEX idx_record_status (status),

    CONSTRAINT fk_record_commune     FOREIGN KEY (commune_id)           REFERENCES communes(id) ON DELETE RESTRICT,
    CONSTRAINT fk_record_arrond      FOREIGN KEY (arrondissement_id)    REFERENCES arrondissements(id) ON DELETE RESTRICT,
    CONSTRAINT fk_record_declared_by FOREIGN KEY (declared_by_user_id)  REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_record_validated   FOREIGN KEY (validated_by_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Participants aux actes
-- ────────────────────────────────────────────────────────────
CREATE TABLE record_participants (
    id              CHAR(36) PRIMARY KEY,
    record_id       CHAR(36) NOT NULL,
    person_id       CHAR(36) NULL,
    role            ENUM('child','father','mother','spouse_1','spouse_2','deceased','declarant','witness_1','witness_2','officer','interpreter','guardian') NOT NULL,
    display_order   TINYINT UNSIGNED,
    is_primary      BOOLEAN DEFAULT FALSE,
    age_at_event    SMALLINT UNSIGNED,
    occupation      VARCHAR(150),
    domicile        VARCHAR(255),
    consent_given   BOOLEAN,
    witness_quality VARCHAR(100),
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_participant_record_role (record_id, role),
    INDEX idx_participant_person (person_id),

    CONSTRAINT fk_participant_record FOREIGN KEY (record_id) REFERENCES civil_records(id) ON DELETE CASCADE,
    CONSTRAINT fk_participant_person FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Détails naissances
-- ────────────────────────────────────────────────────────────
CREATE TABLE birth_records (
    record_id                    CHAR(36) PRIMARY KEY,
    birth_mode                   ENUM('declaration','transcription','reconstitution','correction') DEFAULT 'declaration',
    birth_date                   DATE NOT NULL,
    birth_time                   TIME,
    birth_place                  VARCHAR(255) NOT NULL,
    birth_place_detail           VARCHAR(255),
    delivery_type                VARCHAR(100),
    delivery_certificate_number  VARCHAR(100),
    multiple_birth               BOOLEAN DEFAULT FALSE,
    twin_order                   TINYINT UNSIGNED,
    declaration_deadline_date    DATE,
    notes                        TEXT,

    CONSTRAINT fk_birth_record FOREIGN KEY (record_id) REFERENCES civil_records(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Détails mariages
-- ────────────────────────────────────────────────────────────
CREATE TABLE marriage_records (
    record_id                    CHAR(36) PRIMARY KEY,
    marriage_date                DATE NOT NULL,
    marriage_time                TIME,
    marriage_place               VARCHAR(255) NOT NULL,
    marriage_form                ENUM('civil','transcribed','customary_transcribed') DEFAULT 'civil',
    marriage_regime              ENUM('monogamy_separation_biens','monogamy_communautaire','polygamy','customary','other') DEFAULT 'monogamy_separation_biens',
    age_dispensation             BOOLEAN DEFAULT FALSE,
    age_dispensation_reference   VARCHAR(120),
    parental_consent_required    BOOLEAN DEFAULT FALSE,
    parental_consent_reference   VARCHAR(120),
    contract_notary_name         VARCHAR(255),
    contract_number              VARCHAR(120),
    vows_place                   VARCHAR(255),
    notes                        TEXT,

    CONSTRAINT fk_marriage_record FOREIGN KEY (record_id) REFERENCES civil_records(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Détails décès
-- ────────────────────────────────────────────────────────────
CREATE TABLE death_records (
    record_id                    CHAR(36) PRIMARY KEY,
    death_date                   DATE NOT NULL,
    death_time                   TIME,
    death_place                  VARCHAR(255) NOT NULL,
    death_place_type             ENUM('home','hospital','public_place','other') DEFAULT 'other',
    burial_permit_number         VARCHAR(120),
    medical_certificate_number   VARCHAR(120),
    declarant_quality            VARCHAR(120),
    notes                        TEXT,

    CONSTRAINT fk_death_record FOREIGN KEY (record_id) REFERENCES civil_records(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Documents liés aux actes
-- ────────────────────────────────────────────────────────────
CREATE TABLE record_documents (
    id             CHAR(36) PRIMARY KEY,
    record_id      CHAR(36) NOT NULL,
    document_type  ENUM('source_scan','supporting_doc','generated_pdf','signed_pdf','extract') NOT NULL,
    file_name      VARCHAR(255) NOT NULL,
    file_path      VARCHAR(255) NOT NULL,
    mime_type      VARCHAR(100),
    file_size      BIGINT UNSIGNED,
    sha256         CHAR(64),
    uploaded_by    CHAR(36) NULL,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_doc_record_type (record_id, document_type),
    INDEX idx_doc_hash (sha256),

    CONSTRAINT fk_doc_record  FOREIGN KEY (record_id)   REFERENCES civil_records(id) ON DELETE CASCADE,
    CONSTRAINT fk_doc_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Mentions marginales
-- ────────────────────────────────────────────────────────────
CREATE TABLE marginal_notes (
    id                    CHAR(36) PRIMARY KEY,
    record_id             CHAR(36) NOT NULL,
    note_type             ENUM('marriage','divorce','adoption','rectification','transcription','death','other') NOT NULL,
    note_text             TEXT NOT NULL,
    effective_date        DATE,
    legal_reference       VARCHAR(255),
    judgment_number       VARCHAR(120),
    attached_document_id  CHAR(36) NULL,
    created_by            CHAR(36) NOT NULL,
    created_at            DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at            DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_note_record_type (record_id, note_type),
    INDEX idx_note_date (effective_date),

    CONSTRAINT fk_note_record   FOREIGN KEY (record_id)            REFERENCES civil_records(id) ON DELETE CASCADE,
    CONSTRAINT fk_note_doc      FOREIGN KEY (attached_document_id) REFERENCES record_documents(id) ON DELETE SET NULL,
    CONSTRAINT fk_note_creator  FOREIGN KEY (created_by)           REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Séquences de numérotation
-- ────────────────────────────────────────────────────────────
CREATE TABLE numbering_sequences (
    id                CHAR(36) PRIMARY KEY,
    commune_id        CHAR(36) NOT NULL,
    arrondissement_id CHAR(36) NOT NULL,
    record_type       ENUM('birth','marriage','death') NOT NULL,
    fiscal_year       SMALLINT UNSIGNED NOT NULL,
    prefix            VARCHAR(30),
    last_sequence     INT UNSIGNED DEFAULT 0,
    created_at        DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_numbering (commune_id, arrondissement_id, record_type, fiscal_year),

    CONSTRAINT fk_seq_commune FOREIGN KEY (commune_id)        REFERENCES communes(id) ON DELETE RESTRICT,
    CONSTRAINT fk_seq_arrond  FOREIGN KEY (arrondissement_id) REFERENCES arrondissements(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ────────────────────────────────────────────────────────────
-- Journal d'audit
-- ────────────────────────────────────────────────────────────
CREATE TABLE audit_logs (
    id                CHAR(36) PRIMARY KEY,
    user_id           CHAR(36) NULL,
    action            ENUM('create','update','delete','validate','reject','login','logout','print','export','access_denied') NOT NULL,
    entity_type       VARCHAR(80) NOT NULL,
    entity_id         CHAR(36),
    arrondissement_id CHAR(36) NULL,
    ip_address        VARCHAR(45),
    user_agent        VARCHAR(255),
    old_values        JSON,
    new_values        JSON,
    created_at        DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_audit_entity (entity_type, entity_id),
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_arrond (arrondissement_id),
    INDEX idx_audit_action (action),
    INDEX idx_audit_date (created_at),

    CONSTRAINT fk_audit_user   FOREIGN KEY (user_id)           REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_audit_arrond FOREIGN KEY (arrondissement_id) REFERENCES arrondissements(id) ON DELETE SET NULL
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

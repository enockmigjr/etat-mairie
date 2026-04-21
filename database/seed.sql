-- ============================================================
-- Données initiales — État Civil Cotonou (Format UUID)
-- ============================================================

USE etat_civil;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE audit_logs;
TRUNCATE TABLE numbering_sequences;
TRUNCATE TABLE marginal_notes;
TRUNCATE TABLE record_documents;
TRUNCATE TABLE record_participants;
TRUNCATE TABLE death_records;
TRUNCATE TABLE marriage_records;
TRUNCATE TABLE birth_records;
TRUNCATE TABLE civil_records;
TRUNCATE TABLE persons;
TRUNCATE TABLE users;
TRUNCATE TABLE roles;
TRUNCATE TABLE arrondissements;
TRUNCATE TABLE communes;
SET FOREIGN_KEY_CHECKS = 1;

-- ── Commune de Cotonou ─────────────────────────────────────
SET @commune_id = '550e8400-e29b-41d4-a716-446655440000';
INSERT INTO communes (id, code, name) VALUES (@commune_id, 'COT', 'Cotonou');

-- ── 13 Arrondissements de Cotonou ──────────────────────────
INSERT INTO arrondissements (id, commune_id, code, name) VALUES
(UUID(), @commune_id, 'COT-01', '1er Arrondissement'),
(UUID(), @commune_id, 'COT-02', '2eme Arrondissement'),
(UUID(), @commune_id, 'COT-03', '3eme Arrondissement'),
(UUID(), @commune_id, 'COT-04', '4eme Arrondissement'),
(UUID(), @commune_id, 'COT-05', '5eme Arrondissement'),
(UUID(), @commune_id, 'COT-06', '6eme Arrondissement'),
(UUID(), @commune_id, 'COT-07', '7eme Arrondissement'),
(UUID(), @commune_id, 'COT-08', '8eme Arrondissement'),
(UUID(), @commune_id, 'COT-09', '9eme Arrondissement'),
(UUID(), @commune_id, 'COT-10', '10eme Arrondissement'),
(UUID(), @commune_id, 'COT-11', '11eme Arrondissement'),
(UUID(), @commune_id, 'COT-12', '12eme Arrondissement'),
(UUID(), @commune_id, 'COT-13', '13eme Arrondissement');

-- ── 4 Rôles ────────────────────────────────────────────────
SET @role_admin_mairie = UUID();
SET @role_admin_arrond = UUID();
SET @role_superviseur = UUID();
SET @role_analytics = UUID();

INSERT INTO roles (id, code, name, description) VALUES
(@role_admin_mairie, 'admin_mairie', 'Administrateur Mairie', 'Accès total à toutes les données.'),
(@role_admin_arrond, 'admin_arrondissement', 'Administrateur Arrondissement', 'Gestion limitée à son arrondissement.'),
(@role_superviseur, 'superviseur', 'Superviseur', 'Enregistrement et consultation des actes.'),
(@role_analytics, 'analytics', 'Analytics', 'Lecture seule des statistiques.');

-- ── Utilisateur administrateur par défaut ──────────────────
-- Mot de passe par défaut : Admin@2026!
INSERT INTO users (id, role_id, arrondissement_id, username, email, first_name, last_name, password_hash, status, must_change_password)
VALUES (
    UUID(),
    @role_admin_mairie,
    NULL,
    'admin_principal',
    'admin@mairie-cotonou.bj',
    'Administrateur',
    'Principal',
    '$argon2id$v=19$m=65536,t=4,p=3$WnhJYmUxbzNPMi5tYVhMbA$HSzSjwywKflj0ucm4d/QdTvYLhZ6ld4ql2ZMOZQvfHg',
    'active',
    TRUE
);

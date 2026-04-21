# Système de Digitalisation de l'État Civil — Cotonou

Application web robuste pour la gestion et la digitalisation des actes d'état civil (naissances, mariages, décès) pour la municipalité de Cotonou.

## 🚀 Fonctionnalités Clés

- **Gestion des Actes** : Enregistrement complet des naissances, mariages et décès avec gestion des participants (parents, témoins, déclarants).
- **Numérotation Automatique** : Système de génération de numéros d'actes unique par arrondissement et par année (ex: `N/COT-01/2026/00042`).
- **Gestion Multi-Rôles** :
    - **Administrateur Mairie** : Accès total à toutes les données de la commune.
    - **Administrateur Arrondissement** : Gestion limitée aux données de son arrondissement.
    - **Superviseur** : Saisie et consultation des actes (statistiques masquées).
    - **Analytics** : Consultation des statistiques et rapports en lecture seule.
- **Tableau de Bord Dynamique** : Statistiques en temps réel et graphiques d'évolution (Chart.js).
- **Sécurité & Intégrité** :
    - Identifiants uniques au format **UUID (v4)** pour une meilleure portabilité et sécurité.
    - Journal d'audit complet retraçant chaque action effectuée sur le système.
    - Transactions SQL imbriquées pour garantir la cohérence des données.
- **Recherche Avancée** : Moteur de recherche multicritère sur l'ensemble des registres.
- **Génération PDF** : Exportation des extraits d'actes au format PDF professionnel (via Dompdf).

## 🛠️ Stack Technique

- **Langage** : PHP 8.2+ (Natif, architecture MVC simplifiée)
- **Base de données** : MySQL 8.0+
- **Frontend** : HTML5, Vanilla CSS, JavaScript (ES6+), FontAwesome
- **Dépendances** :
    - `vlucas/phpdotenv` (Configuration)
    - `dompdf/dompdf` (Génération PDF)
    - `monolog/monolog` (Logging)
    - `pnpm` pour la gestion des assets (si applicable)

## 📋 Prérequis

- Serveur Apache/Nginx avec PHP 8.2+
- MySQL 8.0+
- Extension PHP `pdo_mysql`, `gd`, `mbstring`, `intl`

## ⚙️ Installation

1. **Cloner le dépôt** :
   ```bash
   git clone https://github.com/votre-user/etat-civil-cotonou.git
   cd etat-civil-cotonou
   ```

2. **Installer les dépendances** :
   ```bash
   composer install
   ```

3. **Configuration** :
   - Copier le fichier `.env.example` vers `.env`
   ```bash
   cp .env.example .env
   ```
   - Configurer les accès à la base de données dans le fichier `.env`.

4. **Base de données** :
   - Importer le schéma : `database/schema.sql`
   - (Optionnel) Importer les données de test : `database/seed.sql`

5. **Lancer l'application** :
   - Pointer votre serveur web vers le dossier `public/`.
   - Ou utiliser le serveur interne PHP :
   ```bash
   php -S localhost:8000 -t public
   ```

## 🔒 Sécurité

- Mots de passe hashés via **Argon2id**.
- Protection contre les failles **XSS** et **CSRF**.
- Gestion fine des permissions par rôle au niveau des contrôleurs et des vues.

## 📄 Licence

Ce projet est la propriété de la Mairie de Cotonou. Tous droits réservés.

---
*Développé pour la modernisation des services publics du Bénin.*

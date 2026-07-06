-- ============================================================
-- Smart Core Web Vitals Dashboard
-- Script de création de la base de données
-- Moteur : InnoDB (support des clés étrangères + transactions)
-- Encodage : utf8mb4 (compatibilité totale Unicode)
-- ============================================================

CREATE DATABASE IF NOT EXISTS smart_core_web_vitals
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE smart_core_web_vitals;

-- ------------------------------------------------------------
-- Table : urls
-- Rôle : référentiel unique des URL suivies par l'application.
-- Une URL n'est enregistrée qu'une seule fois, même si elle
-- est analysée plusieurs fois dans le temps (évite la duplication).
-- ------------------------------------------------------------
CREATE TABLE urls (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    url         VARCHAR(2048) NOT NULL,
    label       VARCHAR(150)  NULL COMMENT 'Nom convivial optionnel (ex: "Page d accueil")',
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_urls_url (url(255))
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : analyses
-- Rôle : représente une session d'analyse effectuée sur une URL
-- à un instant donné (une "exécution" du test Core Web Vitals).
-- C'est la table pivot entre l'URL et ses résultats de mesure.
-- ------------------------------------------------------------
CREATE TABLE analyses (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    url_id       INT UNSIGNED NOT NULL,
    device_type  ENUM('mobile', 'desktop') NOT NULL DEFAULT 'mobile'
                 COMMENT 'Les Core Web Vitals different selon le device testé',
    analyzed_at  DATETIME     NOT NULL COMMENT 'Date et heure exactes de l analyse',
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_analyses_url
        FOREIGN KEY (url_id) REFERENCES urls(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_analyses_url_id (url_id),
    INDEX idx_analyses_analyzed_at (analyzed_at)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : metrics
-- Rôle : catalogue fixe des indicateurs Core Web Vitals suivis
-- (LCP, INP, CLS, FCP, TTFB...). Séparer ce référentiel permet
-- d'ajouter ou de modifier un indicateur SANS toucher à la
-- structure des tables (pas de colonne à ajouter plus tard).
-- ------------------------------------------------------------
CREATE TABLE metrics (
    id           TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code         VARCHAR(10)  NOT NULL COMMENT 'Ex: LCP, INP, CLS, FCP, TTFB',
    name         VARCHAR(100) NOT NULL COMMENT 'Nom complet lisible',
    unit         VARCHAR(10)  NOT NULL COMMENT 'Unité de mesure : ms, s, score (sans unité pour CLS)',

    UNIQUE KEY uq_metrics_code (code)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : analysis_results
-- Rôle : stocke la VALEUR mesurée pour chaque indicateur, pour
-- chaque analyse. Une ligne = "pour cette analyse, cet
-- indicateur vaut telle valeur, avec telle évaluation".
-- C'est la table de résultats finaux du Core Web Vitals.
-- ------------------------------------------------------------
CREATE TABLE analysis_results (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    analysis_id   INT UNSIGNED NOT NULL,
    metric_id     TINYINT UNSIGNED NOT NULL,
    value         DECIMAL(10,3) NOT NULL COMMENT 'Valeur mesurée (ex: 2.450 pour un LCP de 2.45s)',
    rating        ENUM('good', 'needs_improvement', 'poor') NOT NULL
                  COMMENT 'Évaluation calculée selon les seuils officiels Google',

    CONSTRAINT fk_results_analysis
        FOREIGN KEY (analysis_id) REFERENCES analyses(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_results_metric
        FOREIGN KEY (metric_id) REFERENCES metrics(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    UNIQUE KEY uq_result_per_metric (analysis_id, metric_id),
    INDEX idx_results_analysis_id (analysis_id),
    INDEX idx_results_metric_id (metric_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Données de référence : catalogue des indicateurs suivis
-- ------------------------------------------------------------
INSERT INTO metrics (code, name, unit) VALUES
    ('LCP',   'Largest Contentful Paint', 's'),
    ('INP',   'Interaction to Next Paint', 'ms'),
    ('CLS',   'Cumulative Layout Shift', 'score'),
    ('FCP',   'First Contentful Paint', 's'),
    ('TTFB',  'Time to First Byte', 'ms');

# Smart Core Web Vitals Dashboard

Application web de suivi des indicateurs **Core Web Vitals** (LCP, FID/INP, CLS, etc.),
développée en **HTML5 / CSS3 / JavaScript vanilla / PHP / MySQL**, sans framework.

## Arborescence du projet

```
smart-core-web-vitals-dashboard/
│
├── assets/                # Toutes les ressources statiques front-end
│   ├── css/                # Feuilles de style (base, composants, thèmes)
│   ├── js/                 # Scripts JavaScript (dashboard, appels API, graphiques)
│   └── images/             # Logos, icônes, illustrations
│
├── includes/               # Code PHP partagé, inclus dans les pages
│   ├── config/              # Configuration (connexion MySQL, constantes globales, .env)
│   └── functions/           # Fonctions PHP réutilisables (helpers, validations, sécurité)
│
├── pages/                  # Pages métier de l'application (dashboard, login, rapports, etc.)
│
├── database/                # Tout ce qui concerne la base de données
│   ├── schema.sql (à venir)  # Script de création des tables
│   └── migrations/           # Scripts d'évolution du schéma (ajout de colonnes, etc.)
│
├── api/                    # Points d'entrée AJAX/API internes (ex: api/vitals.php)
│                            # utilisés par le JS pour récupérer les données sans recharger la page
│
├── index.php               # Point d'entrée principal de l'application (à créer)
├── .htaccess                # Règles Apache (réécriture d'URL, sécurité) (à créer)
└── README.md                 # Ce fichier
```

## Rôle détaillé de chaque dossier

### `assets/`
Contient toutes les ressources **statiques** consommées par le navigateur.
- `css/` : styles globaux, variables CSS, styles par composant (cartes, graphiques, tableaux).
- `js/` : logique côté client — appels vers `api/`, mise à jour dynamique du dashboard, gestion des graphiques (Chart.js ou canvas natif), interactions UI.
- `images/` : logo de l'application, icônes de statut (bon/moyen/mauvais score), favicon.

### `includes/`
Contient le code **PHP transversal**, jamais affiché directement, mais inclus (`require`/`include`) dans les pages.
- `config/` : fichier de connexion PDO/MySQLi à la base de données, constantes (clés API, chemins, environnement dev/prod).
- `functions/` : fonctions utilitaires réutilisables (formatage des scores, sécurisation des entrées, gestion des sessions, calcul des seuils Web Vitals).

### `pages/`
Contient les **pages fonctionnelles** de l'application (dashboard principal, page de connexion, gestion des sites suivis, rapports détaillés, paramètres). Chaque page reste "légère" : elle inclut le header/footer communs et se concentre sur son contenu métier.

### `database/`
Centralise tout ce qui touche au **schéma de données**.
- `schema.sql` : script SQL de création des tables (sites suivis, mesures Web Vitals, utilisateurs, historique).
- `migrations/` : scripts d'évolution incrémentale du schéma, pour suivre les changements de structure au fil du temps.

### `api/`
Contient les **endpoints internes** appelés en AJAX par le JavaScript (ex. récupération des dernières mesures, insertion de nouvelles données de vitals). Sépare clairement la logique de présentation (`pages/`) de la logique d'échange de données.

### Fichiers racine
- `index.php` : point d'entrée unique, redirige vers le dashboard ou la page de connexion.
- `.htaccess` : réécriture d'URL propre et renforcement de la sécurité (masquage des dossiers sensibles comme `includes/` ou `database/`).

## Prochaines étapes proposées
1. Créer le script `database/schema.sql` (tables : `users`, `sites`, `web_vitals_metrics`).
2. Créer `includes/config/database.php` (connexion PDO).
3. Créer `includes/functions/` (helpers de sécurité et de calcul des scores).
4. Construire les pages une à une (`pages/login.php`, `pages/dashboard.php`, etc.).
5. Développer les endpoints `api/` et le JS associé pour l'affichage dynamique.

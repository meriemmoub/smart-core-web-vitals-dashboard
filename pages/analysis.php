<?php
// ============================================================
// analysis.php - Détails d'une métrique Core Web Vitals
// ============================================================

// Vérifier la présence du paramètre metric
$metric = isset($_GET['metric']) ? strtolower($_GET['metric']) : 'lcp';

// Valeurs autorisées
$allowedMetrics = ['lcp', 'inp', 'cls'];
if (!in_array($metric, $allowedMetrics)) {
    $metric = 'lcp';
}

// ============================================================
// DONNÉES PAR MÉTRIQUE
// ============================================================
$metricsData = [
    'lcp' => [
        'title' => 'LCP',
        'fullName' => 'Largest Contentful Paint',
        'icon' => 'fa-clock',
        'value' => '2.1',
        'unit' => 's',
        'status' => 'Bon',
        'statusClass' => 'good',
        'color' => '#2e9d6f',
        'definition' => 'Le LCP mesure le temps de chargement de l\'élément principal de votre page (image, vidéo ou bloc de texte). C\'est un indicateur clé de la vitesse perçue par l\'utilisateur.',
        'importance' => 'Un LCP rapide garantit que le contenu principal de votre page est visible rapidement, améliorant la première impression et réduisant le taux de rebond.',
        'thresholds' => [
            ['Seuil', 'Valeur'],
            ['Bon', '< 2.5 s'],
            ['À améliorer', '2.5 s - 4 s'],
            ['Mauvais', '> 4 s']
        ],
        'causes' => [
            'Images non optimisées (taille, format, résolution)',
            'Temps de réponse du serveur élevé (TTFB)',
            'Ressources tierces bloquantes (scripts, CSS)',
            'Mise en cache insuffisante des ressources statiques',
            'CSS/JavaScript bloquant le rendu',
            'Polices personnalisées avec délai de chargement'
        ],
        'seoImpact' => 'Google utilise le LCP comme facteur de classement. Un LCP > 2.5s peut faire chuter votre position dans les résultats de recherche, particulièrement sur mobile où les utilisateurs sont moins patients.',
        'uxImpact' => 'Un temps de chargement long frustre les utilisateurs et augmente le taux de rebond. Les visiteurs sont moins enclins à interagir avec un contenu lent, ce qui réduit les conversions.',
        'solutions' => [
            'Compresser et convertir les images au format WebP ou AVIF',
            'Utiliser un CDN pour réduire la latence',
            'Mettre en cache les ressources statiques (Cache-Control)',
            'Optimiser le CSS critique (inlining)',
            'Utiliser le lazy loading pour les images hors viewport',
            'Précharger les ressources critiques (preload)',
            'Réduire la taille des ressources avec minification'
        ],
        'checklist' => [
            'Images compressées et au format moderne',
            'CDN configuré',
            'Cache HTTP activé',
            'CSS critique inline',
            'Lazy loading implémenté',
            'Preload pour les ressources critiques'
        ],
        'bestPractices' => [
            'Utilisez des images responsives avec srcset',
            'Servez des images WebP avec fallback JPEG/PNG',
            'Activez la compression Gzip/Brotli',
            'Utilisez HTTP/2 ou HTTP/3',
            'Minimisez les requêtes serveur',
            'Utilisez un service worker pour le cache hors ligne'
        ],
        'codeExample' => '<!-- LCP : Optimisation des images -->
<img src="image.webp" 
     srcset="image-small.webp 480w, image-medium.webp 768w, image-large.webp 1200w"
     sizes="(max-width: 480px) 100vw, 50vw"
     alt="Description"
     loading="lazy"
     width="800"
     height="600" />'
    ],
    'inp' => [
        'title' => 'INP',
        'fullName' => 'Interaction to Next Paint',
        'icon' => 'fa-hand-pointer',
        'value' => '132',
        'unit' => 'ms',
        'status' => 'Moyen',
        'statusClass' => 'medium',
        'color' => '#d4a34b',
        'definition' => 'L\'INP mesure la réactivité globale de votre site aux interactions utilisateur (clics, tapotements, frappes clavier). Une bonne réactivité est essentielle pour une expérience fluide.',
        'importance' => 'Une interface réactive donne l\'impression que l\'application est rapide et professionnelle. Un INP élevé peut faire abandonner les utilisateurs lors d\'interactions critiques.',
        'thresholds' => [
            ['Seuil', 'Valeur'],
            ['Bon', '< 200 ms'],
            ['À améliorer', '200 ms - 500 ms'],
            ['Mauvais', '> 500 ms']
        ],
        'causes' => [
            'Tâches JavaScript longues sur le thread principal',
            'Gestionnaires d\'événements complexes et lourds',
            'Layout thrashing (accès DOM répétés)',
            'Animations non optimisées',
            'Appels API synchrones bloquants',
            'Large utilisation de libraries lourdes'
        ],
        'seoImpact' => 'L\'INP fait partie des Core Web Vitals pris en compte par Google. Un INP > 200ms peut affecter votre classement, particulièrement sur mobile où la réactivité est cruciale pour l\'expérience utilisateur.',
        'uxImpact' => 'Une interface lente frustre les utilisateurs et réduit les conversions. Les utilisateurs s\'attendent à une réponse immédiate à leurs interactions, surtout sur les éléments cliquables.',
        'solutions' => [
            'Décomposer les tâches JavaScript longues avec setTimeout',
            'Utiliser Web Workers pour les calculs lourds',
            'Optimiser les animations avec requestAnimationFrame',
            'Réduire la taille du JavaScript (minification, tree shaking)',
            'Utiliser debouncing/throttling pour les événements',
            'Déléguer les événements pour réduire les écouteurs',
            'Utiliser des alternatives plus légères aux libraries'
        ],
        'checklist' => [
            'Tâches longues décomposées',
            'Web Workers pour les calculs lourds',
            'Animations optimisées',
            'JavaScript minifié',
            'Event delegation implémentée',
            'Debouncing/throttling utilisé'
        ],
        'bestPractices' => [
            'Utilisez requestAnimationFrame pour les animations',
            'Évitez les accès DOM excessifs',
            'Utilisez des Web Workers pour le traitement de données',
            'Chargez le JavaScript de manière asynchrone',
            'Utilisez le pattern Observer pour les événements',
            'Mesurez régulièrement les performances avec Lighthouse'
        ],
        'codeExample' => '// INP : Optimisation des événements
document.addEventListener(\'click\', function(e) {
    if (e.target.matches(\'.button-class\')) {
        // Utiliser requestAnimationFrame pour les animations
        requestAnimationFrame(() => {
            // Votre code d\'animation
        });
    }
});

// Utiliser debouncing pour les événements fréquents
const debounce = (fn, delay) => {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
};

window.addEventListener(\'scroll\', debounce(() => {
    console.log(\'Scroll event optimisé\');
}, 100));'
    ],
    'cls' => [
        'title' => 'CLS',
        'fullName' => 'Cumulative Layout Shift',
        'icon' => 'fa-arrows-alt-h',
        'value' => '0.08',
        'unit' => '',
        'status' => 'Bon',
        'statusClass' => 'good',
        'color' => '#2e9d6f',
        'definition' => 'Le CLS mesure la stabilité visuelle de votre page. Un faible CLS garantit une expérience de navigation sans déplacements de contenu gênants qui peuvent perturber l\'utilisateur.',
        'importance' => 'La stabilité visuelle est essentielle pour une expérience utilisateur agréable. Des déplacements soudains de contenu peuvent faire cliquer sur le mauvais élément et frustrer l\'utilisateur.',
        'thresholds' => [
            ['Seuil', 'Valeur'],
            ['Bon', '< 0.1'],
            ['À améliorer', '0.1 - 0.25'],
            ['Mauvais', '> 0.25']
        ],
        'causes' => [
            'Images sans dimensions explicites (width/height)',
            'Publicités dynamiques non dimensionnées',
            'Polices personnalisées avec FOIT/FOUT',
            'Contenu injecté dynamiquement sans réservation d\'espace',
            'Vidéo ou iframe sans dimensions',
            'Widgets tiers qui se chargent après le rendu'
        ],
        'seoImpact' => 'Google pénalise les pages avec un CLS élevé, particulièrement sur mobile où les utilisateurs interagissent avec leurs doigts. Un CLS > 0.25 peut significativement impacter votre classement.',
        'uxImpact' => 'Des déplacements de contenu gênants peuvent causer des clics involontaires et une perte de confiance. Les utilisateurs perçoivent la page comme instable et peu professionnelle.',
        'solutions' => [
            'Définir des dimensions (width/height) pour toutes les images et vidéos',
            'Réserver de l\'espace pour les publicités et bannières',
            'Utiliser font-display: swap ou preload pour les polices',
            'Éviter les insertions de contenu au-dessus du viewport',
            'Utiliser le CSS aspect-ratio pour les éléments dynamiques',
            'Dimensionner les widgets tiers à l\'avance'
        ],
        'checklist' => [
            'Dimensions explicites sur toutes les images',
            'Espace réservé pour les publicités',
            'font-display: swap configuré',
            'Aspect-ratio CSS utilisé',
            'Contenu dynamique dimensionné',
            'Widgets tiers encadrés'
        ],
        'bestPractices' => [
            'Utilisez toujours width et height sur les images',
            'Préchargez les polices critiques avec <link rel="preload">',
            'Utilisez CSS aspect-ratio pour les conteneurs flexibles',
            'Réservez de l\'espace pour les publicités',
            'Évitez d\'injecter du contenu au-dessus du viewport',
            'Testez régulièrement avec Lighthouse'
        ],
        'codeExample' => '/* CLS : Stabilité visuelle */
/* 1. Dimensions explicites pour les images */
<img src="image.jpg" width="800" height="600" alt="Description" />

/* 2. Réserver de l\'espace pour les publicités */
.ad-container {
    min-height: 250px;
    background: var(--bg-secondary);
    border-radius: 8px;
}

/* 3. Utiliser aspect-ratio pour les vidéos */
.video-wrapper {
    aspect-ratio: 16 / 9;
    width: 100%;
    background: #000;
    border-radius: 8px;
}

/* 4. font-display: swap pour éviter FOIT */
@font-face {
    font-family: \'CustomFont\';
    src: url(\'font.woff2\') format(\'woff2\');
    font-display: swap;
}

/* 5. Éviter les insertions au-dessus du viewport */
.ad-banner {
    margin-top: 1rem; /* Au lieu de margin-top: -2rem */
}'
    ]
];

$data = $metricsData[$metric];

// Déterminer le titre de la page
$pageTitle = $data['title'] . ' - ' . $data['fullName'];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WebScore · <?php echo $pageTitle; ?></title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/analysis.css" />
</head>
<body>

    <!-- ============================================================
    HEADER
    ============================================================ -->
    <header class="header">
        <div class="header-left">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Retour au Dashboard</span>
            </a>
            <div class="header-title">
                <h1><?php echo $data['title']; ?></h1>
                <span class="header-subtitle"><?php echo $data['fullName']; ?></span>
            </div>
        </div>
        <div class="header-actions">
            <div class="metric-status-badge <?php echo $data['statusClass']; ?>">
                <i class="fas fa-circle"></i>
                <?php echo $data['status']; ?>
            </div>
        </div>
    </header>

    <!-- ============================================================
    MAIN CONTENT
    ============================================================ -->
    <main class="main-content">

        <!-- ===== SECTION 1 : VALEUR & STATUT ===== -->
        <section class="section">
            <div class="value-panel">
                <div class="value-display">
                    <div class="value-icon" style="background: <?php echo $data['color']; ?>20; color: <?php echo $data['color']; ?>;">
                        <i class="fas <?php echo $data['icon']; ?>"></i>
                    </div>
                    <div class="value-info">
                        <span class="value-label">Valeur actuelle</span>
                        <span class="value-number" style="color: <?php echo $data['color']; ?>;">
                            <?php echo $data['value']; ?>
                            <?php if ($data['unit']): ?>
                                <span class="value-unit"><?php echo $data['unit']; ?></span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                <div class="value-status">
                    <span class="status-label">Statut</span>
                    <span class="status-value <?php echo $data['statusClass']; ?>">
                        <?php echo $data['status']; ?>
                    </span>
                </div>
            </div>
        </section>

        <!-- ===== SECTION 2 : DÉFINITION ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-info-circle"></i>
                    <h2>Définition</h2>
                </div>
                <p class="card-text"><?php echo $data['definition']; ?></p>
            </div>
        </section>

        <!-- ===== SECTION 3 : IMPORTANCE ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-star"></i>
                    <h2>Pourquoi cette métrique est importante</h2>
                </div>
                <p class="card-text"><?php echo $data['importance']; ?></p>
            </div>
        </section>

        <!-- ===== SECTION 4 : SEUILS ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-bar"></i>
                    <h2>Seuils Google</h2>
                </div>
                <div class="table-wrapper">
                    <table class="threshold-table">
                        <thead>
                            <tr>
                                <?php foreach ($data['thresholds'][0] as $header): ?>
                                    <th><?php echo $header; ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i < count($data['thresholds']); $i++): ?>
                                <tr>
                                    <?php foreach ($data['thresholds'][$i] as $cell): ?>
                                        <td><?php echo $cell; ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ===== SECTION 5 : CAUSES ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-microscope"></i>
                    <h2>Causes possibles</h2>
                </div>
                <ul class="causes-list">
                    <?php foreach ($data['causes'] as $cause): ?>
                        <li><i class="fas fa-chevron-right"></i> <?php echo $cause; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- ===== SECTION 6 : IMPACTS ===== -->
        <section class="section">
            <div class="grid-2col">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-search"></i>
                        <h2>Impacts SEO</h2>
                    </div>
                    <p class="card-text"><?php echo $data['seoImpact']; ?></p>
                </div>
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-users"></i>
                        <h2>Impacts UX</h2>
                    </div>
                    <p class="card-text"><?php echo $data['uxImpact']; ?></p>
                </div>
            </div>
        </section>

        <!-- ===== SECTION 7 : SOLUTIONS ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-lightbulb"></i>
                    <h2>Solutions recommandées</h2>
                </div>
                <ul class="solutions-list">
                    <?php foreach ($data['solutions'] as $solution): ?>
                        <li><i class="fas fa-check-circle"></i> <?php echo $solution; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- ===== SECTION 8 : CHECKLIST ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-clipboard-list"></i>
                    <h2>Checklist d'optimisation</h2>
                </div>
                <div class="checklist-grid">
                    <?php foreach ($data['checklist'] as $item): ?>
                        <div class="checklist-item">
                            <i class="fas fa-square"></i>
                            <span><?php echo $item; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ===== SECTION 9 : BONNES PRATIQUES ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-gem"></i>
                    <h2>Bonnes pratiques</h2>
                </div>
                <ul class="best-practices-list">
                    <?php foreach ($data['bestPractices'] as $practice): ?>
                        <li><i class="fas fa-chevron-right"></i> <?php echo $practice; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- ===== SECTION 10 : EXEMPLE DE CODE ===== -->
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-code"></i>
                    <h2>Exemple de code</h2>
                </div>
                <div class="code-block">
                    <pre><code><?php echo htmlspecialchars($data['codeExample']); ?></code></pre>
                </div>
            </div>
        </section>

        <!-- ===== FOOTER ===== -->
        <footer class="footer">
            <span>&copy; 2026 WebScore — Tous droits réservés</span>
            <span class="footer-links">
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
            </span>
        </footer>

    </main>

    <script src="../assets/js/analysis.js"></script>
</body>
</html>
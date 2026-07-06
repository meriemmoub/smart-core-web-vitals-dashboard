<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WebScore · Dashboard</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/dashboard.css" />
</head>
<body>

    <!-- ============================================================
    SIDEBAR
    ============================================================ -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <span class="brand-text">WebScore</span>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li class="active">
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-history"></i></span>
                        <span class="nav-text">Historique</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                        <span class="nav-text">Comparaison</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-bullseye"></i></span>
                        <span class="nav-text">Plan d'optimisation</span>
                        <span class="nav-badge">3</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
                        <span class="nav-text">Rapports</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="nav-icon"><i class="fas fa-cog"></i></span>
                        <span class="nav-text">Paramètres</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <span class="user-name">Thomas</span>
                    <span class="user-email">thomas@webscore.com</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- ============================================================
    OVERLAY (mobile)
    ============================================================ -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ============================================================
    MAIN CONTENT
    ============================================================ -->
    <main class="main-content">

        <!-- ===== HEADER ===== -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-title">
                    <h1>Dashboard</h1>
                    <span class="header-subtitle">Vue d'ensemble des performances</span>
                </div>
            </div>
            <div class="header-actions">
                <button class="btn-primary">
                    <i class="fas fa-plus-circle"></i>
                    <span>Nouvelle Analyse</span>
                </button>
                <div class="user-profile">
                    <div class="avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- ===== SCORE GLOBAL ===== -->
        <section class="section">
            <div class="score-panel">
                <div class="score-gauge">
                    <div class="gauge-container">
                        <svg viewBox="0 0 120 120" class="gauge">
                            <circle class="gauge-track" cx="60" cy="60" r="52" />
                            <circle class="gauge-value" id="gaugeValue" cx="60" cy="60" r="52" />
                        </svg>
                        <div class="gauge-center">
                            <span class="gauge-score" id="scoreNumber">86</span>
                            <span class="gauge-max">/ 100</span>
                        </div>
                    </div>
                    <div class="score-status" id="scoreStatus">
                        <span class="status-badge good">Excellent</span>
                    </div>
                </div>
                <div class="score-info">
                    <span class="score-label">Score Global</span>
                    <p class="score-description">Performance globale basée sur les Core Web Vitals</p>
                    <div class="score-meta">
                        <span><i class="far fa-calendar-alt"></i> Dernière analyse : <strong>28 juin 2026</strong></span>
                        <span><i class="far fa-clock"></i> 12 analyses</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CORE WEB VITALS ===== -->
        <section class="section">
            <div class="section-header">
                <h2>Core Web Vitals</h2>
                <span class="section-badge">Métriques clés</span>
            </div>
            <div class="metrics-grid">
                <!-- LCP -->
                <div class="metric-card" data-metric="lcp">
                    <div class="metric-header">
                        <div class="metric-icon" style="color: #2e9d6f;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <span class="metric-status good">Bon</span>
                    </div>
                    <div class="metric-body">
                        <span class="metric-name">LCP</span>
                        <span class="metric-value">2.1 <span class="metric-unit">s</span></span>
                        <p class="metric-description">Temps de chargement du contenu principal</p>
                    </div>
                    <button class="metric-btn" data-metric="lcp">Voir les détails</button>
                </div>

                <!-- INP -->
                <div class="metric-card" data-metric="inp">
                    <div class="metric-header">
                        <div class="metric-icon" style="color: #d4a34b;">
                            <i class="fas fa-hand-pointer"></i>
                        </div>
                        <span class="metric-status medium">Moyen</span>
                    </div>
                    <div class="metric-body">
                        <span class="metric-name">INP</span>
                        <span class="metric-value">132 <span class="metric-unit">ms</span></span>
                        <p class="metric-description">Réactivité aux interactions</p>
                    </div>
                    <button class="metric-btn" data-metric="inp">Voir les détails</button>
                </div>

                <!-- CLS -->
                <div class="metric-card" data-metric="cls">
                    <div class="metric-header">
                        <div class="metric-icon" style="color: #2e9d6f;">
                            <i class="fas fa-arrows-alt-h"></i>
                        </div>
                        <span class="metric-status good">Bon</span>
                    </div>
                    <div class="metric-body">
                        <span class="metric-name">CLS</span>
                        <span class="metric-value">0.08</span>
                        <p class="metric-description">Stabilité visuelle de la page</p>
                    </div>
                    <button class="metric-btn" data-metric="cls">Voir les détails</button>
                </div>
            </div>
        </section>

        <!-- ===== GRAPHIQUE + DERNIÈRES ANALYSES ===== -->
        <section class="section">
            <div class="grid-2col">
                <!-- Graphique -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Évolution des performances</h3>
                        <span class="chart-badge">7 derniers jours</span>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>

                <!-- Dernières analyses -->
                <div class="table-card">
                    <div class="table-header">
                        <h3>Dernières analyses</h3>
                        <button class="table-btn">Tout voir</button>
                    </div>
                    <div class="table-wrapper">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>URL</th>
                                    <th>Score</th>
                                    <th>Date</th>
                                    <th>État</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="url-tag">/accueil</span></td>
                                    <td><span class="score-cell">94</span></td>
                                    <td class="date-cell">28 juin</td>
                                    <td><span class="status-dot good"></span> Bon</td>
                                    <td><button class="view-btn">Voir</button></td>
                                </tr>
                                <tr>
                                    <td><span class="url-tag">/produits</span></td>
                                    <td><span class="score-cell">78</span></td>
                                    <td class="date-cell">27 juin</td>
                                    <td><span class="status-dot medium"></span> Moyen</td>
                                    <td><button class="view-btn">Voir</button></td>
                                </tr>
                                <tr>
                                    <td><span class="url-tag">/blog/article</span></td>
                                    <td><span class="score-cell">88</span></td>
                                    <td class="date-cell">26 juin</td>
                                    <td><span class="status-dot good"></span> Bon</td>
                                    <td><button class="view-btn">Voir</button></td>
                                </tr>
                                <tr>
                                    <td><span class="url-tag">/contact</span></td>
                                    <td><span class="score-cell">67</span></td>
                                    <td class="date-cell">25 juin</td>
                                    <td><span class="status-dot poor"></span> À améliorer</td>
                                    <td><button class="view-btn">Voir</button></td>
                                </tr>
                                <tr>
                                    <td><span class="url-tag">/tarifs</span></td>
                                    <td><span class="score-cell">91</span></td>
                                    <td class="date-cell">24 juin</td>
                                    <td><span class="status-dot good"></span> Bon</td>
                                    <td><button class="view-btn">Voir</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== PLAN D'ACTION RAPIDE ===== -->
        <section class="section">
            <div class="section-header">
                <h2>Plan d'action rapide</h2>
                <span class="section-badge">Priorités</span>
            </div>
            <div class="action-grid">
                <!-- Priorité 1 -->
                <div class="action-card priority-high">
                    <div class="action-header">
                        <span class="action-priority priority-1">Priorité 1</span>
                        <span class="action-impact high">Impact élevé</span>
                    </div>
                    <h4 class="action-title">Optimiser les images</h4>
                    <div class="action-meta">
                        <span><i class="far fa-clock"></i> 20 min</span>
                        <span><i class="fas fa-signal"></i> Facile</span>
                    </div>
                    <button class="action-btn">Voir</button>
                </div>

                <!-- Priorité 2 -->
                <div class="action-card priority-medium">
                    <div class="action-header">
                        <span class="action-priority priority-2">Priorité 2</span>
                        <span class="action-impact medium">Impact moyen</span>
                    </div>
                    <h4 class="action-title">Réduire le JavaScript</h4>
                    <div class="action-meta">
                        <span><i class="far fa-clock"></i> 45 min</span>
                        <span><i class="fas fa-signal"></i> Moyenne</span>
                    </div>
                    <button class="action-btn">Voir</button>
                </div>

                <!-- Priorité 3 -->
                <div class="action-card priority-low">
                    <div class="action-header">
                        <span class="action-priority priority-3">Priorité 3</span>
                        <span class="action-impact low">Impact faible</span>
                    </div>
                    <h4 class="action-title">Optimiser le CSS</h4>
                    <div class="action-meta">
                        <span><i class="far fa-clock"></i> 30 min</span>
                        <span><i class="fas fa-signal"></i> Moyenne</span>
                    </div>
                    <button class="action-btn">Voir</button>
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

    <script src="../assets/js/dashboard.js"></script>
</body>
</html>
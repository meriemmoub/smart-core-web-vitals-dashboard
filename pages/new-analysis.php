<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WebScore · Nouvelle Analyse</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/new-analysis.css" />
</head>
<body>

    <!-- ============================================================
    APP WRAPPER (Sidebar + Main)
    ============================================================ -->
    <div class="app-wrapper">

        <!-- ===== SIDEBAR ===== -->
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
                    <li>
                        <a href="dashboard.php">
                            <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="#">
                            <span class="nav-icon"><i class="fas fa-plus-circle"></i></span>
                            <span class="nav-text">Nouvelle Analyse</span>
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

        <!-- ===== SIDEBAR OVERLAY (mobile) ===== -->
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
                        <h1>Nouvelle Analyse</h1>
                        <span class="header-subtitle">Lancez une analyse de performance</span>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="user-profile">
                        <div class="avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ===== CONTENU PRINCIPAL ===== -->
            <div class="page-content">

                <!-- ===== CARTE PRINCIPALE ===== -->
                <section class="section">
                    <div class="main-card">
                        <div class="card-header-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h2 class="card-title">Nouvelle Analyse</h2>
                        <p class="card-subtitle">
                            Analysez les performances d'un site web avec Google Core Web Vitals.
                            Obtenez un score détaillé et des recommandations personnalisées.
                        </p>

                        <!-- Formulaire -->
                        <div class="form-group">
                            <label for="urlInput" class="form-label">
                                <i class="fas fa-link"></i>
                                URL du site à analyser
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-globe input-icon"></i>
                                <input 
                                    type="url" 
                                    id="urlInput" 
                                    class="form-input" 
                                    placeholder="https://www.exemple.com"
                                    value="https://"
                                    autofocus
                                />
                                <button class="clear-btn" id="clearBtn" type="button" aria-label="Effacer">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <p class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                Saisissez l'URL complète de votre site (ex: https://www.monsite.com)
                            </p>
                        </div>

                        <button class="analyze-btn" id="analyzeBtn">
                            <i class="fas fa-rocket"></i>
                            <span>Analyser</span>
                        </button>
                    </div>
                </section>

                <!-- ===== SECTION : HISTORIQUE RÉCENT ===== -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-history"></i>
                            <h2>Historique récent</h2>
                        </div>
                        <span class="section-badge">5 dernières analyses</span>
                    </div>

                    <div class="history-grid">
                        <div class="history-card">
                            <div class="history-url">
                                <i class="fas fa-link"></i>
                                <span>exemple-boutique.fr/collection-ete</span>
                            </div>
                            <div class="history-meta">
                                <span class="history-date">
                                    <i class="far fa-calendar-alt"></i>
                                    28 juin 2026
                                </span>
                                <span class="history-score good">94</span>
                                <button class="history-btn">Réanalyser</button>
                            </div>
                        </div>

                        <div class="history-card">
                            <div class="history-url">
                                <i class="fas fa-link"></i>
                                <span>exemple-blog.fr/article-performance</span>
                            </div>
                            <div class="history-meta">
                                <span class="history-date">
                                    <i class="far fa-calendar-alt"></i>
                                    27 juin 2026
                                </span>
                                <span class="history-score medium">78</span>
                                <button class="history-btn">Réanalyser</button>
                            </div>
                        </div>

                        <div class="history-card">
                            <div class="history-url">
                                <i class="fas fa-link"></i>
                                <span>exemple-produits.fr/nouvelle-collection</span>
                            </div>
                            <div class="history-meta">
                                <span class="history-date">
                                    <i class="far fa-calendar-alt"></i>
                                    26 juin 2026
                                </span>
                                <span class="history-score good">88</span>
                                <button class="history-btn">Réanalyser</button>
                            </div>
                        </div>

                        <div class="history-card">
                            <div class="history-url">
                                <i class="fas fa-link"></i>
                                <span>exemple-contact.fr/page-contact</span>
                            </div>
                            <div class="history-meta">
                                <span class="history-date">
                                    <i class="far fa-calendar-alt"></i>
                                    25 juin 2026
                                </span>
                                <span class="history-score poor">67</span>
                                <button class="history-btn">Réanalyser</button>
                            </div>
                        </div>

                        <div class="history-card">
                            <div class="history-url">
                                <i class="fas fa-link"></i>
                                <span>exemple-tarifs.fr/offres-premium</span>
                            </div>
                            <div class="history-meta">
                                <span class="history-date">
                                    <i class="far fa-calendar-alt"></i>
                                    24 juin 2026
                                </span>
                                <span class="history-score good">91</span>
                                <button class="history-btn">Réanalyser</button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ===== SECTION : CONSEILS ===== -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-lightbulb"></i>
                            <h2>Conseils avant une analyse</h2>
                        </div>
                    </div>

                    <div class="tips-grid">
                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h3 class="tip-title">Utiliser une URL publique</h3>
                            <p class="tip-description">
                                Le site doit être accessible sur internet. Les URLs en localhost ou 
                                sur des réseaux privés ne peuvent pas être analysées.
                            </p>
                        </div>

                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h3 class="tip-title">Vérifier HTTPS</h3>
                            <p class="tip-description">
                                Assurez-vous que votre site utilise le protocole HTTPS. 
                                Les sites non sécurisés peuvent avoir des performances dégradées.
                            </p>
                        </div>

                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h3 class="tip-title">Site accessible</h3>
                            <p class="tip-description">
                                Vérifiez que votre site est en ligne et accessible. 
                                Une analyse ne peut pas être lancée sur un site hors ligne.
                            </p>
                        </div>

                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3 class="tip-title">Les résultats peuvent varier</h3>
                            <p class="tip-description">
                                Les performances peuvent fluctuer selon la charge serveur, 
                                votre connexion et d'autres facteurs externes.
                            </p>
                        </div>
                    </div>
                </section>

            </div>

            <!-- ===== FOOTER ===== -->
            <footer class="footer">
                <span>&copy; 2026 WebScore — Tous droits réservés</span>
                <span class="footer-links">
                    <a href="#">Mentions légales</a>
                    <a href="#">Politique de confidentialité</a>
                </span>
            </footer>

        </main>

    </div>

    <!-- ===== LOADING OVERLAY ===== -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <h3 class="loading-title">Analyse en cours</h3>
            <p class="loading-description">Veuillez patienter pendant que nous analysons votre site...</p>
            <div class="loading-progress">
                <div class="loading-bar" id="loadingBar"></div>
            </div>
        </div>
    </div>

    <script src="../assets/js/new-analysis.js"></script>
</body>
</html>
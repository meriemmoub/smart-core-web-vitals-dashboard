<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WebScore · Historique des Analyses</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/history.css" />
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
                    <li>
                        <a href="new-analysis.php">
                            <span class="nav-icon"><i class="fas fa-plus-circle"></i></span>
                            <span class="nav-text">Nouvelle Analyse</span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="#">
                            <span class="nav-icon"><i class="fas fa-history"></i></span>
                            <span class="nav-text">Historique</span>
                            <span class="nav-badge">12</span>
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
                        <h1>Historique des Analyses</h1>
                        <span class="header-subtitle">Retrouvez toutes les analyses réalisées</span>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="new-analysis.php" class="btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        <span>Nouvelle Analyse</span>
                    </a>
                    <div class="user-profile">
                        <div class="avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- ============================================================
            STATISTIQUES
            ============================================================ -->
            <section class="section stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: var(--green-dim); color: var(--green-bright);">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Total Analyses</span>
                            <span class="stat-value">12</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(46, 157, 111, 0.15); color: var(--green-bright);">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Score Moyen</span>
                            <span class="stat-value">84</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(46, 157, 111, 0.15); color: var(--green-bright);">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Meilleur Score</span>
                            <span class="stat-value">96</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(212, 163, 75, 0.15); color: var(--amber);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Dernière Analyse</span>
                            <span class="stat-value">28 juin 2026</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================================
            FILTRES ET RECHERCHE
            ============================================================ -->
            <section class="section filters-section">
                <div class="filters-wrapper">
                    <div class="search-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input 
                            type="text" 
                            id="searchInput" 
                            class="search-input" 
                            placeholder="Rechercher une URL..."
                        />
                        <button class="clear-search" id="clearSearch" type="button">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="all">Tous</button>
                        <button class="filter-btn" data-filter="today">Aujourd'hui</button>
                        <button class="filter-btn" data-filter="week">Cette semaine</button>
                        <button class="filter-btn" data-filter="month">Ce mois</button>
                    </div>
                </div>
            </section>

            <!-- ============================================================
            TABLEAU DES ANALYSES
            ============================================================ -->
            <section class="section table-section">
                <div class="table-card">
                    <div class="table-header">
                        <h3>Liste des analyses</h3>
                        <span class="table-count" id="resultCount">12 analyses</span>
                    </div>
                    <div class="table-wrapper">
                        <table class="modern-table" id="analysisTable">
                            <thead>
                                <tr>
                                    <th>URL</th>
                                    <th>Date</th>
                                    <th>Score</th>
                                    <th>LCP</th>
                                    <th>INP</th>
                                    <th>CLS</th>
                                    <th>État</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <!-- Les données seront injectées par JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- ===== PAGINATION ===== -->
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            <span>Affichage de <strong id="startCount">1</strong> à <strong id="endCount">10</strong> sur <strong id="totalCount">12</strong> analyses</span>
                        </div>
                        <div class="pagination-controls">
                            <button class="page-btn" id="prevPage" disabled>
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <div class="page-numbers" id="pageNumbers">
                                <!-- Généré par JS -->
                            </div>
                            <button class="page-btn" id="nextPage">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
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

    </div>

    <script src="../assets/js/history.js"></script>
</body>
</html>
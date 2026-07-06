/**
 * WebScore History — history.js
 * Gestion de la page d'historique des analyses
 */

(function() {
    'use strict';

    // ============================================================
    // 1. DONNÉES FICTIVES
    // ============================================================
    const analysesData = [
        { id: 1, url: 'exemple-boutique.fr/collection-ete', date: '28 juin 2026', score: 94, lcp: '2.1s', inp: '132ms', cls: '0.08', status: 'good' },
        { id: 2, url: 'exemple-blog.fr/article-performance', date: '27 juin 2026', score: 78, lcp: '3.2s', inp: '245ms', cls: '0.15', status: 'medium' },
        { id: 3, url: 'exemple-produits.fr/nouvelle-collection', date: '26 juin 2026', score: 88, lcp: '2.4s', inp: '180ms', cls: '0.06', status: 'good' },
        { id: 4, url: 'exemple-contact.fr/page-contact', date: '25 juin 2026', score: 67, lcp: '4.1s', inp: '380ms', cls: '0.28', status: 'poor' },
        { id: 5, url: 'exemple-tarifs.fr/offres-premium', date: '24 juin 2026', score: 91, lcp: '1.8s', inp: '110ms', cls: '0.04', status: 'good' },
        { id: 6, url: 'exemple-entreprise.fr/qui-sommes-nous', date: '23 juin 2026', score: 73, lcp: '3.5s', inp: '280ms', cls: '0.18', status: 'medium' },
        { id: 7, url: 'exemple-services.fr/assistance', date: '22 juin 2026', score: 82, lcp: '2.8s', inp: '210ms', cls: '0.12', status: 'medium' },
        { id: 8, url: 'exemple-boutique.fr/panier', date: '21 juin 2026', score: 96, lcp: '1.6s', inp: '95ms', cls: '0.03', status: 'good' },
        { id: 9, url: 'exemple-blog.fr/tendances-2026', date: '20 juin 2026', score: 58, lcp: '5.2s', inp: '450ms', cls: '0.35', status: 'poor' },
        { id: 10, url: 'exemple-produits.fr/meilleures-offres', date: '19 juin 2026', score: 85, lcp: '2.6s', inp: '190ms', cls: '0.09', status: 'good' },
        { id: 11, url: 'exemple-contact.fr/faq', date: '18 juin 2026', score: 69, lcp: '3.9s', inp: '320ms', cls: '0.22', status: 'medium' },
        { id: 12, url: 'exemple-tarifs.fr/abonnements', date: '17 juin 2026', score: 92, lcp: '1.9s', inp: '105ms', cls: '0.05', status: 'good' }
    ];

    // ============================================================
    // 2. DOM ELEMENTS
    // ============================================================
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const tableBody = document.getElementById('tableBody');
    const resultCount = document.getElementById('resultCount');
    const startCount = document.getElementById('startCount');
    const endCount = document.getElementById('endCount');
    const totalCount = document.getElementById('totalCount');
    const prevPage = document.getElementById('prevPage');
    const nextPage = document.getElementById('nextPage');
    const pageNumbers = document.getElementById('pageNumbers');

    // ============================================================
    // 3. SIDEBAR
    // ============================================================
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('collapsed');
            
            const icon = this.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.className = 'fas fa-chevron-right';
            } else {
                icon.className = 'fas fa-chevron-left';
            }
            
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
    }

    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
        if (sidebarToggle) {
            const icon = sidebarToggle.querySelector('i');
            icon.className = 'fas fa-chevron-right';
        }
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    function handleResize() {
        if (window.innerWidth > 768) {
            overlay.classList.remove('active');
            sidebar.classList.remove('open');
            document.body.style.overflow = '';
        }
    }
    window.addEventListener('resize', handleResize);

    // ============================================================
    // 4. VARIABLES D'ÉTAT
    // ============================================================
    let currentFilter = 'all';
    let searchQuery = '';
    let currentPage = 1;
    const itemsPerPage = 5;

    // ============================================================
    // 5. FILTRAGE ET RECHERCHE
    // ============================================================
    function getFilteredData() {
        let filtered = [...analysesData];
        
        // Filtre par date
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        
        switch(currentFilter) {
            case 'today':
                filtered = filtered.filter(item => {
                    const itemDate = new Date(item.date.split(' ').reverse().join('/'));
                    return itemDate >= today;
                });
                break;
            case 'week':
                const weekStart = new Date(today);
                weekStart.setDate(weekStart.getDate() - 7);
                filtered = filtered.filter(item => {
                    const itemDate = new Date(item.date.split(' ').reverse().join('/'));
                    return itemDate >= weekStart;
                });
                break;
            case 'month':
                const monthStart = new Date(today);
                monthStart.setMonth(monthStart.getMonth() - 1);
                filtered = filtered.filter(item => {
                    const itemDate = new Date(item.date.split(' ').reverse().join('/'));
                    return itemDate >= monthStart;
                });
                break;
            default:
                break;
        }
        
        // Recherche
        if (searchQuery.trim()) {
            const query = searchQuery.toLowerCase().trim();
            filtered = filtered.filter(item => 
                item.url.toLowerCase().includes(query)
            );
        }
        
        return filtered;
    }

    // ============================================================
    // 6. RENDU DU TABLEAU
    // ============================================================
    function renderTable() {
        const filtered = getFilteredData();
        const totalItems = filtered.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        
        if (currentPage > totalPages) currentPage = totalPages || 1;
        
        const start = (currentPage - 1) * itemsPerPage;
        const end = Math.min(start + itemsPerPage, totalItems);
        const pageItems = filtered.slice(start, end);
        
        // Mettre à jour le compteur
        resultCount.textContent = `${totalItems} analyse${totalItems > 1 ? 's' : ''}`;
        totalCount.textContent = totalItems;
        startCount.textContent = totalItems > 0 ? start + 1 : 0;
        endCount.textContent = end;
        
        // Générer les lignes du tableau
        if (pageItems.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                        <i class="fas fa-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                        Aucune analyse trouvée
                    </td>
                </tr>
            `;
        } else {
            tableBody.innerHTML = pageItems.map(item => `
                <tr>
                    <td>
                        <div class="url-cell">
                            <i class="fas fa-link"></i>
                            <span title="${item.url}">${item.url}</span>
                        </div>
                    </td>
                    <td>${item.date}</td>
                    <td><span class="score-badge ${item.status}">${item.score}</span></td>
                    <td class="metric-cell">${item.lcp}</td>
                    <td class="metric-cell">${item.inp}</td>
                    <td class="metric-cell">${item.cls}</td>
                    <td>
                        <span class="status-dot ${item.status}"></span>
                        ${item.status === 'good' ? 'Bon' : item.status === 'medium' ? 'Moyen' : 'À améliorer'}
                    </td>
                    <td>
                        <div class="actions-cell">
                            <button class="action-btn view" data-id="${item.id}">Voir</button>
                            <button class="action-btn compare" data-id="${item.id}">Comparer</button>
                            <button class="action-btn delete" data-id="${item.id}">Supprimer</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }
        
        // Mettre à jour la pagination
        renderPagination(totalPages);
        
        // Attacher les événements aux boutons d'action
        attachActionEvents();
    }

    // ============================================================
    // 7. PAGINATION
    // ============================================================
    function renderPagination(totalPages) {
        pageNumbers.innerHTML = '';
        
        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.className = `page-number ${i === currentPage ? 'active' : ''}`;
            btn.textContent = i;
            btn.addEventListener('click', () => {
                currentPage = i;
                renderTable();
            });
            pageNumbers.appendChild(btn);
        }
        
        prevPage.disabled = currentPage <= 1;
        nextPage.disabled = currentPage >= totalPages;
    }

    prevPage.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    });

    nextPage.addEventListener('click', () => {
        const filtered = getFilteredData();
        const totalPages = Math.ceil(filtered.length / itemsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            renderTable();
        }
    });

    // ============================================================
    // 8. FILTRES
    // ============================================================
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.dataset.filter;
            currentPage = 1;
            renderTable();
        });
    });

    // ============================================================
    // 9. RECHERCHE
    // ============================================================
    searchInput.addEventListener('input', function() {
        searchQuery = this.value;
        clearSearch.classList.toggle('visible', this.value.length > 0);
        currentPage = 1;
        renderTable();
    });

    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        searchQuery = '';
        this.classList.remove('visible');
        currentPage = 1;
        renderTable();
        searchInput.focus();
    });

    // ============================================================
    // 10. ACTIONS
    // ============================================================
    function attachActionEvents() {
        // Boutons Voir
        document.querySelectorAll('.action-btn.view').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                const item = analysesData.find(a => a.id === id);
                if (item) {
                    console.log(`📊 Voir l'analyse ${id}: ${item.url}`);
                    // window.location.href = `analysis-details.php?id=${id}`;
                }
            });
        });

        // Boutons Comparer
        document.querySelectorAll('.action-btn.compare').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                const item = analysesData.find(a => a.id === id);
                if (item) {
                    console.log(`📈 Comparer l'analyse ${id}: ${item.url}`);
                    // window.location.href = `compare.php?id=${id}`;
                }
            });
        });

        // Boutons Supprimer
        document.querySelectorAll('.action-btn.delete').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                if (confirm(`Voulez-vous vraiment supprimer l'analyse de ${analysesData.find(a => a.id === id)?.url} ?`)) {
                    const index = analysesData.findIndex(a => a.id === id);
                    if (index > -1) {
                        analysesData.splice(index, 1);
                        renderTable();
                        console.log(`🗑️ Analyse ${id} supprimée`);
                    }
                }
            });
        });
    }

    // ============================================================
    // 11. KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        // Ctrl + F : Focus sur la recherche
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            searchInput.focus();
        }
        
        // Escape : Effacer la recherche
        if (e.key === 'Escape' && document.activeElement === searchInput) {
            clearSearch.click();
        }
    });

    // ============================================================
    // 12. INITIALIZATION
    // ============================================================
    renderTable();
    console.log('📊 WebScore History initialized');
    console.log(`📈 ${analysesData.length} analyses chargées`);

})();
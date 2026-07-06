/**
 * WebScore Dashboard — JavaScript
 * Gestion de la sidebar, du score, du graphique et des interactions
 */

(function() {
    'use strict';

    // ============================================================
    // 1. SIDEBAR
    // ============================================================
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');

    // Toggle sidebar (collapse/expand)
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

    // Restore sidebar state
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
        if (sidebarToggle) {
            const icon = sidebarToggle.querySelector('i');
            icon.className = 'fas fa-chevron-right';
        }
    }

    // Mobile menu toggle
    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        });
    }

    // Close sidebar on overlay click
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // Handle resize
    function handleResize() {
        if (window.innerWidth > 768) {
            overlay.classList.remove('active');
            sidebar.classList.remove('open');
            document.body.style.overflow = '';
        }
    }
    window.addEventListener('resize', handleResize);

    // ============================================================
    // 2. NAVIGATION ACTIVE
    // ============================================================
    const navLinks = document.querySelectorAll('.sidebar-nav ul li a');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#') {
                e.preventDefault();
            }
            
            const allItems = document.querySelectorAll('.sidebar-nav ul li');
            allItems.forEach(item => item.classList.remove('active'));
            
            const parentLi = this.closest('li');
            if (parentLi) {
                parentLi.classList.add('active');
            }
            
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // ============================================================
    // 3. SCORE GAUGE
    // ============================================================
    function renderGauge(score) {
        const circle = document.getElementById('gaugeValue');
        if (!circle) return;
        
        const radius = 52;
        const circumference = 2 * Math.PI * radius;
        const offset = circumference * (1 - score / 100);

        circle.style.strokeDasharray = String(circumference);
        circle.style.strokeDashoffset = String(circumference);
        
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                circle.style.strokeDashoffset = String(offset);
            });
        });

        // Set color based on score
        let color = '#2e9d6f';
        let statusText = 'Excellent';
        let statusClass = 'good';
        
        if (score < 50) {
            color = '#b54a4a';
            statusText = 'Critique';
            statusClass = 'poor';
        } else if (score < 70) {
            color = '#d4a34b';
            statusText = 'Moyen';
            statusClass = 'medium';
        } else if (score < 90) {
            color = '#7fc29b';
            statusText = 'Correct';
            statusClass = 'good';
        } else {
            color = '#2e9d6f';
            statusText = 'Excellent';
            statusClass = 'good';
        }
        
        circle.style.stroke = color;
        
        const scoreNumber = document.getElementById('scoreNumber');
        if (scoreNumber) scoreNumber.textContent = score;
        
        const statusBadge = document.querySelector('.score-status .status-badge');
        if (statusBadge) {
            statusBadge.textContent = statusText;
            statusBadge.className = 'status-badge ' + statusClass;
        }
    }

    // ============================================================
    // 4. CHART.JS
    // ============================================================
    function initChart() {
        const ctx = document.getElementById('performanceChart');
        if (!ctx) return;
        
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(46, 157, 111, 0.3)');
        gradient.addColorStop(0.5, 'rgba(46, 157, 111, 0.1)');
        gradient.addColorStop(1, 'rgba(46, 157, 111, 0)');

        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['22 juin', '23 juin', '24 juin', '25 juin', '26 juin', '27 juin', '28 juin'],
                datasets: [{
                    label: 'Score',
                    data: [72, 68, 81, 74, 88, 79, 86],
                    borderColor: '#2e9d6f',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#2e9d6f',
                    pointBorderColor: '#141e1a',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        backgroundColor: '#141e1a',
                        titleColor: '#e0f0e8',
                        bodyColor: '#b0dac8',
                        borderColor: '#253b32',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return 'Score: ' + context.parsed.y + '/100';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 50,
                        max: 100,
                        grid: {
                            color: 'rgba(37, 59, 50, 0.4)',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#8ba89e',
                            stepSize: 10,
                            font: {
                                size: 11,
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: '#8ba89e',
                            font: {
                                size: 11,
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                animation: {
                    duration: 800,
                }
            }
        });
    }

    // ============================================================
    // 5. METRIC CARDS - Click handlers
    // ============================================================
    function initMetricCards() {
        const metricCards = document.querySelectorAll('.metric-card');
        metricCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Si le clic est sur le bouton, on ne fait rien (le bouton a son propre handler)
                if (e.target.classList.contains('metric-btn')) return;
                
                const metric = this.getAttribute('data-metric');
                if (metric) {
                    window.location.href = 'analysis-details.php?metric=' + metric;
                }
            });
            
            // Bouton "Voir les détails"
            const btn = card.querySelector('.metric-btn');
            if (btn) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const metric = this.getAttribute('data-metric');
                    if (metric) {
                        window.location.href = 'analysis-details.php?metric=' + metric;
                    }
                });
            }
        });
    }

    // ============================================================
    // 6. VIEW BUTTONS - Table
    // ============================================================
    function initViewButtons() {
        const viewBtns = document.querySelectorAll('.view-btn');
        viewBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                // Simuler une navigation
                console.log('🔍 Voir les détails de l\'analyse');
                // window.location.href = 'analysis-details.php?id=...';
            });
        });
    }

    // ============================================================
    // 7. ACTION BUTTONS
    // ============================================================
    function initActionButtons() {
        const actionBtns = document.querySelectorAll('.action-btn');
        actionBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                // Simuler une navigation
                console.log('🎯 Voir le plan d\'optimisation');
                // window.location.href = 'optimization-details.php';
            });
        });
    }

    // ============================================================
    // 8. TABLE "Tout voir" BUTTON
    // ============================================================
    function initTableButton() {
        const tableBtn = document.querySelector('.table-btn');
        if (tableBtn) {
            tableBtn.addEventListener('click', function() {
                console.log('📊 Voir toutes les analyses');
                // window.location.href = 'history.php';
            });
        }
    }

    // ============================================================
    // 9. KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        // Alt + S pour toggle sidebar
        if (e.altKey && e.key === 's') {
            e.preventDefault();
            if (sidebarToggle) {
                sidebarToggle.click();
            }
        }
    });

    // ============================================================
    // 10. INITIALIZATION
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        // Score (exemple: 86)
        renderGauge(86);
        
        // Chart
        initChart();
        
        // Interactions
        initMetricCards();
        initViewButtons();
        initActionButtons();
        initTableButton();
        
        console.log('🚀 WebScore Dashboard initialized');
    });

})();
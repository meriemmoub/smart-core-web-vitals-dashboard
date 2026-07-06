/**
 * WebScore New Analysis — new-analysis.js
 * Gestion de la page de nouvelle analyse
 */

(function() {
    'use strict';

    // ============================================================
    // 1. DOM ELEMENTS
    // ============================================================
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const urlInput = document.getElementById('urlInput');
    const clearBtn = document.getElementById('clearBtn');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const loadingBar = document.getElementById('loadingBar');

    // ============================================================
    // 2. SIDEBAR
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
    // 3. URL INPUT
    // ============================================================
    urlInput.addEventListener('input', function() {
        if (this.value.length > 0 && this.value !== 'https://') {
            clearBtn.classList.add('visible');
        } else {
            clearBtn.classList.remove('visible');
        }
    });

    clearBtn.addEventListener('click', function() {
        urlInput.value = 'https://';
        urlInput.focus();
        this.classList.remove('visible');
    });

    urlInput.addEventListener('focus', function() {
        if (this.value === 'https://') {
            this.select();
        }
    });

    // ============================================================
    // 4. VALIDATION URL
    // ============================================================
    function isValidUrl(string) {
        try {
            const url = new URL(string);
            return url.protocol === 'http:' || url.protocol === 'https:';
        } catch (_) {
            return false;
        }
    }

    function showError(message) {
        const oldError = document.querySelector('.error-message');
        if (oldError) oldError.remove();
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.style.cssText = `
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            padding: 0.6rem 1rem;
            background: rgba(181, 74, 74, 0.15);
            border: 1px solid #b54a4a;
            border-radius: var(--radius-sm);
            color: #e68a8a;
            font-size: 0.85rem;
            animation: fadeIn 0.3s ease;
        `;
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        const formGroup = document.querySelector('.form-group');
        formGroup.appendChild(errorDiv);
        
        // Animation d'entrée
        errorDiv.style.opacity = '0';
        errorDiv.style.transform = 'translateY(-10px)';
        requestAnimationFrame(() => {
            errorDiv.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            errorDiv.style.opacity = '1';
            errorDiv.style.transform = 'translateY(0)';
        });
        
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.style.opacity = '0';
                errorDiv.style.transform = 'translateY(-10px)';
                setTimeout(() => errorDiv.remove(), 300);
            }
        }, 4000);
    }

    // ============================================================
    // 5. ANALYZE BUTTON
    // ============================================================
    analyzeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        const url = urlInput.value.trim();
        
        if (!url || url === 'https://') {
            urlInput.focus();
            urlInput.style.borderColor = '#b54a4a';
            urlInput.style.boxShadow = '0 0 0 4px rgba(181, 74, 74, 0.2)';
            
            urlInput.style.animation = 'shake 0.5s ease';
            setTimeout(() => {
                urlInput.style.animation = '';
            }, 500);
            
            showError('Veuillez saisir une URL valide');
            return;
        }
        
        if (!isValidUrl(url)) {
            urlInput.focus();
            urlInput.style.borderColor = '#b54a4a';
            urlInput.style.boxShadow = '0 0 0 4px rgba(181, 74, 74, 0.2)';
            showError('Veuillez saisir une URL valide (ex: https://www.exemple.com)');
            return;
        }
        
        urlInput.style.borderColor = '';
        urlInput.style.boxShadow = '';
        
        startAnalysis(url);
    });

    // ============================================================
    // 6. START ANALYSIS
    // ============================================================
    function startAnalysis(url) {
        loadingOverlay.classList.add('active');
        loadingBar.style.width = '0%';
        
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 90) {
                progress = 90;
                clearInterval(interval);
            }
            loadingBar.style.width = progress + '%';
        }, 300);
        
        setTimeout(() => {
            loadingBar.style.width = '100%';
            
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 500);
        }, 2500);
    }

    // ============================================================
    // 7. ENTER KEY
    // ============================================================
    urlInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            analyzeBtn.click();
        }
    });

    // ============================================================
    // 8. HISTORY BUTTONS
    // ============================================================
    const historyBtns = document.querySelectorAll('.history-btn');
    historyBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.history-card');
            const urlSpan = card.querySelector('.history-url span');
            if (urlSpan) {
                const url = 'https://' + urlSpan.textContent;
                urlInput.value = url;
                urlInput.focus();
                urlInput.select();
                
                // Animation highlight
                const mainCard = document.querySelector('.main-card');
                mainCard.style.borderColor = '#2e9d6f';
                mainCard.style.boxShadow = '0 0 40px rgba(46, 157, 111, 0.15)';
                setTimeout(() => {
                    mainCard.style.borderColor = '';
                    mainCard.style.boxShadow = '';
                }, 2000);
            }
        });
    });

    // ============================================================
    // 9. KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        if (e.altKey && e.key === 'ArrowLeft') {
            e.preventDefault();
            window.location.href = 'dashboard.php';
        }
        
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            analyzeBtn.click();
        }
        
        if (e.altKey && e.key === 'n') {
            e.preventDefault();
            urlInput.focus();
            urlInput.select();
        }
    });

    // ============================================================
    // 10. INITIALIZATION
    // ============================================================
    console.log('🚀 WebScore New Analysis initialized');
    console.log('💡 Raccourcis: Alt+N focus URL, Ctrl+Enter analyser');

})();
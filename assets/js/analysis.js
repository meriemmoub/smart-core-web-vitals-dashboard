/**
 * WebScore Analysis — analysis.js
 * Gestion de la page de détail d'une métrique Core Web Vitals
 */

(function() {
    'use strict';

    // ============================================================
    // 1. CHECKLIST - Toggle interactif
    // ============================================================
    const checklistItems = document.querySelectorAll('.checklist-item');
    
    checklistItems.forEach(item => {
        // Ajouter un effet de clic pour marquer comme complété
        item.addEventListener('click', function() {
            const icon = this.querySelector('i');
            
            // Basculer entre carré vide et carré coché
            if (icon.classList.contains('fa-square')) {
                icon.className = 'fas fa-check-square';
                this.style.borderLeft = '3px solid var(--green)';
                this.style.background = 'rgba(46, 157, 111, 0.1)';
                
                // Animation de validation
                const span = this.querySelector('span');
                if (span) {
                    span.style.textDecoration = 'line-through';
                    span.style.color = 'var(--text-muted)';
                }
            } else {
                icon.className = 'fas fa-square';
                this.style.borderLeft = 'none';
                this.style.background = '';
                
                const span = this.querySelector('span');
                if (span) {
                    span.style.textDecoration = 'none';
                    span.style.color = '';
                }
            }
        });
    });

    // ============================================================
    // 2. CODE BLOCK - Copy to clipboard (optionnel)
    // ============================================================
    const codeBlock = document.querySelector('.code-block');
    
    if (codeBlock) {
        // Ajouter un bouton de copie
        const copyBtn = document.createElement('button');
        copyBtn.className = 'copy-btn';
        copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copier';
        copyBtn.style.cssText = `
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--bg-hover);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.3rem 0.8rem;
            border-radius: var(--radius-sm);
            font-size: 0.7rem;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
        `;
        
        copyBtn.addEventListener('mouseenter', function() {
            this.style.background = 'var(--border-color)';
            this.style.color = 'var(--text-primary)';
        });
        
        copyBtn.addEventListener('mouseleave', function() {
            this.style.background = 'var(--bg-hover)';
            this.style.color = 'var(--text-muted)';
        });
        
        copyBtn.addEventListener('click', function() {
            const code = codeBlock.querySelector('code');
            if (code) {
                const text = code.textContent;
                navigator.clipboard.writeText(text).then(() => {
                    this.innerHTML = '<i class="fas fa-check"></i> Copié !';
                    this.style.color = 'var(--green-bright)';
                    
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-copy"></i> Copier';
                        this.style.color = 'var(--text-muted)';
                    }, 2000);
                }).catch(() => {
                    // Fallback pour les navigateurs sans clipboard
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                    
                    this.innerHTML = '<i class="fas fa-check"></i> Copié !';
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-copy"></i> Copier';
                    }, 2000);
                });
            }
        });
        
        // S'assurer que le code-block a position: relative
        codeBlock.style.position = 'relative';
        codeBlock.appendChild(copyBtn);
    }

    // ============================================================
    // 3. BACK BUTTON - Animation
    // ============================================================
    const backBtn = document.querySelector('.back-btn');
    if (backBtn) {
        backBtn.addEventListener('mouseenter', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'translateX(-4px)';
                icon.style.transition = 'transform 0.2s ease';
            }
        });
        
        backBtn.addEventListener('mouseleave', function() {
            const icon = this.querySelector('i');
            if (icon) {
                icon.style.transform = 'translateX(0)';
            }
        });
    }

    // ============================================================
    // 4. SMOOTH SCROLL for anchor links (optionnel)
    // ============================================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ============================================================
    // 5. KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        // Alt + ← : Retour au Dashboard
        if (e.altKey && e.key === 'ArrowLeft') {
            e.preventDefault();
            window.location.href = 'dashboard.php';
        }
        
        // Escape : Retour au Dashboard (si pas de modal)
        if (e.key === 'Escape') {
            const modal = document.querySelector('.modal-overlay');
            if (!modal || !modal.classList.contains('active')) {
                window.location.href = 'dashboard.php';
            }
        }
    });

    // ============================================================
    // 6. PAGE VISIBILITY - Analytics (optionnel)
    // ============================================================
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            // Page cachée
            console.log('📊 Page analysis cachée');
        } else {
            // Page visible
            console.log('📊 Page analysis visible');
        }
    });

    // ============================================================
    // 7. INITIALIZATION
    // ============================================================
    console.log('📊 WebScore Analysis page initialized');
    
    // Récupérer le nom de la métrique depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const metric = urlParams.get('metric') || 'lcp';
    console.log(`📈 Métrique actuelle : ${metric.toUpperCase()}`);

})();
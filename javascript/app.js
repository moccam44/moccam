/**
 * Moccam - JavaScript principal
 * Gestion de la sidebar responsive et des interactions de base
 */

$(document).ready(function() {
    // ============================================
    // Gestion du menu hamburger (mobile)
    // ============================================

    const $mobileMenu = $('#mobile-menu');
    const $hamburgerMenu = $('#hamburger-menu');
    const $body = $('body');

    // Créer l'overlay pour fermer le menu mobile en cliquant à l'extérieur
    const $overlay = $('<div class="sidebar-overlay"></div>');
    $body.append($overlay);

    // Ouvrir / fermer le menu mobile
    $hamburgerMenu.on('click', function(e) {
        e.stopPropagation();
        $mobileMenu.toggleClass('open');
        $overlay.toggleClass('active');
    });

    // Fermer le menu mobile
    function closeMobileMenu() {
        $mobileMenu.removeClass('open');
        $overlay.removeClass('active');
    }

    // Fermer le menu mobile en cliquant sur l'overlay
    $overlay.on('click', closeMobileMenu);

    // Fermer le menu mobile après un clic sur un lien
    $('#mobile-menu .nav-link').on('click', function(e) {
        $('#mobile-menu .nav-link').removeClass('active');
        $(this).addClass('active');
        closeMobileMenu();
    });

    // Fermer le menu mobile en cliquant à l'extérieur sur mobile
    $(document).on('click', function(e) {
        if ($(window).width() < 992) {
            if (!$mobileMenu.is(e.target) && $mobileMenu.has(e.target).length === 0 &&
                !$(e.target).closest('#hamburger-menu').length) {
                closeMobileMenu();
            }
        }
    });
    
    // ============================================
    // Gestion du champ de recherche rapide
    // ============================================
    
    const $quickSearch = $('#quick-search');
    
    // Effet de focus/blur pour le champ de recherche
    $quickSearch.on('focus', function() {
        $(this).closest('.input-group').addClass('focused');
    });
    
    $quickSearch.on('blur', function() {
        $(this).closest('.input-group').removeClass('focused');
    });
    
    // Exemple : Recherche en temps réel (à adapter avec ton backend)
    $quickSearch.on('input', function() {
        const searchTerm = $(this).val().trim();
        
        if (searchTerm.length >= 2) {
            // Ici, tu pourrais appeler une API ou filtrer un tableau local
            console.log('Recherche:', searchTerm);
            // Exemple : filterTable(searchTerm);
        }
    });
    
    // ============================================
    // Gestion des liens de la sidebar
    // ============================================
    
    $('.sidebar-nav .nav-link').on('click', function(e) {
        // Retirer la classe active de tous les liens
        $('.sidebar-nav .nav-link').removeClass('active');

        // Ajouter la classe active au lien cliqué
        $(this).addClass('active');
    });

    // Gestion des liens du menu principal (desktop)
    $('.main-nav .nav-link').on('click', function(e) {
        $('.main-nav .nav-link').removeClass('active');
        $(this).addClass('active');
    });
    
    // ============================================
    // Gestion de l'icône de connexion
    // ============================================
    
    $('#login-btn').on('click', function() {
        // Exemple : Afficher une modale de connexion
        console.log('Ouvrir la modale de connexion');
        // Tu pourrais utiliser Bootstrap Modal ici
        // $('#loginModal').modal('show');
    });
    
    // ============================================
    // Gestion du redimensionnement de la fenêtre
    // ============================================
    
    $(window).on('resize', function() {
        // Si on passe en mode desktop (> 992px), fermer le menu mobile
        if ($(window).width() >= 992) {
            closeMobileMenu();
        }
    });

    // Sécurité : fermer le menu mobile dès que le viewport repasse en desktop
    const desktopQuery = window.matchMedia('(min-width: 992px)');
    const onViewportChange = function(e) {
        if (e.matches) {
            closeMobileMenu();
        }
    };
    if (desktopQuery.addEventListener) {
        desktopQuery.addEventListener('change', onViewportChange);
    } else if (desktopQuery.addListener) {
        desktopQuery.addListener(onViewportChange);
    }
    
    // ============================================
    // Fonctions utilitaires
    // ============================================
    
    /**
     * Filtre un tableau HTML en fonction d'un terme de recherche
     * @param {string} searchTerm - Terme à rechercher
     * @param {string} tableSelector - Sélecteur jQuery du tableau
     */
    function filterTable(searchTerm, tableSelector = 'table') {
        const $table = $(tableSelector);
        const $rows = $table.find('tbody tr');
        
        $rows.each(function() {
            const $row = $(this);
            let found = false;
            
            // Rechercher dans toutes les cellules
            $row.find('td').each(function() {
                const text = $(this).text().toLowerCase();
                if (text.includes(searchTerm.toLowerCase())) {
                    found = true;
                    return false; // Sortir de la boucle each
                }
            });
            
            // Afficher ou masquer la ligne
            $row.toggle(found);
        });
    }
    
    // ============================================
    // Initialisation
    // ============================================

    // Masquer le menu mobile au chargement, quelle que soit la largeur
    $mobileMenu.removeClass('open');
    $overlay.removeClass('active');
    if ($(window).width() >= 992) {
        closeMobileMenu();
    }
    
    console.log('Moccam initialisé avec succès !');
});

// ============================================
// Fonctions globales (accessibles depuis le HTML)
// ============================================

/**
 * Ouvre le menu mobile
 */
function openMobileMenu() {
    $('#mobile-menu').addClass('open');
    $('.sidebar-overlay').addClass('active');
}

/**
 * Ferme le menu mobile
 */
function closeMobileMenu() {
    $('#mobile-menu').removeClass('open');
    $('.sidebar-overlay').removeClass('active');
}

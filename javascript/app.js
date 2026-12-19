/**
 * Moccam - JavaScript principal
 */

var globs={}; // infos globales accessibles dans tout le script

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
    const $formQuickSearch = $('#form-quick-search');
    
    // Effet de focus/blur pour le champ de recherche
    $quickSearch.on('focus', function() {
        $(this).closest('.input-group').addClass('focused');
    });
    
    $quickSearch.on('blur', function() {
        $(this).closest('.input-group').removeClass('focused');
    });

    // ============================================
    // Bouton on/off de la recherche sémantique (IA)
    // ============================================

    const $toggleAiSearch = $('#toggle-ai-search');
    
    // toogle recherche par mots / recherche IA
    $toggleAiSearch.on('click', function() {
        const $btn = $(this);
        const active = $btn.toggleClass('active').hasClass('active');
        $btn.attr('aria-pressed', active ? 'true' : 'false');
        $btn.attr('title', active
            ? 'Désactiver la recherche sémantique (IA)'
            : 'Activer la recherche sémantique (IA)');
        // active === true  -> recherche sémantique par comparaison d'embeddings
        // active === false -> recherche classique par mots-clés
    });
    
    // lancer la recherche simple
    $formQuickSearch.on('submit', function() {
        let q=$quickSearch.val();
        let s="simpleQuery";
        if ($("#toggle-ai-search").attr("aria-pressed") == "true") {
           s="semanticQuery";
        }
        appelWS(s, {q:q}, "template")
        .done(function(html) {
            $('#zone_main').html(html);
            globs["last_recherche"]=html;
        })
        .fail(function(xhr) {
            $('#zone_mail').html('<p class="erreur">Erreur de chargement</p>');
        });
        event.preventDefault(); // pour bloquer l'éxécution du formulaire
    });
    
    
   
    
    // Exemple : Recherche en temps réel (à adapter avec ton backend)
    /**
    $quickSearch.on('input', function() {
        const searchTerm = $(this).val().trim();
        
        if (searchTerm.length >= 2) {
            // Ici, tu pourrais appeler une API ou filtrer un tableau local
            console.log('Recherche:', searchTerm);
            // Exemple : filterTable(searchTerm);
        }
    });
    **/
    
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

// ============================================
// appels ws
// ============================================

// usage : appelWS('simpleQuery', { q: 'malraux' }, 'template').done(...)
function appelWS(service, params, output) {
    return $.ajax({
        url: 'ws.php',
        method: 'GET',
        data: Object.assign({ service: service, output: output }, params)
    });
}

 

// aller à la page (liste de notices)
function goPage (page) {
    appelWS("goPage", {page:page}, "template")
        .done(function(html) {
            $('#zone_main').html(html);
            globs["last_recherche"]=html;
        })
        .fail(function(xhr) {
            $('#zone_mail').html('<p class="erreur">Erreur de chargement</p>');
        });
}

// aller à la notice (liste de notices)
function goNotice (idx) {
    appelWS("goNotice", {idx:idx}, "template")
        .done(function(html) {
            $('#zone_main').html(html);
        })
        .fail(function(xhr) {
            $('#zone_mail').html('<p class="erreur">Erreur de chargement</p>');
        });
}

function afficheNotice (id, idx) {
    appelWS("afficheNotice", {id:id, idx:idx}, "template")
    .done(function(html) {
        $('#zone_main').html(html);
    })
    .fail(function(xhr) {
        $('#zone_mail').html('<p class="erreur">Erreur de chargement</p>');
    });
    
}

function setAffichage (affichage, idx) {
    appelWS("setAffichage", {affichage:affichage}, "template")
    .done(function(html) {
        goNotice(idx);
    })
    .fail(function(xhr) {
        $('#zone_mail').html('<p class="erreur">Erreur de chargement</p>');
    });
    
}

function affiche_last_recherche() {
    $('#zone_main').html(globs["last_recherche"]);
}







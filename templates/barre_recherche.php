        <!-- Barre de recherche -->
        <div class="header-content d-flex align-items-center justify-content-between px-3">
            <!-- Logo à gauche -->
            <div class="logo d-flex align-items-center">
                <i class="bi bi-book me-2"></i>
                <span class="app-name">Moccam</span>
            </div>

            <!-- Champ de recherche rapide + lien recherche avancée collé à droite -->
            <div class="search-area d-flex align-items-center flex-grow-1 mx-3">
                <div class="search-container flex-grow-1">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               id="quick-search"
                               class="form-control border-0"
                               placeholder="Recherche rapide...">
                    </div>
                </div>
                <a href="#" id="advanced-search-link" class="advanced-search-link d-none d-sm-inline ms-2">
                    Recherche avancée
                </a>
            </div>

            <!-- Menu hamburger (visible uniquement sur mobile) + icône de connexion -->
            <div class="header-actions d-flex align-items-center">
                <button id="hamburger-menu" class="btn btn-link text-white d-lg-none me-2">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <button id="login-btn" class="btn btn-link text-white">
                    <i class="bi bi-person-circle fs-4"></i>
                </button>
            </div>
        </div>

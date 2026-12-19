        <!-- Barre de recherche -->
        <div class="header-content d-flex align-items-center justify-content-between px-3">
            <!-- Logo à gauche -->
            <div class="logo d-flex align-items-center">
                <i class="bi bi-book me-2"></i>
                <span class="app-name">Moccam</span>
            </div>

            <!-- Champ de recherche rapide avec bascule recherche IA -->
            <div class="search-area d-flex align-items-center flex-grow-1 mx-3">
                <div class="search-container flex-grow-1">
                    <form id="form-quick-search" action="bidon.php">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               id="quick-search"
                               class="form-control border-0"
                               placeholder="Recherche rapide...">
                        <button type="button"
                                id="toggle-ai-search"
                                class="btn btn-outline-secondary border-0"
                                title="Activer / désactiver la recherche sémantique (IA)"
                                aria-pressed="false">
                            <i class="bi bi-stars"></i>
                            <span class="visually-hidden">Recherche IA</span>
                        </button>
                    </div>
                    </form>
                </div>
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

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moccam - Gestion Bibliographique</title>

    <!-- Bootstrap 5 CSS (pour le responsive et les composants modernes) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- jQuery UI CSS (pour les interactions) -->
    <link href="https://code.jquery.com/ui/1.13.2/themes/base/theme.css" rel="stylesheet">

    <!-- CSS personnalisé -->
    <link href="../css/style.css?v=20261206b" rel="stylesheet">
</head>
<body>
    <!-- Bandeau principal : barre de recherche + barre de menu -->
    <header class="header">
<?php include __DIR__ . '/barre_recherche.php'; ?>
<?php include __DIR__ . '/barre_menu.php'; ?>
    </header>

    <!-- Conteneur principal -->
    <div class="main-container d-flex">
<?php include __DIR__ . '/barre_laterale.php'; ?>

        <!-- Contenu principal -->
        <main class="content flex-grow-1 p-4">
            <div class="container-fluid" id="zone_main">
<?php include __DIR__ . '/blank.php'; ?>
            </div>
        </main>
    </div>

<?php include __DIR__ . '/pied_page.php'; ?>

    <!-- jQuery + jQuery UI -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- Bootstrap JS (pour les composants comme les modales) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript personnalisé -->
    <script src="../javascript/app.js?v=20261206b"></script>
</body>
</html>

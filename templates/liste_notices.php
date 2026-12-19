          

<h2 class="mb-4">Liste des notices</h2>

                <!-- Barre de pagination -->
                <nav class="mb-3 d-flex justify-content-center align-items-center" aria-label="Pagination des résultats">
                    <div class="btn-group" role="group" aria-label="Navigation entre les pages">
                        <button type="button" class="btn btn-outline-primary" title="Première page" onclick="goPage('first')">
                            <i class="bi bi-chevron-double-left"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Page précédente" onclick="goPage('previous')">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span class="btn btn-outline-secondary disabled" aria-live="polite">
                            <span id="page-courante"><?PHP print($retour["page"])  ?></span>/<span id="nb-pages-total"><?PHP print($retour["nb_pages"])  ?></span>
                        </span>
                        <button type="button" class="btn btn-outline-primary" title="Page suivante" onclick="goPage('next')">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Dernière page" onclick="goPage('last')">
                            <i class="bi bi-chevron-double-right"></i>
                        </button>
                    </div>
                </nav>

                <!-- Tableau des notices -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Notices</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">Titre</th>
                                        <th scope="col">Auteur principal</th>
                                        <th scope="col">Éditeur</th>
                                        <th scope="col">Année d'édition</th>
                                        <th scope="col">Collection</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php


foreach ($retour["notices"] as $notice) :
?>
                                    <tr data-id="<?php echo htmlspecialchars((string)($notice['ID'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" class="clic_affiche_notice" onclick="afficheNotice(<?php echo htmlspecialchars((string)($notice['ID'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars((string)($notice['idx'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>);">
                                        <td class="text-center" style="width: 80px;">
                                            <img src="<?php print (get_imagette($notice['EAN'], array("size"=>"small"))); ?>"
                                                 title="Couverture : <?php echo htmlspecialchars($notice['titre'], ENT_QUOTES, 'UTF-8'); ?>"
                                                 class="img-thumbnail" style="width: 57px; height: 75px; object-fit: cover;">
                                        </td>
                                        <td><?php echo htmlspecialchars($notice['titre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($notice['auteur'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($notice['editeur'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($notice['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($notice['collection'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary action-add-panier me-1"
                                                    title="Ajouter au panier"
                                                    data-titre="<?php echo htmlspecialchars($notice['titre'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger action-retirer-panier"
                                                    title="Retirer du panier"
                                                    data-titre="<?php echo htmlspecialchars($notice['titre'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <i class="bi bi-cart-dash"></i>
                                            </button>
                                        </td>
                                    </tr>
<?php
endforeach;
?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

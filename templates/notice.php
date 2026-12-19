
<h2 class="mb-4">Notice détaillée</h2>

                <!-- Bouton retour + barre de pagination sur la même ligne -->
                <div class="mb-3 d-flex align-items-center">
                    <button type="button" class="btn btn-outline-secondary" title="Retour à la liste" onclick="affiche_last_recherche()">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </button>
                    <button type="button" class="btn btn-outline-secondary" title="Affichage marc" onclick="setAffichage('unimarc', <?php print ($retour["idx"]); ?>)">
                         Affichage marc
                    </button>

                    <!-- Barre de pagination -->
                    <nav class="flex-grow-1 d-flex justify-content-center align-items-center" aria-label="Pagination des notices">
                    <div class="btn-group" role="group" aria-label="Navigation entre les notices">
                        <button type="button" class="btn btn-outline-primary" title="Première notice" onclick="goNotice('first')">
                            <i class="bi bi-chevron-double-left"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Notice précédente" onclick="goNotice('previous')">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span class="btn btn-outline-secondary disabled" aria-live="polite">
                            Notice <span id="notice-courante"><?php print ($retour["idx"]+1); ?></span> sur <span id="nb-notices-total"><?php print ($retour["nb_notices"]); ?></span>
                        </span>
                        <button type="button" class="btn btn-outline-primary" title="Notice suivante" onclick="goNotice('next')">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Dernière notice" onclick="goNotice('last')">
                            <i class="bi bi-chevron-double-right"></i>
                        </button>
                    </div>
                    </nav>
                </div>

                <!-- Détail de la notice : image à gauche, informations à droite.
                     Sur petit écran, l'image passe SOUS les informations (classes order-*). -->
                <div class="row">
                    <!-- Image de couverture -->
                    <div class="col-12 col-md-4 order-2 order-md-1 text-center mb-3">
                        <img src="<?php print (get_imagette($retour["infos"]["EAN"], array("size"=>"medium"))); ?>"
                             title="<?php print ($retour["infos"]["titre"]); ?>"
                             class="img-thumbnail"
                             style="width: 240px; height: 240px; object-fit: cover;">
                    </div>

                    <!-- Informations de la notice -->
                    <div class="col-12 col-md-8 order-1 order-md-2">
                        <h3 class="fw-bold"><?php print ($retour["infos"]["titre"]); ?></h3>
                        <h5 class="text-muted mb-4"><?php print ($retour["infos"]["auteur_affichage"]); ?></h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <tbody>
                                    <tr>
                                        <th scope="row" class="w-25 bg-light">Titres</th>
                                        <td>
                                        <?PHP
                                        foreach ($retour["infos"]["titres"] as $titre) {
                                            print ("$titre <br>");
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <!----------------------->
                                    <?PHP if (count($retour["infos"]["auteurs_affichage"])>=1) { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Auteurs</th>
                                        <td>
                                        <?PHP
                                        foreach ($retour["infos"]["auteurs_affichage"] as $auteur) {
                                            print ("$auteur <br>");
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    
                                    <?PHP if ($retour["infos"]["nom_editeur"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Éditeur</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["nom_editeur"]);
                                        if ($retour["infos"]["lieu_editeur"] != "") {
                                            print (" (".$retour["infos"]["lieu_editeur"].")");
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    
                                    <?PHP if ($retour["infos"]["date_editeur"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Date</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["date_editeur"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    
                                    <?PHP if ($retour["infos"]["collection"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Collection</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["collection"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["pagination"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Pagination</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["pagination"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["format"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Format</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["format"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["langue_texte"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Langue du texte</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["langue_texte"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["langue_origine"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Langue d'origine</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["langue_origine"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["EAN"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">EAN</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["EAN"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["prix"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">prix</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["prix"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if ($retour["infos"]["resume"] != "") { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Résumé</th>
                                        <td>
                                        <?PHP
                                        print ($retour["infos"]["resume"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if (count($retour["infos"]["sujets"])>=1) { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Sujets</th>
                                        <td>
                                        <?PHP
                                        foreach ($retour["infos"]["sujets"] as $sujet) {
                                            print ("$sujet <br>");
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                    <?PHP if (count($retour["infos"]["deweys"])>=1) { ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light">Deweys</th>
                                        <td>
                                        <?PHP
                                        foreach ($retour["infos"]["deweys"] as $dewey) {
                                            print ("$dewey <br>");
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <?PHP } ?>
                                    <!----------------------->
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

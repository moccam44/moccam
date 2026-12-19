
<h2 class="mb-4">Notice UNIMARC</h2>

                <!-- Bouton retour + barre de pagination sur la même ligne -->
                <div class="mb-3 d-flex align-items-center">
                    <button type="button" class="btn btn-outline-secondary" title="Retour à la liste" onclick="affiche_last_recherche()">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </button>
                    
                    <button type="button" class="btn btn-outline-secondary" title="Affiche public" onclick="setAffichage('public', <?php print ($retour["idx"]); ?>)">
                         Affichage public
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
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    <!---------- LABEL ------------->
                                    <tr>
                                        <th scope="row" class="w-25 bg-light">Label</th>
                                        <td>
                                        <?PHP
                                        print ($retour["json"]["label"]);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    <!----------------------->
                                    <?PHP foreach ($retour["json"]["champs"] as $champ) { // pour chaque champ
                                        $tag=$champ["tag"];
                                        $id1=$champ["id1"];
                                        $id2=$champ["id2"];
                                        $valeur_champ=$champ["valeur"];
                                        $ss_champs=$champ["sous_champs"];
                                        $str_ss_champs="";
                                        if ($valeur_champ != "") {
                                            $str_ss_champs.=$valeur_champ."<br>";
                                        }
                                        foreach ($ss_champs as $ss_champ) {
                                            $code=$ss_champ["code"];
                                            $valeur=$ss_champ["valeur"];
                                            $str_ss_champs.="$".$code." : ".$valeur."<br>\n";
                                        }

                                    ?>
                                    
                                    <tr>
                                        <th scope="row" class="bg-light"><?PHP print($tag);  ?></th>
                                        <td>
                                        <?PHP
                                        print ("$id1 $id2 <br>");
                                        print ($str_ss_champs);
                                        ?>
                                        </td>
                                    </tr>
                                    
                                    
                                    <?PHP } // fin du pour chaque champ  ?>

                                    <!----------------------->
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

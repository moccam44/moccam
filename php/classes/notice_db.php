<?php

class notice_db {
    function prepara_data ($infos) {
        $retour=array();
        $retour=$infos; // beaucoup d'infos ne bougent pas
        $retour["titres"]=implode (" | ", $retour["titres"]);
        $retour["auteurs"]=implode (" | ", $retour["auteurs"]);
        $retour["sujets"]=implode (" | ", $retour["sujets"]);
        if (is_array($retour["categories"])) {
            $retour["categories"]=implode (" | ", $retour["categories"]);
        }
        $retour["embedding"]=json_encode($retour["embedding"]);
        $retour= secure_sql($retour);
        return ($retour);

    }
    
  
    function add ($infos) {
        $infos=$this->prepara_data($infos);
        extract($infos);
        try {
            $sql = "insert into notices values (NULL, '$EAN', '$titre', '$titres', '$auteur', '$auteurs', '$nom_editeur', '$date_editeur_int', '$collection', '$serie', '$ID_serie', '$tome', '$sujets', '$resume', '$tousmots', '$categories', '$json', VEC_FromText('$embedding'), '$qualite', '$origine', '$type_doc', '$public', now(), now(), '$date_embedding', 0)";   
            sql_query($sql);
        } catch (mysqli_sql_exception $e){
            print ("<b>Erreur SQL</b><br>\n");
            print ($sql."<br> \n ");
        }
    }
    
    function get ($parametres) {
        //print_r($parametres);
        $retour=array();
        $criteres=$parametres["criteres"];
        $tris=$parametres["tris"];
        $page=$parametres["page"];
        $retour["page"]=$page;
        $nb=$parametres["nb"];
        $bool_count=$parametres["bool_count"];
        $infos=$this->get_infos($parametres["infos"]);
      
        $sql_criteres="";
        foreach ($criteres as $idx_critere => $critere) {
            $sql_criteres.=$this->critere_2_sql($critere, $idx_critere);
        }
        
        $sql_tris="";
        foreach ($tris as $idx_tri => $tri) {
            $sql_tris.=$this->tri_2_sql($tri, $idx_tri);
        }
        
        $limit=$this->get_limit($page, $nb);
        
        // si il faut trouver le nb total de notices (hors pagination)
        if ($bool_count === true) {
            $sql2="SELECT count(*) from notices $sql_criteres";
            try {
                $resultat=sql_query($sql2);
                $lignes=mysqli_fetch_all($resultat, MYSQLI_NUM);
                $retour["nb_notices"]=$lignes[0][0];
                $retour["nb_pages"]=ceil($retour["nb_notices"] / $nb);
                
            } catch (Exception $ex) {
                $retour["erreur"]="erreur sql : $sql2";
            }
        } else {
            $retour["nb_notices"]=$_SESSION["last_recherche"]["nb_notices"];
            $retour["nb_pages"]=$_SESSION["last_recherche"]["nb_pages"];
        }
        
        $sql="SELECT $infos from notices $sql_criteres $sql_tris $limit";
       //print ($sql);
        try {
            //print ($sql);
            $resultat=sql_query($sql);
            $retour["notices"]=mysqli_fetch_all($resultat, MYSQLI_ASSOC);
            $idx_notice=((int)$page-1)*(int)$nb;
            foreach ($retour["notices"] as $cpt => $bidon) {
                $retour["notices"][$cpt]["idx"]=$idx_notice+$cpt;
            }
            
            
        } catch (Exception $ex) {
            $retour["erreur"]="erreur sql : $sql2";
        }
        return ($retour);

        
    }
    
    function critere_2_sql ($critere, $idx_critere) {
        $sql="";
        $critere["valeur"]= secure_sql($critere["valeur"]);
        if($critere["booleen"] == "") {
            $critere["booleen"]="AND";
        }
        if ($idx_critere > 0) {
            $sql.=" ".$critere["booleen"]." ";
        } else {
            $sql.=" WHERE ";
        }
        if ($critere["type"] === "embedding") {
            $embedding=new embedding();
            $vector=$embedding->getEmbedding($critere["valeur"]);
            $vector_str=json_encode($vector);
            $sql.="VEC_DISTANCE(embedding, VEC_FromText('$vector_str')) <= ".$GLOBALS["conf"]["embedding_limite_min"]." ";
        } elseif ($critere["type"] === "fulltext") {
            $chaine=$this->prepare_fulltext($critere["valeur"], "");
            $sql.=" MATCH (".$critere["champ"].") AGAINST ('".$chaine."' IN BOOLEAN MODE )";
        } elseif ($critere["type"] === "xxx") {
            
        } else {
            $operateur=$this->type_recherche_2_operateur($critere["type"]);
            if ($critere["guillemets"] === false) {
                $sql.=$critere["champ"]." $operateur ".$critere["valeur"]." ";
            } else {
                $sql.=$critere["champ"]." $operateur '".$critere["valeur"]."' ";
            }
        }
        
        return ($sql);
    }
    
    function tri_2_sql ($tri, $idx_tri) {
        $sql="";
        $tris_permis=array("titre", "auteur", "date", "embedding");
        if ($idx_tri > 0) {
            $sql.=", ";
        } else {
            $sql.=" ORDER BY ";
        }
        if ($tri["type"] == "embedding") {
            $embedding=new embedding();
            $vector=$embedding->getEmbedding($tri["valeur"]);
            $vector_str=json_encode($vector);
            $sql.="VEC_DISTANCE(embedding, VEC_FromText('$vector_str')) ";
        } else if (in_array($tri["type"], $tris_permis)) {
            $sql.=" ".$tri["type"]." ";
        } else {
            die ("tri ".$tri["type"]." non autorisé");
        } 
        return ($sql);
    }
    
    function prepare_fulltext($chaine, $mode) {
        $liste=explode(" ", $chaine);
        $nb_mots=count($liste);
        $phrase="";
        foreach ($liste as $idx=>$mot) {
            if ($mot == "") {
                continue;
            } else {
                $mot="+".$mot;
            } 
            $phrase.=$mot." ";
        }
        return ($phrase);
        
    }
    
    function type_recherche_2_operateur ($type_recherche) {
        $types=array("str_egal" =>"=", "int_egal" =>"=", "egal" =>"=","inf"=>"<", "inf_egal"=>"<=", "sup"=>">", "sup_egal"=>">=", "is_null"=>"=", "is_not_null"=>"!=", "non_egal"=>"!=");
        if (isset($types[$type_recherche])) {
            return($types[$type_recherche]);
        }
        return ($type_recherche);
    }
    
    function get_limit ($page, $nb) {
        if ($page=="") {
            $page=1;
        }
        if ($nb=="") {
            $nb=$GLOBALS["conf"]["nb_resultats_par_page"];
        }
        $debut=((int)$page-1)*(int)$nb;
        $limit=" LIMIT $debut, $nb";
        return ($limit);
    }
    
    function get_infos ($infos) {
        $retour="";
        $infos_autorisees=array("ID", "EAN", "titre", "titres", "auteur", "auteurs", "editeur", "date", "collection", "serie", "ID_serie", "tome", "sujets", "resume", "tousmots", "categories", "json", "embedding", "qualite", "origine", "type_doc", "public", "date_import", "date_modif", "date_embedding", "cpt_download");
        if ($infos == "") {
            return " * ";
        }
        foreach ($infos as $info) {
            if (in_array($info, $infos_autorisees)) {
                if ($retour === "") {
                    $retour.=" $info";
                } else {
                    $retour.=", $info";
                }
            }
        }
        $retour.=" ";
        return ($retour);
    }
    
    function recherche_simple ($q, $parametres=array()) {
        $criteres=array();
        $criteres[]=array("type"=>"fulltext", "valeur"=>$q, "champ"=>"tousmots");
        $tris=array();
        $tris[]=array("type"=>"titre");
        if ($parametres["page"] == "") {
            $parametres["page"]=1;
        }
        if ($parametres["nb"] == "") {
            $parametres["nb"]=$GLOBALS["conf"]["nb_resultats_par_page"];
        }

        $infos=array("titre", "auteur", "ID", "EAN", "editeur", "date", "collection", "resume");
        $requete=array("criteres"=>$criteres, "tris"=>$tris, "page"=>$parametres["page"], "nb"=>$parametres["nb"], "infos"=>$infos, "bool_count"=>true);
        $resultats=$this->get($requete);
        $_SESSION["last_recherche"]=$requete;
        $_SESSION["last_recherche"]["nb_notices"]=$resultats["nb_notices"];
        $_SESSION["last_recherche"]["nb_pages"]=$resultats["nb_pages"];
        return ($resultats);
    }
    
    function recherche_semantique ($q, $parametres=array()) {
        $criteres=array();
        $criteres[]=array("type"=>"embedding", "valeur"=>$q, "champ"=>"tousmots");
        $tris=array();
        $tris[]=array("type"=>"embedding", "valeur"=>$q);
        if ($parametres["page"] == "") {
            $parametres["page"]=1;
        }
        if ($parametres["nb"] == "") {
            $parametres["nb"]=$GLOBALS["conf"]["nb_resultats_par_page"];
        }

        $infos=array("titre", "auteur", "ID", "EAN", "editeur", "date", "collection", "resume");
        $requete=array("criteres"=>$criteres, "tris"=>$tris, "page"=>$parametres["page"], "nb"=>$parametres["nb"], "infos"=>$infos, "bool_count"=>true);
        $resultats=$this->get($requete);
        $_SESSION["last_recherche"]=$requete;
        $_SESSION["last_recherche"]["nb_notices"]=$resultats["nb_notices"];
        $_SESSION["last_recherche"]["nb_pages"]=$resultats["nb_pages"];
        return ($resultats);
    }
    
    function get_notice_by_id ($ID) {
        $criteres=array();
        $criteres[]=array("type"=>"egal", "valeur"=>$ID, "champ"=>"ID");
        $requete=array("criteres"=>$criteres);
        $resultats=$this->get($requete);
        if (isset($resultats["notices"][0])) {
            return($resultats["notices"][0]);
        } else {
            return (array());
        }
    }
    
    function get_notice_by_idx ($idx) {
        if (! isset($_SESSION["last_recherche"])) {
            return ("");
        }
        $tmp=$_SESSION["last_recherche"];
        $tmp["nb"]=1;
        $tmp["page"]=$idx+1;
        $tmp["infos"]=array("ID", "json");
        $resultats=$this->get($tmp);
        $_SESSION["last_recherche"]["last_idx"]=$idx; // on mémorise le derneir idx affiché
        //print_r($resultats);
        return ($resultats);

    }
    
    function go_page ($page=1) {
        if (! isset($_SESSION["last_recherche"])) {
            return ("");
        }
        if ($page=="first") {
            $page=1;
        } elseif ($page=="last") {
            $page=$_SESSION["last_recherche"]["nb_pages"];
        } elseif ($page=="next") {
            $page=$_SESSION["last_recherche"]["page"]+1;
        } elseif ($page=="previous") {
            $page=$_SESSION["last_recherche"]["page"]-1;
        }
        if ($page < 1) {
            $page=1;
        }
        if ($page > $_SESSION["last_recherche"]["nb_pages"]) {
            $page=$_SESSION["last_recherche"]["page"];
        }
        $_SESSION["last_recherche"]["page"]=$page;
        $_SESSION["last_recherche"]["bool_count"]=false; // pas besoin de recompter le nb de résultats
        $resultats=$this->get($_SESSION["last_recherche"]);
        return ($resultats);
        
    }
    
    function go_notice ($idx=0) {
        if (! isset($_SESSION["last_recherche"])) {
            return ("");
        }
        if ($idx=="first") {
            $idx=0;
        } elseif ($idx=="last") {
            $idx=$_SESSION["last_recherche"]["nb_notices"]-1;
        } elseif ($idx=="next") {
            $idx=$_SESSION["last_recherche"]["last_idx"]+1;
        } elseif ($idx=="previous") {
            $idx=$_SESSION["last_recherche"]["last_idx"]-1;
        }
        if ($idx < 0) {
            $idx=0;
        }
        if ($idx >= $_SESSION["last_recherche"]["nb_notices"]) {
            $idx=$_SESSION["last_recherche"]["nb_notices"]-1;
        }
        $_SESSION["last_recherche"]["last_idx"]=$idx;
        $_SESSION["last_recherche"]["bool_count"]=false; // pas besoin de recompter le nb de résultats
        
        $resultats=$this->get_notice_by_idx($idx);
        return ($resultats);
        
    }
    
    
    
    
    
    
    
    
    
    
} // fin de la classe
?>

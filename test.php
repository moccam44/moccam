<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
header('Content-type: text/html; charset=UTF-8');
//header('Content-type: text/html; charset=iso-8859-1');
include_once ("conf/conf.php");
include_once ("conf/listes.php");

include_once ("php/classes/marc.php");
include_once ("php/classes/iso5426.php");
include_once ("php/classes/notice_marc.php");
include_once ("php/classes/notice.php");
include_once ("php/classes/embedding.php");
include_once ("php/classes/notice_db.php");

include_once ("php/fonctions/listes.php");
include_once ("php/fonctions/util.php");
include_once ("php/fonctions/sql_util.php");

include_once("php/scripts/init_sql.php");

$bool_affiche_notice=$_REQUEST["bool_affiche_notice"];

print ("debut <br> \n");

if ($_REQUEST["q"] != "") {
    print ("requete : ".$request["q"]);
    $notice_db=new notice_db();
    $criteres=array();
    $criteres[]=array("type"=>$_REQUEST["t"], "valeur"=>$_REQUEST["q"], "champ"=>"tousmots");
    $tris=array();
    if ($_REQUEST["t"]==="embedding") {
        $tris[]=array("type"=>"embedding", "valeur"=>$_REQUEST["q"]);
    }
    $requete=array("criteres"=>$criteres, "tris"=>$tris, "limite"=>10);
    $resultats=$notice_db->get($requete);
    //print_r($resultat);
    print ("<br><br><br>\n");
    foreach ($resultats as $resultat) {
        print ($resultat["titre"]." <br>\n".$resultat["auteur"]." <br>\n". $resultat["sujets"]." <br>\n".$resultat["resume"]." <br><br>-------------------------------------<br><br>\n");
    }
}


//init_db();
//die("");
//

/**
// initialisation de iso5426
$iso5426=new iso5426();
$iso5426->init();

try {
    $marc=new marc(array("encodage"=>"iso5426"));
    print ("ouverture de /var/marc/panier.pan <br>\n");
    $marc->setup_file("/var/marc/panier.pan");

    
    //foreach ($marc->repertoire_notices as $idx => $infos) {
        //$chaine=$marc->get_notice_from_file($idx);
        //$tableau=$marc->notice_marc_2_array(array("notice"=>$chaine));
        //print ("<br> <b> NOTICE $idx </b></br> \n");
        //print_r($tableau);
    //}
     
    
    $limite=5000;
    foreach ($marc->repertoire_notices as $idx => $infos) {
        $notice_str=$marc->get_notice_from_file($idx);
        $notice_array=$marc->notice_marc_2_array(array("notice"=>$notice_str));
        if ($bool_affiche_notice == "true") {
            print_r($notice_array);
        }

        $notice=new notice($notice_array);
        $infos=$notice->get_infos();
        
        $notice_db=new notice_db();
        $notice_db->add($infos);
        
        if ($idx >= $limite) {
            die ("limite $limite atteinte");
        }
        
        
    }
    //$notice_str=$marc->get_notice_from_file(5);
    //$notice_array=$marc->notice_marc_2_array(array("notice"=>$notice_str));
    //print_r($notice_array);
    //$notice=new notice_marc($notice_array);
    
    //print ("\n<br>titre : ".$notice->get("200", "a"));
    //$champ_200=$notice->get_champ(200);
    //print_r($champ_200);
    
    //$titre=$notice->get_ss_champ($champ_200, "a");
    //print_r($titre);
    //$notice=new notice($notice_array);
    //$notice->get_infos();
    

    
    
} catch (Exception $e) {
    print($e->getMessage());
}
**/

print ("fin <br> \n");


?>

<HTML>
    <HEAD>
        <title>
            Test new moccam
        </title>
    </HEAD>
    <BODY>
        <FORM action="test.php">
            <SELECT name="t">
                <OPTION name="embedding">embedding</OPTION>
                <OPTION name="fulltext">fulltext</OPTION>
                
            </SELECT>
            <TEXTAREA name="q" style="width:300px; height:200px;">Partir en voyage dans un pays d'Amérique du sud</TEXTAREA>
            <BUTTON type="submit" >OK</BUTTON>
                
                
                
        </FORM>
        
    </BODY>
       
    
</HTML>

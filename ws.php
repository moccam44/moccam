<?php
include_once ("php/scripts/init.php");

$service=$_REQUEST["service"];
$output=$_REQUEST["output"];
$template="";
$retour=array("error"=>"service inconnu");

if ($service=="simpleQuery") {
    $q=$_REQUEST["q"];
    $notice_db=new notice_db();
    $retour=$notice_db->recherche_simple($q);
    $template="liste_notices.php";
} elseif ($service=="semanticQuery") {
    $q=$_REQUEST["q"];
    $notice_db=new notice_db();
    $retour=$notice_db->recherche_semantique($q);
    $template="liste_notices.php";    

} elseif ($service=="goPage") {
    $page=$_REQUEST["page"];
    $notice_db=new notice_db();
    $retour=$notice_db->go_page($page);
    $template="liste_notices.php";
    
} elseif ($service=="goNotice") {
    $idx=$_REQUEST["idx"];
    $notice_db=new notice_db();
    $tmp=$notice_db->go_notice($idx);
    $json=json_decode($tmp["notices"][0]["json"], true);
    $notice=new notice($json);
    $infos=$notice->get_infos(array("bool_embedding"=>false));
    $retour=array("infos"=>$infos, "idx"=>$_SESSION["last_recherche"]["last_idx"], "nb_notices"=>$tmp["nb_notices"], "json"=>$json);
    if ($_SESSION["bool_affiche_marc"] === true) {
        $template="marc.php";
    } else {
        $template="notice.php";
    }
       
} elseif ($service=="afficheNotice") {
    $id=$_REQUEST["id"];
    $idx=$_REQUEST["idx"];
    $notice_db=new notice_db();
    $tmp=$notice_db->get_notice_by_idx($idx);
    $json=json_decode($tmp["notices"][0]["json"], true);
    $notice=new notice($json);
    $infos=$notice->get_infos(array("bool_embedding"=>false));
    $retour=array("infos"=>$infos, "idx"=>$idx, "nb_notices"=>$tmp["nb_notices"], "json"=>$json);
    if ($_SESSION["bool_affiche_marc"] === true) {
        $template="marc.php";
    } else {
        $template="notice.php";
    }
} elseif ($service=="setAffichage") {
    if ($_REQUEST["affichage"]==="public") {
        $_SESSION["bool_affiche_marc"]=false;
    } else {
        $_SESSION["bool_affiche_marc"]=true;
    }
    die("OK");
    
    
} else {
    die ("service $service inconnu");
}


if ($output=="template" AND $template != "") {
    //print_r($retour);
    include_once("templates/$template");
} else {
    $chaine= json_encode($retour, JSON_PRETTY_PRINT );
    print($chaine);
}



?>


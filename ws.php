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
    
} elseif ($service=="afficheNotice") {
    $id=$_REQUEST["id"];
    $idx=$_REQUEST["idx"];
    $notice_db=new notice_db();
    $tmp=$notice_db->get_notice_by_id($id);
    $json=json_decode($tmp["json"], true);
    
    $notice=new notice($json);
    $infos=$notice->get_infos(array("bool_embedding"=>false));
    $retour=array("infos"=>$infos);
    $template="notice.php";
    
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


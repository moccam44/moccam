<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
session_start();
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

?>
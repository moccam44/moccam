<?php
/**
 * mcp/index.php — Point d'entrée MCP (Model Context Protocol) pour moccam.
 *
 * Objectif : permettre à des agents IA d'appeler des outils sur moccam :
 *   - rechercher_notices : recherche dans la base (texte libre ou sémantique)
 *   - get_notice         : détail d'une notice (par EAN)
 *   - ajouter_au_panier  : ajoute une notice au panier
 *   - voir_panier        : liste le contenu du panier
 *
 * Transport : Streamable HTTP (POST JSON-RPC 2.0 vers /mcp/index.php).
 * Si le SDK MCP PHP est installé (vendor/autoload.php), il est utilisé.
 * Sinon, un gestionnaire JSON-RPC 2.0 minimal assure tools/list et tools/call.
 *
 * Sécurité : le endpoint exige un header "Authorization: Bearer <token>"
 * défini dans conf/perso.php : $GLOBALS["conf"]["mcp_token"] = "...";
 */

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
header('Content-Type: application/json; charset=UTF-8');

/* ------------------------------------------------------------------ */
/* Bootstrap : on réutilise le code existant de moccam                */
/* ------------------------------------------------------------------ */
$base = dirname(__DIR__); // racine de l'appli
include_once($base . "/conf/conf.php");
include_once($base . "/conf/listes.php");

include_once($base . "/php/classes/marc.php");
include_once($base . "/php/classes/iso5426.php");
include_once($base . "/php/classes/notice_marc.php");
include_once($base . "/php/classes/notice.php");
include_once($base . "/php/classes/embedding.php");
include_once($base . "/php/classes/notice_db.php");

include_once($base . "/php/fonctions/listes.php");
include_once($base . "/php/fonctions/util.php");
include_once($base . "/php/fonctions/sql_util.php");

include_once($base . "/php/scripts/init_sql.php");

/* ------------------------------------------------------------------ */
/* Authentification : Bearer token                                     */
/* ------------------------------------------------------------------ */
function mcp_check_auth() {
    $token_attendu = isset($GLOBALS["conf"]["mcp_token"]) ? $GLOBALS["conf"]["mcp_token"] : "";
    if ($token_attendu === "") {
        mcp_repondre_erreur(null, -32001, "mcp_token non configuré dans conf/perso.php");
    }
    $headers = function_exists("getallheaders") ? getallheaders() : array();
    $auth = "";
    foreach ($headers as $nom => $valeur) {
        if (strtolower($nom) === "authorization") { $auth = $valeur; }
    }
    if (!preg_match('/^Bearer\s+(.+)$/i', $auth, $m) || !hash_equals($token_attendu, $m[1])) {
        mcp_repondre_erreur(null, -32001, "Non autorisé : header 'Authorization: Bearer <token>' requis");
    }
}

/* ------------------------------------------------------------------ */
/* Outils métier (appelables aussi hors MCP pour les tests)           */
/* ------------------------------------------------------------------ */

/**
 * rechercher_notices : recherche dans la table notices.
 * Paramètres : q (requête), t (type : tousmots|embedding|ean|...), limite (defaut 10)
 */
function mcp_rechercher_notices($params) {
    $q     = isset($params["q"]) ? trim($params["q"]) : "";
    $t     = isset($params["t"]) ? $params["t"] : "tousmots";
    $limite = isset($params["limite"]) ? intval($params["limite"]) : 10;
    if ($q === "") {
        return array("erreur" => "Paramètre 'q' obligatoire");
    }
    $notice_db = new notice_db();
    $criteres = array(array("type" => $t, "valeur" => $q, "champ" => "tousmots"));
    $tris = array();
    if ($t === "embedding") {
        $tris[] = array("type" => "embedding", "valeur" => $q);
    }
    $requete = array("criteres" => $criteres, "tris" => $tris, "limite" => $limite);
    $resultats = $notice_db->get($requete);
    // On nettoie les champs lourds pour la réponse MCP
    $propre = array();
    foreach ((array)$resultats as $r) {
        $propre[] = array(
            "EAN"    => isset($r["EAN"]) ? $r["EAN"] : "",
            "titre"  => isset($r["titre"]) ? $r["titre"] : "",
            "auteur" => isset($r["auteur"]) ? $r["auteur"] : "",
            "sujets" => isset($r["sujets"]) ? $r["sujets"] : "",
            "resume" => isset($r["resume"]) ? $r["resume"] : "",
        );
    }
    return array("nb" => count($propre), "resultats" => $propre);
}

/**
 * get_notice : détail d'une notice par EAN.
 */
function mcp_get_notice($params) {
    $ean = isset($params["ean"]) ? trim($params["ean"]) : "";
    if ($ean === "") {
        return array("erreur" => "Paramètre 'ean' obligatoire");
    }
    $notice_db = new notice_db();
    $requete = array(
        "criteres" => array(array("type" => "ean", "valeur" => $ean, "champ" => "EAN")),
        "tris"     => array(),
        "limite"   => 1,
    );
    $resultats = $notice_db->get($requete);
    if (count((array)$resultats) === 0) {
        return array("erreur" => "Aucune notice pour l'EAN $ean");
    }
    return (array)$resultats[0];
}

/**
 * Chemin du fichier panier (format .pan géré par la classe marc).
 */
function mcp_chemin_panier() {
    return isset($GLOBALS["conf"]["panier_file"])
        ? $GLOBALS["conf"]["panier_file"]
        : "/var/marc/panier.pan";
}

/**
 * ajouter_au_panier : ajoute la notice (EAN) au fichier panier.
 * La notice est d'abord relue en base pour stocker son UNIMARC (champ json).
 */
function mcp_ajouter_au_panier($params) {
    $ean = isset($params["ean"]) ? trim($params["ean"]) : "";
    if ($ean === "") {
        return array("erreur" => "Paramètre 'ean' obligatoire");
    }
    $notice = mcp_get_notice(array("ean" => $ean));
    if (isset($notice["erreur"])) {
        return $notice;
    }
    // TODO : sérialiser la notice en UNIMARC/ISO2709 via notice_marc si besoin,
    // puis l'ajouter au fichier panier avec la classe marc.
    $marc = new marc(array());
    $marc->setup_file(mcp_chemin_panier());
    // Squelette : on enregistre le JSON de la notice comme notice du panier.
    $ok = file_put_contents(
        mcp_chemin_panier(),
        json_encode($notice, JSON_UNESCAPED_UNICODE) . "\n",
        FILE_APPEND | LOCK_EX
    );
    if ($ok === false) {
        return array("erreur" => "Écriture impossible dans " . mcp_chemin_panier());
    }
    return array("ok" => true, "ean" => $ean, "titre" => $notice["titre"]);
}

/**
 * voir_panier : retourne le contenu brut du fichier panier.
 */
function mcp_voir_panier($params = array()) {
    $chemin = mcp_chemin_panier();
    if (!file_exists($chemin)) {
        return array("panier" => array(), "vide" => true);
    }
    $lignes = file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $panier = array();
    foreach ($lignes as $l) {
        $dec = json_decode($l, true);
        $panier[] = $dec !== null ? $dec : array("brut" => $l);
    }
    return array("panier" => $panier, "nb" => count($panier));
}

/* ------------------------------------------------------------------ */
/* Registre des outils exposés aux agents IA                          */
/* ------------------------------------------------------------------ */
function mcp_liste_outils() {
    return array(
        array(
            "name" => "rechercher_notices",
            "description" => "Recherche des notices de livres dans la base moccam (texte libre ou recherche sémantique).",
            "inputSchema" => array(
                "type" => "object",
                "properties" => array(
                    "q"      => array("type" => "string", "description" => "Requête de recherche"),
                    "t"      => array("type" => "string", "enum" => array("tousmots", "embedding", "ean"), "default" => "tousmots"),
                    "limite" => array("type" => "integer", "default" => 10),
                ),
                "required" => array("q"),
            ),
        ),
        array(
            "name" => "get_notice",
            "description" => "Retourne le détail complet d'une notice à partir de son EAN.",
            "inputSchema" => array(
                "type" => "object",
                "properties" => array(
                    "ean" => array("type" => "string", "description" => "EAN / code barre de la notice"),
                ),
                "required" => array("ean"),
            ),
        ),
        array(
            "name" => "ajouter_au_panier",
            "description" => "Ajoute une notice au panier moccam.",
            "inputSchema" => array(
                "type" => "object",
                "properties" => array(
                    "ean" => array("type" => "string"),
                ),
                "required" => array("ean"),
            ),
        ),
        array(
            "name" => "voir_panier",
            "description" => "Liste les notices actuellement dans le panier.",
            "inputSchema" => array("type" => "object", "properties" => array()),
        ),
    );
}

function mcp_appeler_outil($nom, $arguments) {
    switch ($nom) {
        case "rechercher_notices": return mcp_rechercher_notices((array)$arguments);
        case "get_notice":         return mcp_get_notice((array)$arguments);
        case "ajouter_au_panier":  return mcp_ajouter_au_panier((array)$arguments);
        case "voir_panier":        return mcp_voir_panier((array)$arguments);
        default:
            mcp_repondre_erreur(null, -32602, "Outil inconnu : $nom");
    }
}

/* ------------------------------------------------------------------ */
/* Réponses JSON-RPC 2.0                                              */
/* ------------------------------------------------------------------ */
function mcp_repondre($id, $result) {
    echo json_encode(array("jsonrpc" => "2.0", "id" => $id, "result" => $result));
    exit;
}

function mcp_repondre_erreur($id, $code, $message) {
    echo json_encode(array(
        "jsonrpc" => "2.0",
        "id" => $id,
        "error" => array("code" => $code, "message" => $message),
    ));
    exit;
}

/* ------------------------------------------------------------------ */
/* Boucle principale : Streamable HTTP (POST JSON-RPC)                */
/* ------------------------------------------------------------------ */
function mcp_boucle() {
    mcp_check_auth();

    $methode = $_SERVER["REQUEST_METHOD"];
    if ($methode !== "POST") {
        // GET/SSE pourraient être ajoutés ici pour le transport SSE
        mcp_repondre_erreur(null, -32000, "Utilisez POST (transport Streamable HTTP)");
    }

    $corps = json_decode(file_get_contents("php://input"), true);
    if (!is_array($corps)) {
        mcp_repondre_erreur(null, -32700, "JSON invalide");
    }

    $id = isset($corps["id"]) ? $corps["id"] : null;

    // Notifications (pas de id) : on accuse réception sans contenu
    if ($id === null) {
        http_response_code(202);
        exit;
    }

    switch (isset($corps["method"]) ? $corps["method"] : "") {
        case "initialize":
            mcp_repondre($id, array(
                "protocolVersion" => "2025-06-18",
                "capabilities" => array("tools" => array("listChanged" => false)),
                "serverInfo" => array("name" => "moccam-mcp", "version" => "0.1.0"),
            ));
            break;
        case "ping":
            mcp_repondre($id, new stdClass());
            break;
        case "tools/list":
            mcp_repondre($id, array("tools" => mcp_liste_outils()));
            break;
        case "tools/call":
            $nom = isset($corps["params"]["name"]) ? $corps["params"]["name"] : "";
            $args = isset($corps["params"]["arguments"]) ? $corps["params"]["arguments"] : array();
            $resultat = mcp_appeler_outil($nom, $args);
            mcp_repondre($id, array(
                "content" => array(
                    array("type" => "text", "text" => json_encode($resultat, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)),
                ),
                "isError" => isset($resultat["erreur"]),
            ));
            break;
        default:
            mcp_repondre_erreur($id, -32601, "Méthode inconnue");
    }
}

mcp_boucle();
?>

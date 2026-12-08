<?php
/*
 * Description de c_Accueil.php
 *
 * @author joel
 * Creation 09/2024
 * Derniere MAJ 01/09/2024
 * partie controleur de la page d'accueil
 */
if ( $_SERVER["SCRIPT_FILENAME"] == __FILE__ ){
    $racine="..";
}

/*
 creation de bouton pour ajouter des points 
 */

session_start();




$fin_du_jeu = False ;
$gagnant = "" ;

if (!isset($_SESSION['joueur1'])) {
    $_SESSION['joueur1'] = 0 ;
}
if (!isset($_SESSION['joueur2'])) {
    $_SESSION['joueur2'] = 0;
}

if (isset($_POST['ajouter1']))  {
    $_SESSION['joueur1']++ ;
}

if (isset($_POST['ajouter2']))  {
    $_SESSION['joueur2']++ ;
}

/*
 * 
 * creation de l'option d'enlever des points : cause d'une erreur ou autre 
 */

if (isset($_POST['retirer1'])) {
    $_SESSION['joueur1'] = max(0 , $_SESSION['joueur1'] -1) ;
}
if (isset($_POST['retirer2'])) {
    $_SESSION['joueur2'] = max(0 , $_SESSION['joueur2'] -1) ;
}

if(isset($_POST['demarrer'])){
    $_SESSION['joueur1'] = 0 ;
    $_SESSION['joueur2'] = 0 ;
    $_SESSION['jeu1'] = 0 ;
    $_SESSION['jeu2'] = 0 ;
    
}

if(isset($_POST['stat'])){
    header("Location: index.php?action=stat");
    exit();
}

if (!isset($_SESSION['jeu1'])) {
    $_SESSION['jeu1'] = 0 ;
}
if (!isset($_SESSION['jeu2'])) {
    $_SESSION['jeu2'] = 0 ;
}

if (
    ($_SESSION['joueur1'] === 5 && $_SESSION['joueur2'] === 3) ||
    ($_SESSION['joueur1'] === 4 && $_SESSION['joueur2'] <= 2)
) {
    $_SESSION['joueur1'] = 0;
    $_SESSION['joueur2'] = 0;
    $_SESSION['jeu1']++;
}

if (
    ($_SESSION['joueur2'] === 5 && $_SESSION['joueur1'] === 3) ||
    ($_SESSION['joueur2'] === 4 && $_SESSION['joueur1'] <= 2)
) {
    $_SESSION['joueur1'] = 0;
    $_SESSION['joueur2'] = 0;
    $_SESSION['jeu2']++;
}

if (($_SESSION['joueur2'] === 4 && $_SESSION['joueur1'] === 4) )   {
    $_SESSION['joueur1'] = 3;
    $_SESSION['joueur2'] = 3;
}

if (!isset($_SESSION['set1'])) {
    $_SESSION['set1'] = 0 ;
}
if (!isset($_SESSION['set2'])) {
    $_SESSION['set2'] = 0 ;
}

if (($_SESSION['jeu1'] === 6 && $_SESSION['jeu2']<= 4) || ($_SESSION['jeu1']=== 7 && $_SESSION['jeu2'] <= 6)){
    $_SESSION['jeu1'] = 0;
    $_SESSION['jeu2'] = 0;
    $_SESSION['set1']++;
}

if (($_SESSION['jeu2'] === 6 && $_SESSION['jeu1']<= 4) || ($_SESSION['jeu2']=== 7 && $_SESSION['jeu1'] <= 6)){
    $_SESSION['jeu2'] = 0;
    $_SESSION['jeu1'] = 0;
    $_SESSION['set2']++;
}

if ($_SESSION['set1']===2) {
    $fin_du_jeu = true ;
    $gagnant = "JOUEUR 1 A GAGNE LE MATCH";
}
if ($_SESSION['set2']===2) {
    $fin_du_jeu = true ;
    $gagnant = "JOUEUR 2 A GAGNE LE MATCH";
}

$pointsMap = [0 => 0, 1 => 15, 2 => 30, 3 => 40, 4 => "40A"];

$_SESSION['score1'] = $pointsMap[$_SESSION['joueur1']]?? 0;
$_SESSION['score2'] = $pointsMap[$_SESSION['joueur2']]?? 0;


include_once"$racine/vue/entete.html.php";
include_once"$racine/vue/vueMatch.php";
include_once"$racine/vue/pied.html.php";


?>


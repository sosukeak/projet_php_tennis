<?php

/*
 * Description de c_Accueil.php
 *
 * @author joel
 * Creation 09/2024
 * Derniere MAJ 01/09/2024
 * partie controleur de la page d'accueil
 */
if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    $racine = "..";
}

/*
  creation de bouton pour ajouter des points
 */
session_start();

<<<<<<< HEAD
if (isset($_POST['Valider'])) {
    if (isset($_POST['joueur1name']) && isset($_POST['joueur1name'])) {
        if ($_POST['joueur1name'] === "" && $_POST['joueur2name'] === "") {
            $_SESSION['joueur1name'] = $_POST['joueur1name'];
            $_SESSION['joueur2name'] = $_POST['joueur2name'];
            $msg = "Joueurs enregistrés";
        } else {
            $msg = "veuillez saisir les Joueurs";
        }
    } else {
        $msg = "veuillez saisir les Joueurs";
    }
    ;
}



<<<<<<< HEAD
=======
/*
 * cree un truc pour convertir les points 
 */


/*
 * systeme de point et conversion des points
 */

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
    $_SESSION['joueur1'] = 0;
    $_SESSION['joueur2'] = 0;
}



$pointsMap = [0 => 0, 1 => 15, 2 => 30, 3 => 40, 4 => "40A"];

$_SESSION['score1'] = $pointsMap[$_SESSION['joueur1']];
$_SESSION['score2'] = $pointsMap[$_SESSION['joueur2']];

>>>>>>> 1736180 (Mise à jour de c_Accueil.php)

include_once"$racine/vue/entete.html.php";
include_once"$racine/vue/vueAccueil.php";
include_once"$racine/vue/pied.html.php";
=======



>>>>>>> 98b69ff (modif kalvin )
?>


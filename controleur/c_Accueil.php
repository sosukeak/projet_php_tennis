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


$valide = False ;
if (isset($_POST['Valider'])) {
    if (isset($_POST['joueur1name'], $_POST['joueur2name'])) {
        $j1 = trim($_POST['joueur1name']);
        $j2 = trim($_POST['joueur2name']);

        if ($j1 !== "" && $j2 !== "") {
            $_SESSION['joueur1name'] = $j1;
            $_SESSION['joueur2name'] = $j2;
            $msg = "Joueurs enregistrés";
            $valide = True ;
        } else {
            $msg = "Veuillez saisir les deux joueurs";

        }
    } else {
        $msg = "Veuillez saisir les joueurs";

    }
}

include_once"$racine/vue/entete.html.php";
include_once"$racine/vue/vueAccueil.php";
include_once"$racine/vue/pied.html.php";





?>


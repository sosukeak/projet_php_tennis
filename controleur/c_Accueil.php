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


if (isset($_POST['Valider'])) {
    $_SESSION['joueur1name'] = trim($_POST['joueur1name'] ?? '');
    $_SESSION['joueur2name'] = trim($_POST['joueur2name'] ?? '');
    $msg = "Joueurs enregistrés";
}




include_once"$racine/vue/entete.html.php";
include_once"$racine/vue/vueAccueil.php";
include_once"$racine/vue/pied.html.php";
?>


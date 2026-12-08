<?php
/*
 * Description de vueAccueil.php
 *
 * @author joel , kalvin 
 * Creation 09/2024
 * Derniere MAJ 14/09/2026
 * partie affichage de la page d'accueil
 */
if ( $_SERVER["SCRIPT_FILENAME"] == __FILE__ ){
    $racine="..";
}

echo "<h1>Enregistrement des joueurs</h1> ";
?>
<?php 

if($valide === True ){
    echo '<div style="display: inline-block;border: 2px solid green; background-color: #e8f5e9; color: green; padding: 10px; border-radius: 5px;">' . htmlspecialchars($msg) . '</div>';

}

?>



<form action="./?action=enregistrer" method="POST">
    </br></br>
    <label>joueur 1 :</label> <input type="text" name="joueur1name" id="joueur1name" value="" size="30"/></br></br>
    <label>joueur 2 : </label><input type="text" name="joueur2name" id="joueur2name" value="" size="30"/></br></br>    
    <input type="submit" value="Valider" name="Valider"/>
    <input type="reset"  value="Effacer" name="Effacer" />
    <a href='./?action=match'>commencer le match</a>
    <br />
</form>





 

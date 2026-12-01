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
<<<<<<< HEAD
<span id="alerte">
    <?php if (isset($msg)){
            echo $msg;
    }?>
</span>
=======

<?php 
      
        
?>



<!-- faut faire les bouttons des deux joueurs -->
<p>Score joueur1 : <?= $_SESSION['score1'] ?? 0 ?><br><?= $_SESSION['jeu1'] ?? 0 ?></p>
<br><br><br>
<p>Score joueur2 : <?= $_SESSION['score2'] ?? 0 ?><br><?= $_SESSION['jeu2'] ?? 0 ?></p>

>>>>>>> 98b69ff (modif kalvin )
<form action="./?action=enregistrer" method="POST">
    </br></br>
    <label>joueur 1 :</label> <input type="text" name="joueur1name" id="joueur1name" value="" size="30"/></br></br>
    <label>joueur 2 : </label><input type="text" name="joueur2name" id="joueur2name" value="" size="30"/></br></br>    
    <input type="submit" value="Valider" name="Valider"/>
    <input type="reset"  value="Effacer" name="Effacer" />
    <a href='./?action=match'>commencer le match</a>
    <br />
</form>
<div id="horloge"></div>

<script>
    function afficherheure() {
        const mtn = new Date();
        const formath = mtn.toLocaleTimeString('fr-FR', { hour:'2-digit',minute:'2-digit',second:'2-digit' });
        document.getElementById('horloge').textContent = formath ;
    }
    
    setInterval(afficherheure,50) ;
    
    
</script>    

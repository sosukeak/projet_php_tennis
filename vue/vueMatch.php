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
?>

<?php 
      
        
?>



<!-- faut faire les bouttons des deux joueurs -->
<p>
    Score <?= htmlspecialchars($_SESSION['joueur1name'] ?? 'Joueur 1') ?> : 
    <?= htmlspecialchars(($_SESSION['score1'] ?? 0)) ?><br>
    Jeux : <?= htmlspecialchars(($_SESSION['jeu1'] ?? 0)) ?><br>
    set : <?= htmlspecialchars(($_SESSION['set1'] ?? 0)) ?>
</p>

<p>
    Score <?= htmlspecialchars($_SESSION['joueur2name'] ?? 'Joueur 2') ?> : 
    <?= htmlspecialchars(($_SESSION['score2'] ?? 0)) ?><br>
    Jeux : <?= htmlspecialchars(($_SESSION['jeu2'] ?? 0)) ?><br>
    set : <?= htmlspecialchars(($_SESSION['set2'] ?? 0)) ?>
</p>


<form action="./?action=match" method="POST">
        </br></br> 
       <!-- joueur numero 1 --> 
        <button type="submit" name="ajouter1" value="1"> ajouter le point</button>
        <button type="submit" name="retirer1" value="1"> annuler le point  </button>
        <br><br><br><!-- donner de l'air -->
        
        <!-- joueur numero 2 -->
        <button type="submit" name="ajouter2" value="1"> ajouter le point</button>
        <button type="submit" name="retirer2" value="1"> annuler le point  </button>
        
        <br><br><br>
        <button type='submit' name='demarrer' value="True">Démarrage du jeu</button>
        <button type='submit' name='stat' value="True">Statistique du match </button>
        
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

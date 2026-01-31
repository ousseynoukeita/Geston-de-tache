<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Gestion</title>
    <link rel="stylesheet" href="gestion.css">

</head>
<body>

<?php  
    $personne_a_modifier = null;
    $liste_tache = [];

    $fichier ='taches.json';
    if (file_exists($fichier)) {
        $liste_tache = json_decode(file_get_contents($fichier), true);
    }
    else{
        $liste_tache = [];
    }
    
    if (isset($_POST['ajouter'])) { 
        $tache=[
            'titre' => $_POST['titre'],
            'description' => $_POST['description'],
            'statut' => $_POST['statut']
        ];

            //condition pour la modification 
        if (isset($_GET['modi']) ) {
            $delete = $_GET['modi'];
            // modification de la personne
            $liste_tache[$delete] = $tache;
        } else {
            // Ajouter la personne au tableau
            $liste_tache[] = $tache;
        }

        file_put_contents($fichier , json_encode($liste_tache , JSON_PRETTY_PRINT));
        header('location:gestion des taches.php');
         }

        // pour la modification 
        if (isset($_GET['modi'])){
            $delete = $_GET['modi'];
            $personne_a_modifier = $liste_tache[$delete];
        }   
        
        //Suppression
        if (isset($_GET['delete'])){
            $delete = $_GET['delete'];
            array_splice($liste_tache,$delete,1);
            $new_json = json_encode($liste_tache ,JSON_PRETTY_PRINT);
            file_put_contents("taches.json" , $new_json);
            header('location:gestion des taches.php');
        }


?>

<h2><b><i>Gestion des taches</h2>
<fieldset>
    <form method="post">
        <h3>Ajouter une tache</h3>
        <label for="titre">Titre</label>
        <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['titre'] : '' ?>" type="text" name="titre" id="titre" required>

        <label for="description">Description</label>
        <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['description'] : '' ?> " name="description" id="description">

        <label for="statut">Statut</label>
        <select name="statut" id="statut">
            <option class = "en_cours "value="En cours">En cours</option>
            <option value="Terminee">Terminee</option>
        </select>
        <button type="submit" name="ajouter">Ajouter la tache</button>
    </form>
</fieldset>


<h3><b><i>Liste des taches</i></b></h3>
<div class="tache">
    <?php  foreach($liste_tache as $key => $tache) { ?> 
    <div class = "carte">
        <h4 class="titre"><?= $tache['titre']?></h4>
        <P class="descript"><?= $tache['description']?></P>
        <p class = "statut"><?= $tache['statut'] ?></p>

        <a href="?modi=<?= $key ?>" name="modifier" class="modifier">Modifier</a>
        <a  onclick="return confirm('Voullez vous supprimer cette tache ?')"href="?delete=<?= $key?>" class="supprimer">Supprimer</a>
         
    </div>
    <?php } ?>
</div>
</body>
</html>
<?php
include("config.php");
$id=$_GET['id'];
$resultat = mysqli_query($conn,
"select * from etudiants where id='$id' ");
$etudiant = mysqli_fetch_assoc($resultat);
if (isset ($_POST['modifier']))
    {
        $nom=$_POST['nom'];
        $postnom= $_POST['postnom'];
        $prenom = $_POST['prenom'];
        $age = $_POST['age'];
        $filiere = $_POST['filiere'];
        mysqli_query($conn,"update etudiants set nom='$nom',
        postnom='$postnom',
        prenom='$prenom',
        age='$age',filiere='$filiere' where id='$id'");
        header("Location:index.php");
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Modifier etudiant</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="formulaire">
            <h2>modifier un etudiant</h2>
            <form method="POST">
                <input type="text" name="nom" value="<?php echo $etudiant['nom']; ?>" required >
                <input type="text" name="postnom" value="<?php echo $etudiant['postnom']; ?>" required >
                <input type="text" name="prenom" value="<?php echo $etudiant['prenom']; ?>" required >
                <input type="number" name="age" value="<?php echo $etudiant['age']; ?>" required >
                <input type="text" name="filiere" value="<?php echo $etudiant['filiere']; ?>" required >
                <button type="submit" name="modifier" value="modifier">Modifier</button>
            </form>

        </div>
        
    </body>
    </html>
<?php
include("config.php");
if (isset($_POST['ajouter']))
    {
        $nom = $_POST['nom'];
        $postnom = $_POST['postnom'];
        $prenom = $_POST['prenom'];
        $age =$_POST['age'];
        $filiere = $_POST['filiere'];

        $sql = "insert into etudiants
        (nom,postnom,prenom,age,filiere) 
        values 
        ('$nom','$postnom','$prenom','$age','$filiere')"; 
        mysqli_query($conn,$sql);
        header("location:index.php");
    }
    ?>
    
   <!DOCTYPE html>
   <html >
    <head>
        <title>Ajouter un etudiant</title>
        <link rel="stylesheet" href="styleAjouter.css">
   </head>
   <body>
        <div class="formulaire">
            <div class="card">
                <i class="fas fa-users"></i>
                <div>
                    <h2>Ajouter un etudiant</h2>
                </div>
            
            <form method="POST">
                Nom: <input type="text" name ="nom"><br><br>
                postnom: <input type="text" name="postnom"><br><br>
                prenom: <input type="text" name="prenom"><br><br>
                age: <input type="number" name="age"><br><br>
                Filiere: <input type="text" name="filiere"><br><br>
                <button type="sadmit" name="ajouter">Ajouter</button>
                <br><br>
                <a href="index.php" class="retour">Retour</a>
            </form>

        </div>
   </body>
   </html>
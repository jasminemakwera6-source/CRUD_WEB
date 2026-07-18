<?php
include("config.php");

$resultat = mysqli_query($conn,"select * from etudiants");
$nombre= mysqli_num_rows($resultat);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD WEB</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
            <h2> Gestion Etudiants</h2>
        </div>
        <ul>
            <li class="active">
                <i class ="fas fa-home"></i>
                tableau de bord
            </li>

            <li>
                <i class="fas fa-users"></i>
                Etudiants
            </li>    

            <li>
                <a href="ajouter.php">
                    <i class="fas fa-plus"></i>
                    ajouter Etudiant
                </a>
            </li>
        </ul>
    </div>
    <div class="admin">
        <i class="fas fa-user-circle"></i>
        <div>
            <h4>Admin</h>
            <p>Administrateur</p>
        </div>
    </div>
    <div class="content">
        <div class="topbar">
            <h1>Tableau de bord</h1>
            <div class="notif">
                <i class="fas fa-bell"></i>
                <span>3</span>
            </div>

        </div>
        <div class="cards">
            <div class="card">
                <i class="fas fa-users"></i>
                <div>
                    <h2><?php echo $nombre;?></h2>
                    <p>Total Etudiants</p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-user-plus"></i>
                <div>
                    <h2>5</h2>
                    <p>Nouveaux ce mois</p>
                </div>  
            </div>
            <div class="card">
                <i class="fas fa-graduation-cap"></i>
                <div>
                    <h2>5</h2>
                    <p>Filiere</p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-chart-bar"></i>
                <div>
                    <h2>92%</h2>
                    <p>Taux de reussite</p>
                </div>
            </div>
        </div>
        <div class="table-container">
            <div class="table-header">
                <h2>liste des etudiants</h2>
                <a href="ajouter.php" class="btn-add">
                    <i class="fas fa-plus"></i>
                    Ajouter un etudiant
                </a>
            </div>

            <input type="text" id="recherche" placeholder="Rechercher un etudiant..." onkeyup="rechercher()">
    
            <table id="tableau">
        <thead>
             <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Postnom</th>
                <th>Prenom</th>
                <th>Age</th>
                <th>Filiere</th>
                <th>Actions</th>
            </tr>

        </thead>
        <tbody>
             <?php while ($row = mysqli_fetch_assoc($resultat)) { ?>
                <tr>                      
                    <td><?= $row['id'];?></td>
                    <td><?= $row['nom'];?></td>
                    <td><?= $row['postnom'];?></td>
                    <td><?= $row['prenom'];?></td>
                    <td><?= $row['age'];?></td>
                    <td>
                        <span class="badge">
                            <?= $row['filiere']; ?>
                        </span>
                    </td>

                        <td>
                            <a class="edit" href="modifier.php ? id = <?php echo $row['id']; ?>" >
                                <i class="fas fa-pen"></i> 
                            </a>
                            <a class="edit" href="supprimer.php ? id = <?php echo $row['id']; ?> " 
                            onclick="return confirm('Voulez-vous vraiment supprimer cet etudiant?');">
                                <i class="fas fa-trash"></i>

                            </a>
                        </td>

                </tr>

            <?php
            }
            ?>
        

        </tbody>
           
           
    </table>
</div>
</div>
<script src="script.js"></script> 

</body>
</html>
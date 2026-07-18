<?php
$serveur = "localhost";
$utilisateur ="root";
$motdepasse ="";
$base ="gestion_etudiants";

$conn = mysqli_connect($serveur,$utilisateur,$motdepasse,$base);
if(!$conn)
    {
        die ("erreur de connexion :".mysqli_connect_error());
    }
    ?>
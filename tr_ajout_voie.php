<?php
include('connexion.php');
$nom_voie = $_POST['nom_voie'];
$id_ville = $_POST['id_ville'];
$kilometres = $_POST['kilometres'];
$etat = $_POST['etat'];
$date_construction = $_POST['date_construction'];
$cout_construction = $_POST['cout_construction'];

// Gestion de l'upload de photo
$photo = "";
if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $nouveau_nom = uniqid() . '.' . $extension;    //11111111455FFF.jpg'
    $destination = "uploads/" . $nouveau_nom;
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        $photo = $nouveau_nom;
    }
}

$requete = "INSERT INTO `voie`(`nom_voie`, `id_ville`, `kilometres`, `etat`, `date_construction`, `cout_construction`, `photo`)
        VALUES ('$nom_voie', '$id_ville', '$kilometres', '$etat', '$date_construction', '$cout_construction', '$photo')";

$execution = mysqli_query($conn, $requete);

echo mysqli_error($conn);

if ($execution) {
    header("location: index.php");
} else {
    header("location: ajoutVoie.php");
}




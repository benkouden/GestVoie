<?php
require('connexion.php');

$id_voie = $_POST['id_voie'];
$nom_voie = $_POST['nom_voie'];
$id_ville = $_POST['id_ville'];
$kilometres = $_POST['kilometres'];
$etat = $_POST['etat'];
$date_construction = $_POST['date_construction'];
$cout_construction = $_POST['cout_construction'];
$ancienne_photo = $_POST['ancienne_photo'];

// Gestion de l'upload de nouvelle photo
$photo = $ancienne_photo;
if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $nouveau_nom = uniqid() . '.' . $extension;
    $destination = "uploads/" . $nouveau_nom;
    if(move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        // Supprimer l'ancienne photo si elle existe
        if($ancienne_photo && file_exists("uploads/" . $ancienne_photo)) {
            unlink("uploads/" . $ancienne_photo);
        }
        $photo = $nouveau_nom;
    }
}


$sql = "UPDATE voie SET 
        nom_voie = '$nom_voie',
        id_ville = '$id_ville',
        kilometres = '$kilometres',
        etat = '$etat',
        date_construction = '$date_construction',
        cout_construction = '$cout_construction',
        photo = '$photo'
        WHERE id_voie = $id_voie";
$execution = mysqli_query($conn, $sql);

echo mysqli_error($conn);


if ($execution) {
    header("location: index.php");
} else {
    header("location: modifierVoie.php?id_voie=" . $id_voie);
}




?>

<?php
require('connexion.php');

$id_voie = $_GET['id_voie'];

$req= "SELECT photo FROM voie WHERE id_voie = $id_voie";
// Récupérer le nom de la photo avant suppression
$result = mysqli_query($conn, $req);

$voie = mysqli_fetch_assoc($result);

$sql = "DELETE FROM voie WHERE id_voie = $id_voie";
$execution = mysqli_query($conn, $sql);

echo mysqli_error($conn);
if($execution) {
    // Supprimer le fichier photo si existant
    if($voie && $voie['photo'] && file_exists("uploads/" . $voie['photo'])) {
        unlink("uploads/" . $voie['photo']);
    }
   
} 

if ($execution) {
    header("location: index.php");
} else {
    header("location: index.php");
}

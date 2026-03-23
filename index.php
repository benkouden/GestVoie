<?php
require('connexion.php');
$sql = "SELECT voie.*, ville.nomville FROM voie LEFT JOIN ville
 ON voie.id_ville = ville.idville ORDER BY voie.id_voie DESC";
$voies = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Voie</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <div class="container" style="margin-top: 80px;">
        <div class="fixed-top mb-3">
            <?php include('menu.php'); ?>
        </div>








        <h2 class="mb-4">Liste des Voies</h2>



        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Nom de la voie</th>
                    <th>Ville</th>
                    <th>Kilomètres</th>
                    <th>État</th>
                    <th>Date construction</th>
                    <th>Coût (FCFA)</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($voie = mysqli_fetch_assoc($voies)): ?>
                    <tr>
                        <td><?= $voie['id_voie'] ?></td>
                        <td><?= htmlspecialchars($voie['nom_voie']) ?></td>
                        <td><?= htmlspecialchars($voie['nomville']) ?></td>
                        <td><?= $voie['kilometres'] ?> km</td>
                        <td><?= $voie['etat'] ?></td>
                        <td><?= $voie['date_construction'] ?></td>
                        <td><?= $voie['cout_construction'] ?></td>
                        <td>
                            <?php if ($voie['photo']): ?>
                                <img src="uploads/<?= htmlspecialchars($voie['photo']) ?>" alt="photo" width="60" height="45" style="object-fit:cover;">
                            <?php else: ?>
                                <span class="text-muted">Aucune photo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="modifierVoie.php?id_voie=<?= $voie['id_voie'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="supprimerVoie.php?id_voie=<?= $voie['id_voie'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette voie ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<?php
include('connexion.php');
$req = "SELECT * FROM ville ";
$villes = mysqli_query($conn, $req);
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


        <h2 class="mb-4">Ajouter une Voie</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form action="tr_ajout_voie.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom de la voie</label>
                            <input type="text" name="nom_voie" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <select name="id_ville" class="form-select" required>
                                <option value="">-- Choisir une ville --</option>
                                <?php

                                while ($ville = mysqli_fetch_assoc($villes)):
                                ?>
                                    <option value="<?= $ville['idville'] ?>"><?= htmlspecialchars($ville['nomville']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kilomètres</label>
                            <input type="number" step="0.1" name="kilometres" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">État</label>
                            <select name="etat" class="form-select" required>
                                <option value="">-- Choisir un état --</option>
                                <option value="En cours">En cours</option>
                                <option value="Terminée">Terminée</option>
                                <option value="En réparation">En réparation</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de construction</label>
                            <input type="date" name="date_construction" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Coût de construction (FCFA)</label>
                            <input type="number" name="cout_construction" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Ajouter la voie</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>


    </div>
</body>

</html>
<?php
require "db.php";

$resultat = mysqli_query($connexion, "SELECT * FROM etudiant ");
$etudiants = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
?>

<!-- LISTE DES ETUDIANTS -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <title>MiniCampus</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar bg-primary mb-4" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">MiniCampus</a>
        </div>
    </nav>
    <main class="container">
        <h1 class="h3 mb-3">Les étudiants</h1>
        <a class="btn btn-primary mb-3" href="formulaire.php">+ Ajouter un étudiant</a>

        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Matricule</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Classe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?= count($etudiants) == 0 ? "<tr> <td colspan='6'>AUCUN ETUDIANT ENREGISTRE </td></tr>" : ""  ?>
                <?php foreach ($etudiants as $key => $etudiant) :  ?>
                    <tr>
                        <td><?= $etudiant["matricule"] ?></td>
                        <td><?= $etudiant["prenomEtudiant"] ?></td>
                        <td><?= $etudiant["nomEtudiant"] ?></td>
                        <td><?= $etudiant["emailEtudiant"] ?></td>
                        <td><?= $etudiant["classe"] ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="">Modifier</a>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="text-secondary">Effectif : <?= count($etudiants) ?> </p>
    </main>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
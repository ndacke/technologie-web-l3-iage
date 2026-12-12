<?php
require "connexion.php";

$resultat = mysqli_query($connexion, "SELECT * FROM etudiant ORDER BY nomEtudiant, prenomEtudiant");
$etudiants = mysqli_fetch_all($resultat, MYSQLI_ASSOC);

$messages = [
    "ajoute" => "L’étudiant a été ajouté.",
    "modifie" => "L’étudiant a été modifié.",
    "supprime" => "L’étudiant a été supprimé.",
];
$message = $messages[$_GET["message"] ?? ""] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

    <?php if ($message !== null): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <a class="btn btn-primary mb-3" href="formulaire.php">+ Ajouter un étudiant</a>

    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Matricule</th><th>Prénom</th><th>Nom</th><th>E-mail</th><th>Classe</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= htmlspecialchars($etudiant["matricule"]) ?></td>
                <td><?= htmlspecialchars($etudiant["prenomEtudiant"]) ?></td>
                <td><?= htmlspecialchars($etudiant["nomEtudiant"]) ?></td>
                <td><?= htmlspecialchars($etudiant["emailEtudiant"]) ?></td>
                <td><?= htmlspecialchars($etudiant["classe"]) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="formulaire.php?id=<?= $etudiant["idEtudiant"] ?>">Modifier</a>
                    <form class="d-inline" method="post" action="supprimer.php" onsubmit="return confirm('Supprimer cet étudiant ?')">
                        <input type="hidden" name="id" value="<?= $etudiant["idEtudiant"] ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p class="text-secondary">Effectif : <?= count($etudiants) ?></p>
</main>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

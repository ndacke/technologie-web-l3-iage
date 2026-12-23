<?php
require "db.php";

$message = isset($_GET['message']) ? $_GET['message'] : ""; // $_GET['message' ?? ''

//LISTE DES ETUDIANTS
$resultat = mysqli_query($connexion, "SELECT * FROM etudiant ");
$etudiants = mysqli_fetch_all($resultat, MYSQLI_ASSOC);


//SUPPRESSION
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $query = mysqli_prepare($connexion, "DELETE FROM etudiant WHERE idEtudiant = ? ");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    header("Location: index.php?message=supprime");
}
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

        <?= $message == "ajoute" ? "Ajout effectué avec succés" : ($message == "modifie" ? " Modifictaion effectuée avec succès " : ($message == "supprime" ? " Suppression effectuée avec succès " : "")) ?>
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
                            <a class="btn btn-sm btn-outline-primary" href="formulaire.php?id=<?= $etudiant["idEtudiant"] ?>">Modifier</a>
                            <form action="index.php" method="post" onsubmit="return confirm('Voulez-vous supprimer cet étudiant ')">
                                <input type="hidden" name="id" value="<?= $etudiant["idEtudiant"] ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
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
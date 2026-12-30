<?php

$message = isset($_GET['message']) ? $_GET['message'] : ""; // $_GET['message' ?? ''
?>


<a class="btn btn-primary mb-3" href="index.php?action=formulaire">+ Ajouter un étudiant</a>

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
                    <a class="btn btn-sm btn-outline-primary" href="index.php?action=formulaire&id=<?= $etudiant["idEtudiant"] ?>">Modifier</a>
                    <form action="index.php?action=supprimer" method="post" onsubmit="return confirm('Voulez-vous supprimer cet étudiant ')">
                        <input type="hidden" name="id" value="<?= $etudiant["idEtudiant"] ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="text-secondary">Effectif : <?= count($etudiants) ?> </p>
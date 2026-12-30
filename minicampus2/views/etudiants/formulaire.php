


        <form method="post" action="<?=  $action ?>">
            <?php foreach ($champs as $champ => $libelle): ?>
                <div class="mb-3">
                    <label class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
                    <input <?= $champ === "matricule" ? "disabled" : "" ?> required class="form-control <?= isset($erreurs[$champ]) ? "is-invalid" : "" ?>" type="text"
                        id="<?= $champ ?>" name="<?= $champ ?>" value="<?= $champ === "matricule" ? $mat : $etudiant[$champ] ?>">
                    <?php if (isset($erreurs[$champ])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($erreurs[$champ]) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="mb-3">
                <label class="form-label" for="classe">Classe</label>
                <select class="form-select" id="classe" name="classe">
                    <option value="">-- choisir --</option>
                    <?php foreach ($classes as $classe): ?>
                        <option <?= $classe === $etudiant['classe'] ? 'selected' : "" ?>><?= htmlspecialchars($classe) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer</button>
            <a class="btn btn-danger" href="index.php?action=liste">Annuler</a>
            <!-- <a class="btn btn-danger" href="index.php">Annuler</a> -->
        </form>
    

   
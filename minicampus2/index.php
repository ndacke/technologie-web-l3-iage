<?php

require 'config/db.php';
require 'models/etudiant.php';
require 'controllers/etudiantCtrl.php';

$action = $_GET['action'] ?? "liste";
$id = $_GET['id'] ?? 0;

//appel vers le controller
if ($action == "formulaire") {
    formulaire($connexion, $id);
} else {
    if ($action == "ajouter") {
        enregistrer($connexion, $id);
    } else {
        if ($action == "modifier") {
            enregistrer($connexion, $id);
        } else {
            if ($action == "supprimer") {
                supprimer($connexion);
            } else {
                liste($connexion);
            }
        }
    }
}

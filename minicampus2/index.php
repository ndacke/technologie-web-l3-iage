<?php

require 'config/db.php';
require 'models/etudiant.php';
require 'controllers/etudiantCtrl.php';

$action = $_GET['action'] ?? "liste";

//appel vers le controller
liste($connexion);

?>
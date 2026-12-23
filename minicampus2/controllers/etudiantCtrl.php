<?php

function liste($connexion){
    $etudiants = getEtudiants($connexion);
    //redirection vers la vue
    require "views/header.php";
    require "views/etudiants/liste.php";
    require "views/footer.php";
}
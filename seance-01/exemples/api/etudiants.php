<?php
// Une toute petite « API » : le serveur renvoie des données (JSON), pas une page.
$etudiants = [
    ["id" => 1, "prenom" => "Fatou", "nom" => "Diop", "classe" => "L3 LGL"],
    ["id" => 2, "prenom" => "Moussa", "nom" => "Sow", "classe" => "L3 LGL"],
];

header("Content-Type: application/json; charset=utf-8");

$id = $_GET["id"] ?? null;
if ($id === null) {
    echo json_encode($etudiants, JSON_UNESCAPED_UNICODE);
    exit;
}

foreach ($etudiants as $e) {
    if ($e["id"] === (int) $id) {
        echo json_encode($e, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

http_response_code(404);
echo json_encode(["message" => "Étudiant introuvable."], JSON_UNESCAPED_UNICODE);

<?php
// 1. Variables : toujours un $ ; le type est deviné par PHP
$prenom = "Fatou";
$age = 21;
$moyenne = 13.75;
$inscrite = true;

echo "Bonjour " . $prenom . " !\n";          // le point colle des textes
echo "Bonjour $prenom, tu as $age ans.\n";    // entre guillemets doubles, la variable est remplacée

// 2. Condition
if ($moyenne >= 10) {
    echo "Admise\n";
} else {
    echo "Ajournée\n";
}

// 3. Tableau simple (indexé à partir de 0) et boucle
$matieres = ["Algorithmique", "Bases de données", "Réseaux"];
echo $matieres[0] . "\n";
echo count($matieres) . " matières\n";
foreach ($matieres as $matiere) {
    echo "- $matiere\n";
}

// 4. Tableau associatif : des clés nommées (comme une ligne de table)
$etudiant = ["prenom" => "Moussa", "nom" => "Sow", "moyenne" => 14.5];
echo $etudiant["prenom"] . " " . $etudiant["nom"] . " : " . $etudiant["moyenne"] . "\n";

// 5. Liste d'étudiants = tableau de tableaux associatifs
$classe = [
    ["prenom" => "Fatou", "nom" => "Diop", "moyenne" => 13.75],
    ["prenom" => "Moussa", "nom" => "Sow", "moyenne" => 14.5],
    ["prenom" => "Awa", "nom" => "Ndiaye", "moyenne" => 9.25],
];
foreach ($classe as $e) {
    echo "{$e['prenom']} {$e['nom']} : {$e['moyenne']}\n";
}

// 6. Fonction typée
function moyenneDeClasse(array $classe): float
{
    $total = 0;
    foreach ($classe as $e) {
        $total += $e["moyenne"];
    }
    return round($total / count($classe), 2);
}
echo "Moyenne de la classe : " . moyenneDeClasse($classe) . "\n";

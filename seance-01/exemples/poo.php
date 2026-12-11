<?php
// La classe est le plan ; l'objet est la chose construite à partir du plan.
class Personne
{
    // Constructeur avec « promotion » : déclare et remplit les propriétés en une fois (PHP 8)
    public function __construct(
        protected string $prenom,
        protected string $nom,
    ) {
    }

    public function nomComplet(): string
    {
        return $this->prenom . " " . strtoupper($this->nom);
    }
}

// Héritage : un Etudiant EST une Personne, avec quelque chose en plus
class Etudiant extends Personne
{
    private array $notes = [];   // privée : on n'y touche que par les méthodes

    public function __construct(string $prenom, string $nom, private string $matricule)
    {
        parent::__construct($prenom, $nom);
    }

    public function ajouterNote(float $note): void
    {
        if ($note < 0 || $note > 20) {
            throw new InvalidArgumentException("Une note doit être comprise entre 0 et 20 ($note reçu).");
        }
        $this->notes[] = $note;
    }

    public function moyenne(): float
    {
        if (count($this->notes) === 0) {
            return 0;
        }
        return round(array_sum($this->notes) / count($this->notes), 2);
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }
}

$fatou = new Etudiant("Fatou", "Diop", "ETU-2026-00001");
$fatou->ajouterNote(12);
$fatou->ajouterNote(15.5);
echo $fatou->nomComplet() . " (" . $fatou->getMatricule() . ") : " . $fatou->moyenne() . "\n";

try {
    $fatou->ajouterNote(25);
} catch (InvalidArgumentException $e) {
    echo "Refusé : " . $e->getMessage() . "\n";
}

echo "Toujours " . $fatou->moyenne() . "\n";

// Encapsulation : la propriété privée est inaccessible de l'extérieur
try {
    echo $fatou->notes;
} catch (Error $e) {
    echo get_class($e) . " : " . $e->getMessage() . "\n";
}

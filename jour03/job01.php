<?php

class Personne {
    protected $age;

    public function __construct($age = 14) {
        $this->age = $age;
    }

    public function afficherAge() {
        echo "Âge : " . $this->age . "<br>";
    }

    public function bonjour() {
        echo "Hello<br>";
    }

    public function modifierAge($nouvelAge) {
        if (is_int($nouvelAge) && $nouvelAge >= 0) {
            $this->age = $nouvelAge;
        } else {
            echo "Erreur : l'âge doit être un entier positif.<br>";
        }
    }
}

class Eleve extends Personne {

    public function allerEnCours() {
        echo "Je vais en cours<br>";
    }

    public function afficherAge() {
        echo "J’ai " . $this->age . " ans<br>";
    }
}

class Professeur {
    private $matiereEnseignee;

    public function __construct($matiere) {
        $this->matiereEnseignee = $matiere;
    }

    public function enseigner() {
        echo "Le cours va commencer<br>";
    }

    public function getMatiere() {
        return $this->matiereEnseignee;
    }

    public function setMatiere($matiere) {
        $this->matiereEnseignee = $matiere;
    }
}

// --- Test des classes ---

$personne1 = new Personne();
$personne1->bonjour();
$personne1->afficherAge();

$eleve1 = new Eleve();
$eleve1->afficherAge();
$eleve1->allerEnCours();

$prof1 = new Professeur("Mathématiques");
$prof1->enseigner();
echo "Matière enseignée : " . $prof1->getMatiere() . "<br>";

?>
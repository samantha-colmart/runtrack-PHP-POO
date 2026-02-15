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
}


$eleve = new Eleve();

$eleve->bonjour();
$eleve->allerEnCours();

$eleve->modifierAge(15);
$eleve->afficherAge();

class ProfesseurAvecAge extends Personne {
    private $matiereEnseignee;

    public function __construct($nomMatiere, $age) {
        parent::__construct($age);
        $this->matiereEnseignee = $nomMatiere;
    }

    public function enseigner() {
        echo "Le cours va commencer<br>";
    }

    public function getMatiere() {
        return $this->matiereEnseignee;
    }
}

$prof = new ProfesseurAvecAge("Physique", 40);
$prof->bonjour();
$prof->enseigner();
$prof->afficherAge();

?>
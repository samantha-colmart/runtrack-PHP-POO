<?php

class Student {
    private $nom;
    private $prenom;
    private $numEtudiant;
    private $credits;
    private $level;

    public function __construct($nom, $prenom, $numEtudiant) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->numEtudiant = $numEtudiant;
        $this->credits = 0;
        $this->level = $this->studentEval();
    }

    public function add_credits($nb) {
        if ($nb > 0) {
            $this->credits += $nb;
            $this->level = $this->studentEval();
        } else {
            echo "Erreur : le nombre de crédits doit être supérieur à 0.<br>";
        }
    }

    private function studentEval() {
        if ($this->credits >= 90) {
            return "Excellent";
        } elseif ($this->credits >= 80) {
            return "Très bien";
        } elseif ($this->credits >= 70) {
            return "Bien";
        } elseif ($this->credits >= 60) {
            return "Passable";
        } else {
            return "Insuffisant";
        }
    }

    public function studentInfo() {
        return "Nom : " . $this->nom . "<br>" .
               "Prénom : " . $this->prenom . "<br>" .
               "Numéro étudiant : " . $this->numEtudiant . "<br>" .
               "Crédits : " . $this->credits . "<br>" .
               "Niveau : " . $this->level . "<br>";
    }
}

// --- Test de la classe ---

$john = new Student("Doe", "John", 145);

$john->add_credits(30);
$john->add_credits(25);
$john->add_credits(20);

echo $john->studentInfo();

?>
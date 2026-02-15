<?php

class Livre {
    private $titre;
    private $auteur;
    private $nbPages;
    private $disponible;

    public function __construct($titre, $auteur, $nbPages) {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->setNbPages($nbPages);
        $this->disponible = true;
    }

    public function getTitre() {
        return $this->titre;
    }

    public function getAuteur() {
        return $this->auteur;
    }

    public function getNbPages() {
        return $this->nbPages;
    }

    public function setTitre($titre) {
        $this->titre = $titre;
    }

    public function setAuteur($auteur) {
        $this->auteur = $auteur;
    }

    public function setNbPages($nbPages) {
        if (is_int($nbPages) && $nbPages > 0) {
            $this->nbPages = $nbPages;
        } else {
            echo "Erreur : le nombre de pages doit être un entier positif.<br>";
        }
    }

    public function verification() {
        return $this->disponible;
    }

    public function emprunter() {
        if ($this->verification()) { 
            $this->disponible = false;
            return true; 
        } else {
            return false;
        }
    }

    public function rendre() {
        if (!$this->verification()) { 
            $this->disponible = true;
            return true;
        } else {
            return false;
        }
    }

    public function afficherEtat() {
        return $this->verification() ? "Disponible" : "Indisponible";
    }
}

// --- Test de la classe ---

$livre1 = new Livre("1984", "George Orwell", 328);

echo "État initial : " . $livre1->afficherEtat() . "<br>";

if ($livre1->emprunter()) {
    echo "Livre emprunté avec succès.<br>";
} else {
    echo "Livre non disponible pour l'emprunt.<br>";
}

echo "État après emprunt : " . $livre1->afficherEtat() . "<br>";

if ($livre1->emprunter()) {
    echo "Livre emprunté avec succès.<br>";
} else {
    echo "Livre non disponible pour l'emprunt.<br>";
}

if ($livre1->rendre()) {
    echo "Livre rendu avec succès.<br>";
} else {
    echo "Le livre était déjà disponible.<br>";
}

echo "État final : " . $livre1->afficherEtat() . "<br>";

?>
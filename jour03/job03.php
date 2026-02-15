<?php

class Rectangle {
    private $longueur;
    private $largeur;

    public function __construct($longueur, $largeur) {
        $this->longueur = $longueur;
        $this->largeur = $largeur;
    }

    public function getLongueur() {
        return $this->longueur;
    }

    public function getLargeur() {
        return $this->largeur;
    }

    public function setLongueur($longueur) {
        $this->longueur = $longueur;
    }

    public function setLargeur($largeur) {
        $this->largeur = $largeur;
    }

    public function perimetre() {
        return 2 * ($this->longueur + $this->largeur);
    }

    public function surface() {
        return $this->longueur * $this->largeur;
    }
}

class Parallelepipede extends Rectangle {
    private $hauteur;

    public function __construct($longueur, $largeur, $hauteur) {
        parent::__construct($longueur, $largeur);
        $this->hauteur = $hauteur;
    }

    public function getHauteur() {
        return $this->hauteur;
    }

    public function setHauteur($hauteur) {
        $this->hauteur = $hauteur;
    }

    public function volume() {
        return $this->surface() * $this->hauteur;
    }
}

// --- Test de la classe Rectangle ---

$rect = new Rectangle(10, 5);

echo "Rectangle : longueur = " . $rect->getLongueur() . ", largeur = " . $rect->getLargeur() . "<br>";
echo "Périmètre : " . $rect->perimetre() . "<br>";
echo "Surface : " . $rect->surface() . "<br><br>";

// --- Test de la classe Parallelepipede ---

$para = new Parallelepipede(10, 5, 3);

echo "Parallélépipède : longueur = " . $para->getLongueur() . ", largeur = " . $para->getLargeur() . ", hauteur = " . $para->getHauteur() . "<br>";
echo "Surface base : " . $para->surface() . "<br>";
echo "Volume : " . $para->volume() . "<br>";

?>
<?php

class Forme {
    public function aire() {
        return 0;
    }
}

class Rectangle extends Forme {
    private $largeur;
    private $hauteur;

    public function __construct($largeur, $hauteur) {
        $this->largeur = $largeur;
        $this->hauteur = $hauteur;
    }

    public function aire() {
        return $this->largeur * $this->hauteur;
    }
}

// --- Test de la classe Rectangle ---

$rect = new Rectangle(10, 5);
echo "L'aire du rectangle est : " . $rect->aire() . "<br>";

?>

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

class Cercle extends Forme {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function aire() {
        return pi() * pow($this->radius, 2);
    }
}

// --- Test des classes ---

$rect = new Rectangle(10, 5);
$cercle = new Cercle(4);

echo "Aire du rectangle : " . $rect->aire() . "<br>";
echo "Aire du cercle : " . $cercle->aire() . "<br>";

?>
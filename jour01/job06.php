<?php

class Personnage {
    public $x;
    public $y;

    public function __construct($x, $y) {
        $this->x = $x;
        $this->y = $y;
    }

    public function gauche() {
        $this->x -= 1;
    }

    public function droite() {
        $this->x += 1;
    }

    public function haut() {
        $this->y -= 1;
    }

    public function bas() {
        $this->y += 1;
    }

    public function position() {
        return "(" . $this->x . ", " . $this->y . ")";
    }
}

$joueur = new Personnage(0, 0);

echo "Position initiale : " . $joueur->position() . "<br>";

$joueur->droite();
$joueur->bas();
$joueur->bas();
$joueur->gauche();

echo "Position après déplacements : " . $joueur->position() . "<br>";

?>
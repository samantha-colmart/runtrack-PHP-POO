<?php

class Point {
    public $x;
    public $y;

    public function __construct($x, $y) {
        $this->x = $x;
        $this->y = $y;
    }

    public function afficherLesPoints() {
        echo "Point : (" . $this->x . ", " . $this->y . ")<br>";
    }

    public function afficherX() {
        echo "X = " . $this->x . "<br>";
    }

    public function afficherY() {
        echo "Y = " . $this->y . "<br>";
    }

    public function changerX($nouvelleX) {
        $this->x = $nouvelleX;
    }

    public function changerY($nouvelleY) {
        $this->y = $nouvelleY;
    }
}

$point1 = new Point(3, 5);

$point1->afficherLesPoints();
$point1->afficherX();
$point1->afficherY();

$point1->changerX(10);
$point1->changerY(20);

$point1->afficherLesPoints();

?>
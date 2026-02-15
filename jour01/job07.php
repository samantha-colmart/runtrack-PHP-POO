<?php

class Cercle {
    public $rayon;

    public function __construct($rayon) {
        $this->rayon = $rayon;
    }

    public function changerRayon($nouveauRayon) {
        $this->rayon = $nouveauRayon;
    }

    public function afficherInfos() {
        echo "Cercle de rayon : " . $this->rayon . "<br>";
    }

    public function circonference() {
        return 2 * pi() * $this->rayon;
    }

    public function aire() {
        return pi() * pow($this->rayon, 2);
    }

    public function diametre() {
        return 2 * $this->rayon;
    }
}

$cercle1 = new Cercle(4);
$cercle2 = new Cercle(7);

function afficherToutesInfos($cercle) {
    $cercle->afficherInfos();
    echo "Circonférence : " . $cercle->circonference() . "<br>";
    echo "Diamètre : " . $cercle->diametre() . "<br>";
    echo "Aire : " . $cercle->aire() . "<br><br>";
}

afficherToutesInfos($cercle1);
afficherToutesInfos($cercle2);

?>
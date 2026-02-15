<?php

class Vehicule {
    protected $marque;
    protected $modele;
    protected $annee;
    protected $prix;

    public function __construct($marque, $modele, $annee, $prix) {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->prix = $prix;
    }

    public function informationsVehicule() {
        echo "Marque : $this->marque<br>";
        echo "Modèle : $this->modele<br>";
        echo "Année : $this->annee<br>";
        echo "Prix : $this->prix €<br>";
    }

    public function demarrer() {
        echo "Attention, je roule<br>";
    }
}

class Voiture extends Vehicule {
    private $portes;

    public function __construct($marque, $modele, $annee, $prix) {
        parent::__construct($marque, $modele, $annee, $prix);
        $this->portes = 4;
    }

    public function informationsVehicule() {
        parent::informationsVehicule();
        echo "Nombre de portes : $this->portes<br>";
    }

    public function demarrer() {
        echo "La voiture démarre, attention sur la route !<br>";
    }
}

class Moto extends Vehicule {
    private $roue;

    public function __construct($marque, $modele, $annee, $prix) {
        parent::__construct($marque, $modele, $annee, $prix);
        $this->roue = 2;
    }

    public function informationsVehicule() {
        parent::informationsVehicule();
        echo "Nombre de roues : $this->roue<br>";
    }

    public function demarrer() {
        echo "La moto démarre, prudence !<br>";
    }
}

// --- Test de la classe Voiture ---

$maVoiture = new Voiture("Toyota", "Corolla", 2020, 20000);
$maVoiture->informationsVehicule();
$maVoiture->demarrer();

echo "<br>";

// --- Test de la classe Moto ---

$maMoto = new Moto("Yamaha", "MT-07", 2021, 7500);
$maMoto->informationsVehicule();
$maMoto->demarrer();

?>
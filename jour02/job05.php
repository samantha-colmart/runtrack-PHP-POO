<?php

class Voiture {
    private $marque;
    private $modele;
    private $annee;
    private $kilometrage;
    private $en_marche;
    private $reservoir;

    public function __construct($marque, $modele, $annee, $kilometrage) {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->kilometrage = $kilometrage;
        $this->en_marche = false;
        $this->reservoir = 50;
    }

    public function getMarque() {
        return $this->marque;
    }

    public function getModele() {
        return $this->modele;
    }

    public function getAnnee() {
        return $this->annee;
    }

    public function getKilometrage() {
        return $this->kilometrage;
    }

    public function getEnMarche() {
        return $this->en_marche;
    }

    public function getReservoir() {
        return $this->reservoir;
    }

    public function setMarque($marque) {
        $this->marque = $marque;
    }

    public function setModele($modele) {
        $this->modele = $modele;
    }

    public function setAnnee($annee) {
        $this->annee = $annee;
    }

    public function setKilometrage($kilometrage) {
        $this->kilometrage = $kilometrage;
    }

    public function setReservoir($niveau) {
        $this->reservoir = $niveau;
    }

    private function verifier_plein() {
        return $this->reservoir;
    }

    public function demarrer() {
        if ($this->verifier_plein() > 5) {
            $this->en_marche = true;
            return "La voiture démarre.";
        } else {
            $this->en_marche = false;
            return "Le réservoir est trop bas, impossible de démarrer.";
        }
    }

    public function arreter() {
        $this->en_marche = false;
        return "La voiture est arrêtée.";
    }
}

// --- Test de la classe ---

$maVoiture = new Voiture("Toyota", "Corolla", 2020, 15000);

echo "Marque : " . $maVoiture->getMarque() . "<br>";
echo "Modèle : " . $maVoiture->getModele() . "<br>";
echo "Année : " . $maVoiture->getAnnee() . "<br>";
echo "Kilométrage : " . $maVoiture->getKilometrage() . "<br>";
echo "Réservoir : " . $maVoiture->getReservoir() . "<br>";
echo "En marche ? " . ($maVoiture->getEnMarche() ? "Oui" : "Non") . "<br><br>";

echo $maVoiture->demarrer() . "<br>";
echo "En marche ? " . ($maVoiture->getEnMarche() ? "Oui" : "Non") . "<br><br>";

$maVoiture->setReservoir(3);
echo $maVoiture->demarrer() . "<br>";
echo "En marche ? " . ($maVoiture->getEnMarche() ? "Oui" : "Non") . "<br><br>";

echo $maVoiture->arreter() . "<br>";
echo "En marche ? " . ($maVoiture->getEnMarche() ? "Oui" : "Non") . "<br>";

?>
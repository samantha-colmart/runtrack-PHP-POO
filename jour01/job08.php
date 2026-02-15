<?php

class Produit {
    private $nom;
    private $prixHT;
    private $TVA;

    public function __construct($nom, $prixHT, $TVA = 20) {
        $this->nom = $nom;
        $this->prixHT = $prixHT;
        $this->TVA = $TVA;
    }

    public function CalculerPrixTTC() {
        return $this->prixHT * (1 + $this->TVA / 100);
    }

    public function afficher() {
        return "Produit : " . $this->nom . 
               ", Prix HT : " . $this->prixHT . 
               ", TVA : " . $this->TVA . "%, Prix TTC : " . $this->CalculerPrixTTC();
    }

    public function setNom($nouveauNom) {
        $this->nom = $nouveauNom;
    }

    public function setPrixHT($nouveauPrixHT) {
        $this->prixHT = $nouveauPrixHT;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getPrixHT() {
        return $this->prixHT;
    }

    public function getTVA() {
        return $this->TVA;
    }
}

$produit1 = new Produit("Stylo", 2.5);
$produit2 = new Produit("Cahier", 5);
$produit3 = new Produit("Sac", 30, 10);

echo $produit1->afficher() . "<br>";
echo $produit2->afficher() . "<br>";
echo $produit3->afficher() . "<br><br>";

$produit1->setNom("Stylo Bleu");
$produit1->setPrixHT(3);

$produit2->setNom("Cahier Grand Format");
$produit2->setPrixHT(6);

$produit3->setNom("Sac à Dos");
$produit3->setPrixHT(35);

echo $produit1->afficher() . "<br>";
echo $produit2->afficher() . "<br>";
echo $produit3->afficher() . "<br>";

?>
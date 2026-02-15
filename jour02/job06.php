<?php

class Commande {
    private $numCommande;
    private $plats;
    private $statut;

    public function __construct($numCommande) {
        $this->numCommande = $numCommande;
        $this->plats = [];
        $this->statut = "en cours";
    }

    public function ajouterPlat($nom, $prix) {
        $this->plats[$nom] = $prix;
    }

    public function annuler() {
        $this->statut = "annulée";
    }

    private function calculerTotal() {
        return array_sum($this->plats);
    }

    public function calculerTVA($taux) {
        return $this->calculerTotal() * ($taux / 100);
    }

    public function afficherCommande($tauxTVA = 20) {
        $affichage = "Commande n°" . $this->numCommande . "<br>";
        $affichage .= "Statut : " . $this->statut . "<br>";
        $affichage .= "Plats commandés : <br>";

        foreach ($this->plats as $nom => $prix) {
            $affichage .= "- " . $nom . " : " . $prix . " €<br>";
        }

        $totalHT = $this->calculerTotal();
        $tva = $this->calculerTVA($tauxTVA);
        $totalTTC = $totalHT + $tva;

        $affichage .= "Total HT : " . $totalHT . " €<br>";
        $affichage .= "TVA (" . $tauxTVA . "%) : " . $tva . " €<br>";
        $affichage .= "Total TTC : " . $totalTTC . " €<br>";

        return $affichage;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getNumCommande() {
        return $this->numCommande;
    }

    public function getPlats() {
        return $this->plats;
    }
}

// --- Test de la classe ---

$commande1 = new Commande(101);

$commande1->ajouterPlat("Pizza Margherita", 8.50);
$commande1->ajouterPlat("Salade César", 5.00);
$commande1->ajouterPlat("Eau minérale", 2.00);

echo $commande1->afficherCommande() . "<br>";

echo "TVA de la commande : " . $commande1->calculerTVA(20) . " €<br><br>";

$commande1->annuler();
echo "Après annulation :<br>";
echo $commande1->afficherCommande() . "<br>";

?>
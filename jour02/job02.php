<?php

class Livre {
    private $titre;
    private $auteur;
    private $nbPages;

    public function __construct($titre, $auteur, $nbPages) {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->setNbPages($nbPages);
    }

    public function getTitre() {
        return $this->titre;
    }

    public function getAuteur() {
        return $this->auteur;
    }

    public function getNbPages() {
        return $this->nbPages;
    }

    public function setTitre($titre) {
        $this->titre = $titre;
    }

    public function setAuteur($auteur) {
        $this->auteur = $auteur;
    }

    public function setNbPages($nbPages) {
        if (is_int($nbPages) && $nbPages > 0) {
            $this->nbPages = $nbPages;
        } else {
            echo "Erreur : le nombre de pages doit être un entier positif.<br>";
        }
    }
}

$livre1 = new Livre("Le Petit Prince", "Antoine de Saint-Exupéry", 96);

echo "Titre : " . $livre1->getTitre() . "<br>";
echo "Auteur : " . $livre1->getAuteur() . "<br>";
echo "Nombre de pages : " . $livre1->getNbPages() . "<br><br>";

$livre1->setTitre("Le Petit Prince - Edition spéciale");
$livre1->setAuteur("A. de Saint-Exupéry");
$livre1->setNbPages(120);
$livre1->setNbPages(-50);

echo "Titre modifié : " . $livre1->getTitre() . "<br>";
echo "Auteur modifié : " . $livre1->getAuteur() . "<br>";
echo "Nombre de pages modifié : " . $livre1->getNbPages() . "<br>";

?>
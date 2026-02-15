<?php

class Carte {
    private $valeur; 
    private $couleur;

    public function __construct($valeur, $couleur) {
        $this->valeur = $valeur;
        $this->couleur = $couleur;
    }

    public function getValeur() {
        return $this->valeur;
    }

    public function getCouleur() {
        return $this->couleur;
    }

    public function afficher() {
        return $this->valeur . " de " . $this->couleur;
    }
}

class Jeu {
    private $paquet = [];

    public function __construct() {
        $couleurs = ["Coeur", "Carreau", "Trèfle", "Pique"];
        $valeurs = ["2","3","4","5","6","7","8","9","10","J","Q","K","A"];

        foreach ($couleurs as $couleur) {
            foreach ($valeurs as $valeur) {
                $this->paquet[] = new Carte($valeur, $couleur);
            }
        }
        $this->melanger();
    }

    public function melanger() {
        shuffle($this->paquet);
    }

    public function tirerCarte() {
        return array_pop($this->paquet);
    }

    public function calculerMain($main) {
        $total = 0;
        $as = 0;

        foreach ($main as $carte) {
            $val = $carte->getValeur();
            if ($val == "J" || $val == "Q" || $val == "K") {
                $total += 10;
            } elseif ($val == "A") {
                $total += 11;
                $as++;
            } else {
                $total += intval($val);
            }
        }

        while ($total > 21 && $as > 0) {
            $total -= 10;
            $as--;
        }

        return $total;
    }

    public function afficherMain($main) {
        $res = [];
        foreach ($main as $carte) {
            $res[] = $carte->afficher();
        }
        return implode(", ", $res);
    }

    public function jouer() {
        $mainJoueur = [$this->tirerCarte(), $this->tirerCarte()];
        $mainCroupier = [$this->tirerCarte(), $this->tirerCarte()];

        echo "Main du joueur : " . $this->afficherMain($mainJoueur) . "<br>";
        echo "Main du croupier : " . $mainCroupier[0]->afficher() . " et [cachée]<br>";

        $continuer = true;
        while ($continuer) {
            $totalJoueur = $this->calculerMain($mainJoueur);
            echo "Total joueur : $totalJoueur<br>";

            if ($totalJoueur > 21) {
                echo "Le joueur dépasse 21, vous perdez !<br>";
                return;
            }

            if ($totalJoueur < 17) {
                echo "Le joueur prend une carte...<br>";
                $mainJoueur[] = $this->tirerCarte();
            } else {
                echo "Le joueur passe.<br>";
                $continuer = false;
            }
        }

        echo "Main du croupier : " . $this->afficherMain($mainCroupier) . "<br>";
        $totalCroupier = $this->calculerMain($mainCroupier);
        while ($totalCroupier < 17) {
            echo "Le croupier prend une carte...<br>";
            $mainCroupier[] = $this->tirerCarte();
            $totalCroupier = $this->calculerMain($mainCroupier);
            echo "Total croupier : $totalCroupier<br>";
        }

        $totalJoueur = $this->calculerMain($mainJoueur);
        echo "Total final joueur : $totalJoueur<br>";
        echo "Total final croupier : $totalCroupier<br>";

        if ($totalJoueur > 21) {
            echo "Le joueur dépasse 21, vous perdez !<br>";
        } elseif ($totalCroupier > 21) {
            echo "Le croupier dépasse 21, vous gagnez !<br>";
        } elseif ($totalJoueur > $totalCroupier) {
            echo "Le joueur gagne !<br>";
        } elseif ($totalJoueur < $totalCroupier) {
            echo "Le croupier gagne !<br>";
        } else {
            echo "Égalité !<br>";
        }
    }
}

// --- Test du jeu ---

$blackjack = new Jeu();
$blackjack->jouer();

?>
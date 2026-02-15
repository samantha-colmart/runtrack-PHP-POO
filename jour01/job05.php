<?php

class Animal {
    public $age;
    public $prenom;

    public function __construct() {
        $this->age = 0;
        $this->prenom = "";
    }

    public function vieillir() {
        $this->age += 1;
    }

    public function nommer($nomAnimal) {
        $this->prenom = $nomAnimal;
    }
}

$animal1 = new Animal();

echo "Âge initial : " . $animal1->age . "<br>";

$animal1->vieillir();
echo "Âge après vieillir() : " . $animal1->age . "<br>";

$animal1->nommer("Milo");

echo "Nom de l'animal : " . $animal1->prenom . "<br>";

?>
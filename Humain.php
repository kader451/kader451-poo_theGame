<?php class Humain extends Personnage{

        public function __construct(string $nom) {
        parent::__construct(force: 10, pv: 100, endurance: 5, nom: $nom);
    }
}

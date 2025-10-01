<?php class Orc extends Personnage{
        public function __construct(string $nom) {
            parent::__construct(force: 40, pv: 200, endurance: 20, nom: $nom);
        }
}
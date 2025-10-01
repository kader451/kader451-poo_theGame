<?php class Elfe extends Personnage{
        public function __construct(string $nom) {
        parent::__construct(force: 20, pv: 150, endurance: 10, nom: $nom);
}
}
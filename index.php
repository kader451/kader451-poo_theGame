<?php
require __DIR__ . '/Personnage.php';
require __DIR__ . '/Humain.php';
require __DIR__ . '/Elfe.php';
require __DIR__ . '/Orc.php';
require __DIR__ . '/GameEngine.php';

$combattants = [
    new Humain("Chloé"),
    new Humain("Élodie"),
    new Humain("Lolita"),
    new Elfe("Ester"),
    new Elfe("Nicolas"),
    new Orc("Joao"),
    new Orc("Brian"),
    new Orc("Wahid"),
];

$engine = new GameEngine();
$engine->addPlusieursCombattants(...$combattants);
$engine->start();

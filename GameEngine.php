<?php
class GameEngine
{
    private array $domeDuTonnere = [];

    public function addCombattant(Personnage $combattant): void
    {
        $this->domeDuTonnere[] = $combattant;
        echo "Ajouté : {$combattant->getNom()} (total: " . count($this->domeDuTonnere) . ")\n";
    }

    public function addPlusieursCombattants(Personnage ...$combattants): void
    {
        foreach ($combattants as $c) {
            $this->addCombattant($c);
        }
        echo "Total dans l'arène: " . count($this->domeDuTonnere) . "\n\n";
    }


    public function start(): void
    {
        foreach ($this->domeDuTonnere as $combattant) {
            $combattant->afficher();
        }

        $tour = 1;
        while (true) {
            echo "\n--- Tour $tour ---\n";
            $this->tourDeJeu();
            $this->nettoyerMort();

            if (count($this->domeDuTonnere) <= 1) {
                break;
            }

            $tour++;
        }

        echo "\n=== Fin de la partie ===\n";
        $this->fin();
    }

    public function getId(array $combattants): int
    {
        return rand(0, count($combattants) - 1);
    }

    public function getCombattants(): array
    {
        return $this->domeDuTonnere;
    }

    public function getJoueur(array $combattants): Personnage
    {
        $index = $this->getId($combattants);
        $joueur = $combattants[$index];
        echo "Joueur tiré au sort : {$joueur->getNom()} (index {$index})\n";
        return $joueur;
    }

    public function tourDeJeu(): void
    {
        if (count($this->domeDuTonnere) < 2) {
            echo "L'arène n'est pas prête (au moins 2 combattants)!\n";
            return;
        }

        foreach ($this->domeDuTonnere as $attaquant) {
            if (!$attaquant->estVivant()) {
                continue;
            }

            $cibles = [];
            foreach ($this->domeDuTonnere as $c) {
                if ($c !== $attaquant && $c->estVivant()) {
                    $cibles[] = $c;
                }
            }

            if (count($cibles) === 0) {
                return;
            }

            $cible = $cibles[array_rand($cibles)];

            echo "{$attaquant->getNom()} attaque {$cible->getNom()} !\n";
            $attaquant->attaquer($cible);
        }
    }

    public function nettoyerMort(): void
    {
        $survivants = [];
        foreach ($this->domeDuTonnere as $c) {
            if ($c->estVivant()) {
                $survivants[] = $c;
            } else {
                echo "{$c->getNom()} est jeté(e) aux crocodiles.\n";
            }
        }
        $this->domeDuTonnere = array_values($survivants);
    }

    public function fin(): void
    {
        if (count($this->domeDuTonnere) == 1) {
            $vainqueur = $this->domeDuTonnere[0];
            if ($vainqueur->estVivant()) {
                echo "Nous avons enfin un vainqueur et celui ou celle ci s'appelle {$vainqueur->getNom()}";
            } else {
                echo "Plus personne en état de se battre.\n";
            }
        } elseif (count($this->domeDuTonnere) == 0) {
            echo "Plus personne dans l'arène.\n";
        }
    }
}

<?php
abstract class Personnage
{
    private int $force;
    private int $pv;
    private int $endurance;
    private string $nom;

    public function __construct(int $force, int $pv, int $endurance, string $nom)
    {
        $this->force = $force;
        $this->pv = $pv;
        $this->endurance = $endurance;
        $this->nom = $nom;
    }

    public function getForce(): int
    {
        return $this->force;
    }
    public function getPv(): int
    {
        return $this->pv;
    }
    public function getEndurance(): int
    {
        return $this->endurance;
    }
    public function getNom(): string
    {
        return $this->nom;
    }


    public function estVivant(): bool
    {
        if ($this->pv > 0) {
            return true;
        } else {
            return false;
        }
    }



    public function attaquer(Personnage $cible): void
    {
        if (!$this->estVivant()) {
            echo "{$this->getNom()} est K.O. et ne peut pas attaquer.\n";
            return;
        }
        if (!$cible->estVivant()) {
            echo "{$cible->getNom()} est déjà mort(e)...\n\n";
            return;
        }
        if ($this->getEndurance() <= 0) {
            echo "{$this->getNom()} ne peut plus attaquer\n";
            return;
        }

        $this->endurance -= 1;

        $restPv = $cible->getPv() - $this->getForce();

        if ($restPv > 0) {
            $cible->pv = $restPv;
            echo "{$cible->getNom()} a perdu {$this->getForce()} PV.\n";
            echo "{$cible->getNom()} a maintenant {$cible->getPv()} PV.\n\n";
        } else {
            $cible->pv = 0;
            echo "{$cible->getNom()} est mort. \n";
        }
    }

    public function afficher(): void
    {
        echo "Nom : {$this->getNom()}\n";
        echo "Force : {$this->getForce()}\n";
        echo "Endurance : {$this->getEndurance()}\n";
        echo "PV : {$this->getPv()}\n";
        echo "-------------------------\n";
    }
}

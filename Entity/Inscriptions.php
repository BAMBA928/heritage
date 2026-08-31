<?php

namespace src\Models\Entity;
class Inscriptions
{
    private ?int $id;
    private ?Eleves $Eleve;
    private ?AnneeScolaire $Annee;
    private ?Classes $Classe;
    private ?Utilisateurs $Utilisateur;
    private ?Statut $Statut;


    public function __construct(
    ?int $id = null,
    ?Eleves $Eleve = null,
    ?AnneeScolaire $Annee = null,
    ?Classes $Classe = null,
    ?Utilisateurs $Utilisateur = null,
    ?Statut $Statut = Statut::EN_ATTANTE
) {
    $this->id = $id;
    $this->Eleve = $Eleve;
    $this->Annee = $Annee;
    $this->Classe = $Classe;
    $this->Utilisateur = $Utilisateur;
    $this->Statut = $Statut;
}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getEleve(): ?Eleves
    {
        return $this->Eleve;
    }

    public function setEleve(?Eleves $Eleve): void
    {
        $this->Eleve = $Eleve;
    }

    public function getAnnee(): ?AnneeScolaire
    {
        return $this->Annee;
    }

    public function setAnnee(?AnneeScolaire $Annee): void
    {
        $this->Annee = $Annee;
    }

    public function getClasse(): ?Classes
    {
        return $this->Classe;
    }

    public function setClasse(?Classes $Classe): void
    {
        $this->Classe = $Classe;
    }

    public function getUtilisateur(): ?Utilisateurs
    {
        return $this->Utilisateur;
    }

    public function setUtilisateur(?Utilisateurs $Utilisateur): void
    {
        $this->Utilisateur = $Utilisateur;
    }
    public function getStatut(): ?Statut
    {
        return $this->Statut;
    }

    public function setStatut(?Statut $Statut): void
    {
        $this->Statut = $Statut;
    }


   public static function toEntity(\stdClass $objt): self
    {
        $inscriptions = new self(
            Eleve: Eleves::toEntity($objt),
            Annee: AnneeScolaire::toEntity($objt),
            Classe: classes::toEntity($objt),
            Utilisateur: Utilisateurs::toEntity($objt),
            Statut: Statut::from($objt->statut_inscription)

        );
        return $inscriptions;
    }
}

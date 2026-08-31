<?php

namespace src\Models\Entity;

/**
 * Classe abstraite : regroupe ce que Eleves, Tuteur et Utilisateurs
 * ont en commun (id, prenom, nom). On ne fait jamais `new Personne()`
 * directement — seules ses classes filles sont instanciables.
 */
abstract class Personne
{
    protected ?int $id;
    protected string $prenom;
    protected string $nom;

    public function __construct(
        ?int $id = null,
        string $prenom = '',
        string $nom = ''
    ) {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
}

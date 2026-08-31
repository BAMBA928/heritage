<?php

namespace src\Models\Entity;
require_once(dirname(__DIR__)."/Entity/Etablissement.php");

class Classes
{
    private ?int $id;
    private ?Etablissement $Etablissement;
    private string $nom;

    public function __construct(
        ?int $id = null,
        ?Etablissement $Etablissement = null,
        string $nom = ''
    ) {
        $this->id = $id;
        $this->Etablissement = $Etablissement;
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

    public function getEtablissement(): ?Etablissement
    {
        return $this->Etablissement;
    }

    public function setEtablissement(?int $Etablissement): void
    {
        $this->Etablissement = $Etablissement;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

     function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
     public static  function toEntity(\stdClass $objt): ?self
    {
        return new self(
            Etablissement: Etablissement::toEntity($objt),
            nom: $objt->classe_nom 
        );

    }
}
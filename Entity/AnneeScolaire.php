<?php

namespace src\Models\Entity;
class AnneeScolaire
{
    private ?int $id;
    private ?string $annee;
    private ?int $estActif;

    public function __construct(
        ?int $id = null,
        ?string $annee = null,
        ?int $estActif = 0
    ) {
        $this->id = $id;
        $this->annee = $annee;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getAnnee(): ?string
    {
        return $this->annee;
    }

    public function setAnnee(?string $annee): void
    {
        $this->annee = $annee;
    }

    public function getEstActif(): ?string
    {
        return $this->annee;
    }

    public function setEstActif(?string $annee): void
    {
        $this->annee = $annee;
    }
     public static function toEntity(\stdClass $objt): ?AnneeScolaire
    {

        return new AnneeScolaire(
            annee: $objt->annee ,
        );
        }
}
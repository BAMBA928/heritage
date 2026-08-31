<?php
namespace App\Entity;


class Commande{
private int $id;
private float $prix_final;
private float $reduction_appliquee;
private \DateTime $date_creation;

public function __construct(
    int $id,
    float $prix_final,
    float $reduction_appliquee,
    \DateTime $date_creation
) {
    $this->id = $id;
    $this->prix_final = $prix_final;
    $this->reduction_appliquee = $reduction_appliquee;
    $this->date_creation = $date_creation;
}

public function getId(): int
{
    return $this->id;
}

public function setId(int $id): void
{
    $this->id = $id;
}

public function getPrixFinal(): float
{
    return $this->prix_final;
}

public function setPrixFinal(float $prix_final): void
{
    $this->prix_final = $prix_final;
}

public function getReductionAppliquee(): float
{
    return $this->reduction_appliquee;
}

public function setReductionAppliquee(float $reduction_appliquee): void
{
    $this->reduction_appliquee = $reduction_appliquee;
}

public function getDateCreation(): \DateTime
{
    return $this->date_creation;
}

public function setDateCreation(\DateTime $date_creation): void
{
    $this->date_creation = $date_creation;
}


    
}
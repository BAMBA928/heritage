<?php

namespace src\Models\Entity;
class Transfert
{
    private ?int $id;
    private ?Inscriptions $Inscription;
    private ?string $type;

    public function __construct(
        ?int $id = null,
        ?int $Inscription = null,
        ?string $type = null
    ) {
        $this->id = $id;
        $this->Inscription = $Inscription;
        $this->type = $type;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getInscription(): ?Inscriptions
    {
        return $this->Inscription;
    }

    public function setInscription(?Inscriptions $Inscription): void
    {
        $this->Inscription = $Inscription;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }
}
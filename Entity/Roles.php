<?php

namespace src\Models\Entity;
class Roles
{
    private ?int $id;
    private string $role;

    public function __construct(
        ?int $id = null,
        string $role = ''
    ) {
        $this->id = $id;
        $this->role = $role;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }
      public static function toEntity(\stdClass $objt): ?self
      {

    return new self( role: $objt->role_nom);
        }
}
<?php

namespace src\Models\Entity;
require_once(dirname(__DIR__)."/Entity/Personne.php");
class Utilisateurs extends Personne
{
    private string $email;
    private string $motDePasse;
    private ?Roles $roles;

    public function __construct(
        ?int $id = null,
        string $prenom = '',
        string $nom = '',
        string $email = '',
        string $motDePasse = '',
        ?Roles $roles = null
    ) {
        parent::__construct($id, $prenom, $nom);
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->roles = $roles;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): void
    {
        $this->motDePasse = $motDePasse;
    }

    public function getRole(): ?Roles
    {
        return $this->roles;
    }

    public function setRoleId(?Roles $roles): void
    {
        $this->roles = $roles;
    }

    public static  function toEntity(\stdClass $objt): ?self
    {
    return new self(
            prenom:$objt->utilisateur_prenom ,
            nom: $objt->utilisateur_nom ,
            email: $objt->utilisateur_login ,
            motDePasse: $objt->utilisateur_password ,
            roles : Roles::toEntity($objt)
            

        );
        }
}
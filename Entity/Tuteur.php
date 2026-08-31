<?php

namespace src\Models\Entity;
require_once(dirname(__DIR__)."/Entity/Personne.php");
class Tuteur extends Personne
{
    private string $numero;
    private string $adresse;

    public function __construct(
        ?int $id = null,
        string $prenom = '',
        string $nom = '',
        string $numero = '',
        string $adresse = ''
    ) {
        parent::__construct($id, $prenom, $nom);
        $this->numero = $numero;
        $this->adresse = $adresse;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): void
    {
        $this->numero = $numero;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
    }
    public static    function toEntity(\stdClass $objt): ?self
    {
        return new self(
            prenom: $objt->tuteur_prenom ,
            nom: $objt->tuteur_nom ,
            numero: $objt->tuteur_numero ,
            adresse: $objt->tuteur_adresse
        );
        }
}
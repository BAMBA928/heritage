<?php


namespace src\Models\Entity;
require_once(dirname(__DIR__)."/Entity/Personne.php");
require_once(dirname(__DIR__)."/Entity/Tuteur.php");
class Eleves extends Personne
{
    private ?Tuteur $Tuteur;
    private string $ref;
    private string $numero;
    private ?string $adresse;
    private ?Sexe $sexe;
    private ?string $naissance;
    private ?string $lieu_naissance;

    public function __construct(
        ?int $id = null,
        ?Tuteur $Tuteur = null,
        string $ref = '',
        string $prenom = '',
        string $nom = '',
        string $numero = '',
        ?string $adresse = null,
        // ?Sexe $sexe = Sexe::MASCULIN,
        // ?string $naissance,
        // ?string $lieu_naissance,
    ) {
        parent::__construct($id, $prenom, $nom);
        $this->Tuteur = $Tuteur;
        $this->ref = $ref;
        $this->numero = $numero;
        $this->adresse = $adresse;
        // $this->$sexe;
        // $this->$naissance;
        // $this->$lieu_naissance;
    }

    public function getTuteur(): ?Tuteur
    {
        return $this->Tuteur;
    }

    public function setTuteur(?Tuteur $Tuteur): void
    {
        $this->Tuteur = $Tuteur;
    }

    public function getRef(): string
    {
        return $this->ref;
    }

    public function setRef(string $ref): void
    {
        $this->ref = $ref;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): void
    {
        $this->numero = $numero;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): void
    {
        $this->adresse = $adresse;
    }
       public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $sexe): void
    {
        $this->sexe = $sexe;
    }
           public function getDateNaissance(): ?string
    {
        return $this->naissance;
    }

    public function setDateNaissance(?string $naissance): void
    {
        $this->naissance = $naissance;
    }
               public function getLieuNaissance(): ?string
    {
        return $this->lieu_naissance;
    }

    public function setLieuNaissance(?string $lieu_naissance): void
    {
        $this->lieu_naissance = $lieu_naissance;
    }
      public static  function toEntity(\stdClass $objt): ?Eleves
    {

        return new Eleves(
            Tuteur: Tuteur::toEntity($objt),
            ref: $objt->eleve_ref,
            prenom: $objt->eleve_prenom,
            nom: $objt->eleve_nom,
            numero: $objt->eleve_numero,
            adresse: $objt->eleve_adresse
        );

    }
}
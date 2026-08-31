<?php
namespace Src\Core;
abstract class AbstractEntity
{
    protected int $id;
    protected \DateTime $date_creation;

    public function __construct(
        int $id,
        \DateTime $date_creation
    ) {
        $this->id = $id;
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

    public function getDateCreation(): \DateTime
    {
        return $this->date_creation;
    }

    public function setDateCreation(\DateTime $date_creation): void
    {
        $this->date_creation = $date_creation;
    }
}
<?php
namespace App\Models;
use App\DTO\CommandeDTO;
use App\Core\Database;
class CommandeRepository{

    public function save(CommandeDTO $dto): int
    {
        $sql = "INSERT INTO commandes (prix_final, reduction_appliquee)
                VALUES (:prix_final, :reduction_appliquee)";

       $commandeid = Database::executeUpdate($sql,[
                'prix_final'=>$dto->prixFinal,
                'reduction_appliquee'=>$dto->reductionAppliquee

       ]);


        return $commandeid;
    }

}


 


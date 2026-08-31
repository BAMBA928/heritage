<?php
require_once __DIR__.'/vendor/autoload.php';
use App\DTO\CommandeDTO;
use App\Models\CommandeRepository;


$dto = new CommandeDTO(7000,true);
$repository = new CommandeRepository();


$commade=$repository->save($dto);
echo "succes";




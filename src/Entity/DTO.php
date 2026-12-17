<?php

namespace App\Dto;

use App\Enum\StatutLocation;
use App\Enum\TypeMateriel;

final readonly class MaterielListDto
{
    public function __construct(
        public int $id,
        public string $libelle,
        public TypeMateriel $type,
        public int $quantiteDisponible,
        public ?StatutLocation $statut = null,
    ) {
    }
}

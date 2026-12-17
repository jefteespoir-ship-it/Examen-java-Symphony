<?php

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Entity\Stock;
use App\Enum\StatutLocation;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository,
    ) {
    }

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(?StatutLocation $statut = null): array
    {
        $stocks = $this->stockRepository->findStockAndClient();
        $result = [];

        /** @var Stock $stock */
        foreach ($stocks as $stock) {
            $result[] = new MaterielListDto(
                id: $stock->getId() ?? 0,
                libelle: (string) $stock->getLibelle(),
                type: $stock->getType(),
                quantiteDisponible: $stock->getQuantiteDisponible(),
                statut: $statut,
            );
        }

        return $result;
    }
}
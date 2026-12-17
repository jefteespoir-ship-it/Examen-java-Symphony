<?php

namespace App\Repository;

use App\Entity\Stock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Stock>
 */
class StockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stock::class);
    }

    /**
     * @return Stock[]
     */
    public function findStockAndClient(): array
    {
        $qb = $this->createQueryBuilder('s');

        // Si une relation client existe sur Stock, décommentez le leftJoin :
        // $qb->leftJoin('s.client', 'c')->addSelect('c');

        return $qb
            ->orderBy('s.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
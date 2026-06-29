<?php

namespace App\Repository;

use App\Entity\Medication;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MedicationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Medication::class);
    }

    public function findVisibleBySearch(?string $search = null, int $limit = 20): array
    {
        $qb = $this->createQueryBuilder('m')
            ->andWhere('m.isDeleted = :isDeleted')
            ->setParameter('isDeleted', false)
            ->setMaxResults($limit)
            ->orderBy('m.createdAt', 'DESC');

        if ($search) {
            $qb
                ->andWhere('m.name LIKE :q OR m.lab LIKE :q')
                ->setParameter('q', '%'.$search.'%');
        }

        return $qb->getQuery()->getResult();
    }
}

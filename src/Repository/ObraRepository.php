<?php

namespace App\Repository;

use App\Entity\Obra;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ObraRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Obra::class);
    }

    /** @return list<Obra> */
    public function findDestacadasDisponibles(int $limit = 6): array
    {
        return $this->createQueryBuilder('obra')
            ->andWhere('obra.destacada = :destacada')
            ->andWhere('obra.estado <> :vendida')
            ->setParameter('destacada', true)
            ->setParameter('vendida', 'vendida')
            ->orderBy('obra.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /** @return list<Obra> */
    public function findDisponiblesRecientes(int $limit = 6): array
    {
        return $this->createQueryBuilder('obra')
            ->andWhere('obra.estado <> :vendida')
            ->setParameter('vendida', 'vendida')
            ->orderBy('obra.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /** @return list<Obra> */
    public function findByEstado(?string $estado): array
    {
        $query = $this->createQueryBuilder('obra')->orderBy('obra.id', 'DESC');
        if ($estado !== null) {
            $query->andWhere('obra.estado = :estado')->setParameter('estado', $estado);
        }

        return $query->getQuery()->getResult();
    }
}

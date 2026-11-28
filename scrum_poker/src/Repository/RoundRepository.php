<?php

namespace App\Repository;

use App\Entity\Round;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RoundRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Round::class);
    }

	public function findRoundsOfRoom(string $roomCode): array
	{
		return $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :val')->
			setParameter('val', $roomCode)->
			orderBy('x.nr', 'ASC')->
			getQuery()->
			getResult();
	}
}

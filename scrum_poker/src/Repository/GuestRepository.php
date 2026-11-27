<?php

namespace App\Repository;

use App\Entity\Guest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class GuestRepository extends ServiceEntityRepository
{
	public function __construct(ManagerRegistry $registry)
	{
		parent::__construct($registry, Guest::class);
	}

	public function findGuestsOfRoom(string $roomCode): array
	{
		return $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :val')->
			setParameter('val', $roomCode)->
			orderBy('x.id', 'ASC')->
			getQuery()->
			getResult();
	}
}

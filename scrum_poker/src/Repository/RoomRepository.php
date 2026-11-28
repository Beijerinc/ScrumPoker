<?php

namespace App\Repository;

use App\Entity\Room;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Room::class);
    }

	public function exists(?string $roomCode): bool
	{
		if ($roomCode === null || trim($roomCode) === '')
		{
			return false;
		}

		return $this->createQueryBuilder('x')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult() != null;
	}

	public function createRoom(string $roomCode): Room
	{
		$now = new \DateTime();
		$room = new Room();
		$room->setCode($roomCode);
		$room->setCreatedOn($now);
		$room->setAccessedOn($now);

		return $room;
	}

	public function markRoomAsActive(string $roomCode)
	{
    	$this->createQueryBuilder('x')->
        	update()->
        	set('x.accessedOn', ':accessed_on')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			setParameter('accessed_on', new \DateTime())->
			getQuery()->
			execute();
	}
}

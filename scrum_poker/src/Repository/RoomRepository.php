<?php

namespace App\Repository;

use App\Entity\Room;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

class RoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Room::class);
    }

	public function getExistingRoom(?string $roomCode): ?Room
	{
		if ($roomCode === null || trim($roomCode) === '')
		{
			return null;
		}

		return $this->createQueryBuilder('x')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();
	}

	public function getExistingRoomCode(?string $roomCode): ?string
	{
		if ($roomCode === null || trim($roomCode) === '')
		{
			return null;
		}

		return $this->createQueryBuilder('x')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			select('x.code')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR);
	}

	public function getTheme(string $roomCode): string
	{
		return $this->createQueryBuilder('x')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			select('x.theme')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR) ?? 'theme-1';
	}

	public function changeRoomTheme(string $roomCode, string $theme): void
	{
		$this->createQueryBuilder('x')->
			update()->
			set('x.theme', ':theme')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			setParameter('theme', $theme)->
			getQuery()->
			execute();
	}

	public function createRoom(string $roomCode): Room
	{
		$now = new \DateTime();
		$room = new Room();
		$room->setCode($roomCode);
		$room->setTheme('theme-1');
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

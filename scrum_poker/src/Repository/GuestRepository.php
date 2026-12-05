<?php

namespace App\Repository;

use App\Entity\Guest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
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
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			orderBy('x.isHost', 'DESC')->
			addOrderBy('x.name', 'ASC')->
			getQuery()->
			getResult();
	}

	public function existsAndActive(string $roomCode, string $username): bool
	{
		if ($roomCode === null || trim($roomCode) === '')
		{
			return false;
		}

		if ($username === null || trim($username) === '')
		{
			return false;
		}

		$result = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.name = :username')->
			setParameter('username', $username)->
			andWhere('x.activeOn >= :active_on')->
			setParameter('active_on', new \DateTime('-1 minute'))->
			select('x.id')->
    		setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR);

		return $result !== null;
	}

	public function createHost(string $roomCode, string $username, string $userIcon): Guest
	{
		$now = new \DateTime();
		$guest = new Guest();
		$guest->setRoomCode($roomCode);
		$guest->setName($username);
		$guest->setIcon($userIcon);
		$guest->setIsHost(true);
		$guest->setActiveOn($now);

		return $guest;
	}

	public function createGuest(string $roomCode, string $username, string $userIcon): Guest
	{
		$now = new \DateTime();
		$guest = new Guest();
		$guest->setRoomCode($roomCode);
		$guest->setName($username);
		$guest->setIcon($userIcon);
		$guest->setIsHost(false);
		$guest->setActiveOn($now);

		return $guest;
	}

	public function markGuestAsActive(string $roomCode, string $username)
	{
    	$this->createQueryBuilder('x')->
        	update()->
        	set('x.activeOn', ':active_on')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.name = :username')->
			setParameter('username', $username)->
			setParameter('active_on', new \DateTime())->
			getQuery()->
			execute();
	}

	public function updateGuestIcon(string $roomCode, string $username, string $userIcon)
	{
		$this->createQueryBuilder('x')->
			update()->
			set('x.icon', ':icon')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.name = :username')->
			setParameter('username', $username)->
			setParameter('icon', $userIcon)->
			getQuery()->
			execute();
	}
}

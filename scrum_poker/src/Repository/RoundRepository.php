<?php

namespace App\Repository;

use App\Entity\Round;
use App\Model\CreateOrDeleteRoundsModel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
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
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			orderBy('x.nr', 'ASC')->
			getQuery()->
			getResult();
	}

	public function getEstimatesOfActiveRound(string $roomCode): ?array
	{
		$activeRoundEstimates = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			orderBy('x.nr', 'ASC')->
			select('x.estimates')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_ARRAY);

		return $activeRoundEstimates['estimates'] ?? null;
	}

	public function saveEstimateOnActiveRound(string $roomCode, string $estimateValue, string $username, string $userIcon): void
	{
		$activeRound = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			orderBy('x.nr', 'ASC')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();

		if ($activeRound === null) {
			return;
		}

		$estimates = $activeRound->getEstimates() ?? [];
		$found = false;

		foreach ($estimates as $index => $estimate) {
			if (($estimates[$index]['guest']['name'] ?? null) === $username) {
				$estimates[$index]['guest']['icon'] = $userIcon;
				$estimates[$index]['value'] = $estimateValue;
				$found = true;
				break;
			}
		}

		if (!$found) {
			$estimates[] = [
				'guest' => [
					'name' => $username,
					'icon' => $userIcon,
				],
				'value' => $estimateValue,
			];
		}

		$activeRound->setEstimates($estimates);
	}

	public function saveConsensusEstimateOnActiveRound(string $roomCode, string $estimateValue): void
	{
		$activeRound = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			orderBy('x.nr', 'ASC')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();

		if ($activeRound === null) {
			return;
		}

		$estimates = $activeRound->getEstimates() ?? [];
		$found = false;

		foreach ($estimates as $index => $estimate) {
			if (($estimates[$index]['guest']['name'] ?? null) === null) {
				$estimates[$index]['value'] = $estimateValue;
				$found = true;
				break;
			}
		}

		if (!$found) {
			$estimates[] = [
				'value' => $estimateValue,
			];
		}

		$activeRound->setEstimates($estimates);
	}

	public function getFutureRoundNames(string $roomCode): array
	{
		$activeRoundNr = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			select('x.nr')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR) ?? 0;
		$futureRoundNames = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.nr >= :round_nr')->
			setParameter('round_nr', $activeRoundNr)->
			orderBy('x.nr', 'ASC')->
			select("CASE WHEN x.name IS NULL OR x.name = '' THEN CONCAT('Round ', x.nr) ELSE x.name END AS name")->
			getQuery()->
			getResult(Query::HYDRATE_SCALAR_COLUMN);

		return $futureRoundNames;
	}

	public function createOrRenameRounds(string $roomCode, array $roundNames): CreateOrDeleteRoundsModel
	{
		$activeRoundNr = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			select('x.nr')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR) ?? 0;
		$futureRounds = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.nr >= :round_nr')->
			setParameter('round_nr', $activeRoundNr)->
			orderBy('x.nr', 'ASC')->
			getQuery()->
			getResult();

		$result = new CreateOrDeleteRoundsModel();

		for ($index = 0; $index < count($roundNames) || $index < count($futureRounds); $index++)
		{
			if ($index >= count($roundNames)) {
				$result->deletedRounds[] = $futureRounds[$index];
				continue;
			}

			if ($futureRounds[$index] ?? null) {
				$futureRounds[$index]->setName($roundNames[$index]);
			} else {
				$newRound = new Round();
				$newRound->setRoomCode($roomCode);
				$newRound->setNr($activeRoundNr + $index + 1);
				$newRound->setName($roundNames[$index]);

				$result->createdRounds[] = $newRound;
			}
		}

		return $result;
	}

	public function ensureNextRound(string $roomCode): ?Round
	{
		$activeRound = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();

		$nextRoundId = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.nr > :nr')->
			setParameter('nr', $activeRound?->getNr() ?? 0)->
			orderBy('x.nr', 'ASC')->
			select('x.id')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR);

		if ($nextRoundId !== null) {
			return null;
		}

		if ($activeRound !== null)
		{
			$activeRound->setIsActive(false);
		}

		$nextRound = new Round();
		$nextRound->setRoomCode($roomCode);
		$nextRound->setNr(($activeRound?->getNr() ?? 0) + 1);
		$nextRound->setIsActive(true);

		return $nextRound;
	}

	public function markNextRoundActive(string $roomCode): void
	{
		$activeRound = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			orderBy('x.nr', 'ASC')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();

		if ($activeRound === null) {
			$firstRound = $this->createQueryBuilder('x')->
				andWhere('x.roomCode = :room_code')->
				setParameter('room_code', $roomCode)->
				orderBy('x.nr', 'ASC')->
				setMaxResults(1)->
				getQuery()->
				getOneOrNullResult();

			if ($firstRound !== null) {
				$firstRound->setIsActive(true);
			}
			return;
		}

		$nextRound =$this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.nr > :nr')->
			setParameter('nr', $activeRound->getNr())->
			orderBy('x.nr', 'ASC')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult();

		if ($nextRound !== null) {
			$activeRound->setIsActive(false);
			$nextRound->setIsActive(true);
		}
	}

	public function hasFutureRounds(string $roomCode): bool
	{
		$activeRoundNr = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active')->
			setParameter('is_active', true)->
			select('x.nr')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR) ?? 0;

		$nextRoundId = $this->createQueryBuilder('x')->
			andWhere('x.roomCode = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.nr > :nr')->
			setParameter('nr', $activeRoundNr)->
			orderBy('x.nr', 'ASC')->
			select('x.id')->
			setMaxResults(1)->
			getQuery()->
			getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR);

		return $nextRoundId !== null;
	}

	public function markAllRoundsInactive(string $roomCode): void
	{
		$this->createQueryBuilder('x')->
			update()->
			set('x.isActive', ':is_active_after')->
			andWhere('x.code = :room_code')->
			setParameter('room_code', $roomCode)->
			andWhere('x.isActive = :is_active_before')->
			setParameter('is_active_before', true)->
			setParameter('is_active_after', false)->
			getQuery()->
			execute();
	}
}

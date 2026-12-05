<?php
namespace App\Service;

use App\Entity\Room;
use App\Repository\RoundRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;

class RoundService
{
    public function __construct(
		private RoundRepository $roundRepository,
		private EntityManagerInterface $entityManager
    ) {}

	public function saveEstimateOnActiveRound(string $roomCode, string $estimateValue, string $username, string $userIcon): void
	{
		$this->entityManager->beginTransaction();

		try {
			// NOTE: Lock the room to avoid multiple clients updating the estimate array and overwriting each others values.
			// The room is locked so that it's independent of the current round (in case of race conditions involving switching
			// rounds). We're not actually updating a room though, it's more like an application lock, but in the database to
			// maintain statelessness.
			$room = $this->entityManager->find(Room::class, $roomCode, LockMode::PESSIMISTIC_WRITE);

			$this->roundRepository->saveEstimateOnActiveRound($roomCode, $estimateValue, $username, $userIcon);

			$this->entityManager->flush();
			$this->entityManager->commit();
		} catch (\Throwable $e) {
			$this->entityManager->rollback();
			throw $e;
		}
	}

	public function saveConsensusEstimateOnActiveRound(string $roomCode, string $estimateValue): void
	{
		$this->entityManager->beginTransaction();

		try {
			// NOTE: Lock the room to avoid multiple clients updating the estimate array and overwriting each others values.
			// The room is locked so that it's independent of the current round (in case of race conditions involving switching
			// rounds). We're not actually updating a room though, it's more like an application lock, but in the database to
			// maintain statelessness.
			$room = $this->entityManager->find(Room::class, $roomCode, LockMode::PESSIMISTIC_WRITE);

			$this->roundRepository->saveConsensusEstimateOnActiveRound($roomCode, $estimateValue);

			$this->entityManager->flush();
			$this->entityManager->commit();
		} catch (\Throwable $e) {
			$this->entityManager->rollback();
			throw $e;
		}
	}

	public function getEstimates(string $roomCode): ?array
	{
		return $this->roundRepository->getEstimatesOfActiveRound($roomCode);
	}

	public function getRounds(string $roomCode): ?array
	{
		return $this->roundRepository->findRoundsOfRoom($roomCode);
	}
}

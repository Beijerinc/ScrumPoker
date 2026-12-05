<?php
namespace App\Controller;

use App\Model\FinishValidationResult;
use App\Model\RoundDescriptionModel;
use App\Model\ThemeModel;
use App\Model\TimerModel;
use App\Repository\RoomRepository;
use App\Repository\RoundRepository;
use App\Service\EventService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Mercure\Authorization;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/room')]
class RoomController extends AbstractController
{
    public function __construct(
		private SerializerInterface $serializer,
		private EntityManagerInterface $entityManager,
		private RoomRepository $roomRepository,
		private RoundRepository $roundRepository,
		private EventService $eventService
    ) {}

	#[Route('/{roomCode}/broadcast-connect', methods: ['POST'])]
	public function broadcastConnect(string $roomCode, Request $request, Authorization $authorization): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);

		$topic = 'Room/' . $roomCode;
		$authorization->setCookie($request, [$topic]);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-timer', name: 'broadcast-timer')]
	public function broadcastTimer(string $roomCode, #[MapRequestPayload] TimerModel $timerModel): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastTimer($roomCode, $timerModel);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/theme', name: 'theme-room')]
	public function themeRoom(string $roomCode, #[MapRequestPayload] ThemeModel $themeModel): Response
	{
		$this->roomRepository->changeRoomTheme($roomCode, $themeModel->theme);
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastThemeChanged($roomCode, $themeModel);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/get-future-rounds', name: 'get-future-rounds')]
	public function getFutureRounds(string $roomCode): Response
	{
		$futureRoundNames = $this->roundRepository->getFutureRoundNames($roomCode);
		return new Response($this->serializer->serialize($futureRoundNames, 'json'));
	}

	#[Route('/{roomCode}/save-rounds', name: 'save-rounds')]
	public function saveRounds(string $roomCode, #[MapRequestPayload] RoundDescriptionModel $roundDescriptionModel): Response
	{
		// Split round names on everything we can think of. Commas, semicolons, spaces, tabs, newlines. Makes it easier to
		// dump data from another source such as Excel.
		$rounds = $roundDescriptionModel->rounds ?? '';
		$roundNames = array_filter(array_map('trim', preg_split('/[,;\n\r\t]+/', $rounds)));

		$result = $this->roundRepository->createOrRenameRounds($roomCode, $roundNames);

		foreach ($result->createdRounds as $round) {
			$this->entityManager->persist($round);
		}

		foreach ($result->deletedRounds as $round) {
			$this->entityManager->remove($round);
		}

		$this->entityManager->flush();

		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastRoundsChanged($roomCode);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/next-round', name: 'next-round')]
	public function nextRound(string $roomCode): Response
	{
		$newRound = $this->roundRepository->ensureNextRound($roomCode);

		if ($newRound === null) {
			$this->roundRepository->markNextRoundActive($roomCode);
		}

		if ($newRound !== null) {
			$this->entityManager->persist($newRound);
		}

		$this->entityManager->flush();

		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastRoundsChanged($roomCode);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/validate-finish-session', name: 'validate-finish-session')]
	public function validateFinishSession(string $roomCode): Response
	{
		$result = new FinishValidationResult();
		$result->isValid = !$this->roundRepository->hasFutureRounds($roomCode);

		if (!$result->isValid) {
			$result->errorMessage = 'Some rounds have not been completed. Are you sure?';
		}

		$this->roomRepository->markRoomAsActive($roomCode);

		return new Response($this->serializer->serialize($result, 'json'));
	}

	#[Route('/{roomCode}/finish-session', name: 'finish-session')]
	public function finishSession(string $roomCode): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastSessionFinished($roomCode);

		return new Response('', Response::HTTP_OK);
	}
}

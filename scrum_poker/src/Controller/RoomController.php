<?php
namespace App\Controller;

use App\Model\FinishValidationResult;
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

	#[Route('/{roomCode}/broadcast-guests-changed', name: 'broadcast-guests-changed')]
	public function broadcastGuestsChanged(string $roomCode): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastGuestsChanged($roomCode);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-rounds-changed', name: 'broadcast-rounds-changed')]
	public function broadcastRoundsChanged(string $roomCode): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastRoundsChanged($roomCode);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-theme-changed', name: 'broadcast-theme-changed')]
	public function broadcastThemeChanged(string $roomCode, #[MapRequestPayload] ThemeModel $themeModel): Response
	{
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastThemeChanged($roomCode, $themeModel);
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

<?php
namespace App\Controller;

use App\Model\ThemeModel;
use App\Model\TimerModel;
use App\Repository\RoomRepository;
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
		private EventService $eventService
    ) {}

	#[Route('/{roomCode}/broadcast-connect', methods: ['POST'])]
	public function broadcastConnect(string $roomCode, Request $request, Authorization $authorization): Response
	{
		$topic = 'Room/' . $roomCode;
		$authorization->setCookie($request, [$topic]);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-timer', name: 'broadcast-timer')]
	public function broadcastTimer(string $roomCode, #[MapRequestPayload] TimerModel $timerModel): Response
	{
		$this->eventService->broadcastTimer($roomCode, $timerModel);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-guests-changed', name: 'broadcast-guests-changed')]
	public function broadcastGuestsChanged(string $roomCode): Response
	{
		$this->eventService->broadcastGuestsChanged($roomCode);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-rounds-changed', name: 'broadcast-rounds-changed')]
	public function broadcastRoundsChanged(string $roomCode): Response
	{
		$this->eventService->broadcastRoundsChanged($roomCode);
		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-theme-changed', name: 'broadcast-theme-changed')]
	public function broadcastThemeChanged(string $roomCode, #[MapRequestPayload] ThemeModel $themeModel): Response
	{
		$this->eventService->broadcastThemeChanged($roomCode, $themeModel);
		return new Response('', Response::HTTP_OK);
	}
}

<?php
namespace App\Controller;

use App\Model\ThemeModel;
use App\Model\TimerModel;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Mercure\Authorization;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/room')]
class RoomController extends AbstractController
{
    public function __construct(
		private SerializerInterface $serializer,
		private HubInterface $hub,
        private EntityManagerInterface $entityManager,
		private RoomRepository $roomRepository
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
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'timer_updated',
				'timeRemaining' => $timerModel->timeRemaining,
			])
		);

		$this->hub->publish($update);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-guests-changed', name: 'broadcast-guests-changed')]
	public function broadcastGuestsChanged(string $roomCode): Response
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'guests_changed',
			])
		);

		$this->hub->publish($update);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-rounds-changed', name: 'broadcast-rounds-changed')]
	public function broadcastRoundsChanged(string $roomCode): Response
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'rounds_changed',
			])
		);

		$this->hub->publish($update);

		return new Response('', Response::HTTP_OK);
	}

	#[Route('/{roomCode}/broadcast-theme-changed', name: 'broadcast-theme-changed')]
	public function broadcastThemeChanged(string $roomCode, #[MapRequestPayload] ThemeModel $themeModel): Response
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'theme_changed',
				'theme' => $themeModel->theme,
			])
		);

		$this->hub->publish($update);

		return new Response('', Response::HTTP_OK);
	}
}

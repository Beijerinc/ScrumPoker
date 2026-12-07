<?php
namespace App\Controller;

use App\Repository\RoomRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RoutesController extends AbstractController
{
	public function __construct(
		private RoomRepository $roomRepository
	) {}

	#[Route('/', name: 'lobby')]
	public function lobby(): Response
	{
		return $this->render('lobby.html.twig');
	}

	#[Route('/room/{roomCode}', name: 'room')]
	public function room(string $roomCode): Response
	{
		$room = $this->roomRepository->getExistingRoom($roomCode);
		return $this->render('room.html.twig', [
			'roomCode' => $room->getCode(),
			'theme' => $room->getTheme() ?? 'theme-1',
		]);
	}

	#[Route('/results/{roomCode}', name: 'results')]
	public function results(string $roomCode): Response
	{
		$room = $this->roomRepository->getExistingRoom($roomCode);
		return $this->render('results.html.twig', [
			'roomCode' => $room->getCode(),
		]);
	}
}

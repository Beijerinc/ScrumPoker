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
		$theme = $this->roomRepository->getTheme($roomCode);
		return $this->render('room.html.twig', [
			'roomCode' => $roomCode,
			'theme' => $theme,
		]);
	}

	#[Route('/results/{roomCode}', name: 'results')]
	public function results(string $roomCode): Response
	{
		return $this->render('results.html.twig', [
			'roomCode' => $roomCode,
		]);
	}
}

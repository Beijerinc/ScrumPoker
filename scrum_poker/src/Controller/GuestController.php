<?php
namespace App\Controller;

use App\Repository\GuestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/Guests')]
class GuestController extends AbstractController
{
    public function __construct(
		private SerializerInterface $serializer,
        private EntityManagerInterface $entityManager,
		private GuestRepository $guestRepository
    ) {}

	#[Route('/{roomCode}', name: 'get-guests-of-room')]
	public function getGuestsOfRoom(string $roomCode): Response
	{
		$guests = $this->guestRepository->findGuestsOfRoom($roomCode);
		return new Response($this->serializer->serialize($guests, 'json'));
	}
}

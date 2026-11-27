<?php
namespace App\Controller;

use App\Entity\Guest;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/Guests')]
class GuestController extends AbstractController
{
	#[Route('/{roomCode}', name: 'get-guests-of-room')]
	public function getGuestsOfRoom(string $roomCode, EntityManagerInterface $entityManager, SerializerInterface $serializer): Response
	{
		$guests = $entityManager->getRepository(Guest::class)->findGuestsOfRoom($roomCode);
		return new Response($serializer->serialize($guests, 'json'));
	}
}

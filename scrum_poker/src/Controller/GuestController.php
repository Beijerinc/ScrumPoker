<?php
namespace App\Controller;

use App\Model\GuestModel;
use App\Repository\GuestRepository;
use App\Repository\RoomRepository;
use App\Service\EventService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/guests')]
class GuestController extends AbstractController
{
    public function __construct(
		private SerializerInterface $serializer,
		private GuestRepository $guestRepository,
		private RoomRepository $roomRepository,
		private EventService $eventService
    ) {}

	#[Route('/{roomCode}', name: 'get-guests-of-room')]
	public function getGuestsOfRoom(string $roomCode): Response
	{
		$guests = $this->guestRepository->findGuestsOfRoom($roomCode);
		$this->roomRepository->markRoomAsActive($roomCode);
		return new Response($this->serializer->serialize($guests, 'json'));
	}

	#[Route('/{roomCode}/update', name: 'update-guest', methods: ['POST'])]
	public function updateGuest(string $roomCode, #[MapRequestPayload] GuestModel $guestModel): Response
	{
		$this->guestRepository->updateGuestIcon($roomCode, $guestModel->username, $guestModel->userIcon);
		$this->roomRepository->markRoomAsActive($roomCode);
		$this->eventService->broadcastGuestsChanged($roomCode);

		return new Response('', Response::HTTP_OK);
	}
}

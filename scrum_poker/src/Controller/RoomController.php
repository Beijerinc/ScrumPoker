<?php
namespace App\Controller;

use App\Entity\Room;
use App\Entity\Guest;
use App\Entity\Round;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class RoomController extends AbstractController
{
    #[Route('/test/create', name: 'create-test-data')]
    public function createTestData(EntityManagerInterface $entityManager): Response
    {
        $now = new \DateTime();
        $roomCode = 'TestRoom';

        $room = new Room();
        $room->setCode($roomCode);
        $room->setCreatedOn($now);
        $room->setAccessedOn($now);

        $guest1 = new Guest();
        $guest1->setRoomCode($roomCode);
        $guest1->setName('Jake');
        $guest1->setIcon('😎');
        $guest1->setisHost(true);
        $guest1->setActiveOn($now);
        $guest2 = new Guest();
        $guest2->setRoomCode($roomCode);
        $guest2->setName('Maria');
        $guest2->setIcon('🦔');
        $guest2->setisHost(false);
        $guest2->setActiveOn($now);
        $guest3 = new Guest();
        $guest3->setRoomCode($roomCode);
        $guest3->setName('Alex');
        $guest3->setIcon('👩🏿‍🤝‍🧑🏻');
        $guest3->setisHost(false);
        $guest3->setActiveOn($now);

        $round1 = new Round();
        $round1->setNr(1);
        $round1->setRoomCode($roomCode);
        $round2 = new Round();
        $round2->setNr(2);
        $round2->setRoomCode($roomCode);
        $round3 = new Round();
        $round3->setNr(3);
        $round3->setRoomCode($roomCode);
        $round3->setName('BLI 12351');
        $round4 = new Round();
        $round4->setNr(4);
        $round4->setRoomCode($roomCode);
        $round4->setName('BLI 16798');
        $round5 = new Round();
        $round5->setNr(5);
        $round5->setRoomCode($roomCode);
        $round5->setestimates([
            ['guest'=> [ 'name'=> 'Jake', 'icon'=> '😎'], 'value'=> 'A'],
            ['guest'=> [ 'name'=> 'Maria', 'icon'=> '🦔'], 'value'=> 'B'],
            ['guest'=> [ 'name'=> 'Alex', 'icon'=> '👩🏿‍🤝‍🧑🏻'], 'value'=> 'A'],
            ['value'=> 'A']
        ]);

        $entityManager->persist($room);

        $entityManager->persist($guest1);
        $entityManager->persist($guest2);
        $entityManager->persist($guest3);

        $entityManager->persist($round1);
        $entityManager->persist($round2);
        $entityManager->persist($round3);
        $entityManager->persist($round4);
        $entityManager->persist($round5);

        $entityManager->flush();

        return new Response('Created test data.');
    }

    #[Route('/test/read', name: 'read-test-data')]
    public function readTestData(EntityManagerInterface $entityManager, SerializerInterface $serializer): Response
    {
        $rooms = $entityManager->getRepository(Room::class)->findAll();
        $guests = $entityManager->getRepository(Guest::class)->findAll();
        $rounds = $entityManager->getRepository(Round::class)->findAll();

        return new Response('Read test data. But what\'s the point if it\'s not being output to the screen...'.PHP_EOL.
                $serializer->serialize($rooms, 'json').PHP_EOL.
                $serializer->serialize($guests, 'json').PHP_EOL.
                $serializer->serialize($rounds, 'json'),
            Response::HTTP_OK,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }
}
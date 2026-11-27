<?php
namespace App\Controller;

use App\Entity\Room;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RoomController extends AbstractController
{
    private static int $id = 1;

    #[Route('/room', name: 'test')]
    public function test(EntityManagerInterface $entityManager): Response
    {
        $now = new \DateTime();
        $room = new Room();
        $room->setCode('Room'.++self::$id);
        $room->setCreatedOn($now);
        $room->setAccessedOn($now);

        $entityManager->persist($room);
        $entityManager->flush();

        return new Response('Saved new room with code "'.$room->getCode().'"');
    }
}
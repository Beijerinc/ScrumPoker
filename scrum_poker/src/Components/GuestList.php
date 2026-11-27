<?php

namespace App\Components;

use App\Repository\GuestRepository;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent()]
class GuestList
{
	public string $roomCode;

	public function __construct(private GuestRepository $guestRepository)
	{
	}

	public function getGuests(): array
	{
		return $this->guestRepository->findGuestsOfRoom($this->roomCode);
	}
}
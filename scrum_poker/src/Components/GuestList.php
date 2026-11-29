<?php

namespace App\Components;

use App\Repository\GuestRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent()]
class GuestList
{
    use DefaultActionTrait;

	#[LiveProp(writable: true)]
	public string $roomCode;

	public function __construct(private GuestRepository $guestRepository)
	{
	}

	public function getGuests(): array
	{
		return $this->guestRepository->findGuestsOfRoom($this->roomCode);
	}
}
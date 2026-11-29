<?php

namespace App\Components;

use App\Repository\RoundRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent()]
class RoundList
{
    use DefaultActionTrait;

	#[LiveProp(writable: true)]
	public string $roomCode;

	public function __construct(private RoundRepository $roundRepository)
	{
	}

	public function getRounds(): array
	{
		return $this->roundRepository->findRoundsOfRoom($this->roomCode);
	}
}
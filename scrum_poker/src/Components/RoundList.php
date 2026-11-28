<?php

namespace App\Components;

use App\Repository\RoundRepository;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent()]
class RoundList
{
	public string $roomCode;

	public function __construct(private RoundRepository $roundRepository)
	{
	}

	public function getRounds(): array
	{
		return $this->roundRepository->findRoundsOfRoom($this->roomCode);
	}
}
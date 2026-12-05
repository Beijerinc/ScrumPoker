<?php

namespace App\Components;

use App\Service\RoundService;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;

#[AsTwigComponent()]
class ResultList
{
	public string $roomCode;

	#[ExposeInTemplate]
	public function getRounds(): ?array
	{
		return $this->roundService->getRounds($this->roomCode);
	}

	public function __construct(private RoundService $roundService)
	{
	}
}
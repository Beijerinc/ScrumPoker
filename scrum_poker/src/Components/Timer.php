<?php

namespace App\Components;

use App\Repository\RoundRepository;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent()]
class Timer
{
	public string $roomCode;

	public function __construct(private RoundRepository $roundRepository)
	{
	}
}
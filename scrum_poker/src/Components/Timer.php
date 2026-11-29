<?php

namespace App\Components;

use App\Repository\RoundRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent()]
class Timer
{
    use DefaultActionTrait;

	#[LiveProp(writable: true)]
	public string $roomCode;
	#[LiveProp(writable: true)]
	public ?int $timeRemaining;

	public function __construct(private RoundRepository $roundRepository)
	{
	}
}
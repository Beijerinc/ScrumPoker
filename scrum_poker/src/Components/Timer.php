<?php

namespace App\Components;

use App\Repository\RoundRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent()]
class Timer
{
    use DefaultActionTrait;

	#[LiveProp(writable: true)]
	public ?int $timeRemaining = null;

	#[LiveProp()]
	public bool $isHost = false;

	public function __construct(RequestStack $requestStack, private RoundRepository $roundRepository)
	{
		$this->isHost = $requestStack->getCurrentRequest()?->cookies->get('is_host') ?? false;
	}
}
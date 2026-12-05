<?php

namespace App\Components;

use App\Service\RoundService;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\TwigComponent\Attribute\FromMethod;

#[AsLiveComponent(template: new FromMethod('getTemplate'))]
class EstimatePicker
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
	public string $theme = 'theme-1';

	#[LiveProp(writable: true)]
	public ?string $selectedEstimate = null;

    #[LiveProp(writable: true)]
	public bool $isRoundOver = false;

	public function __construct(
		private RoundService $roundService)
	{
	}

    public function getTemplate(): string
    {
		if ($this->isRoundOver)
		{
		}

		switch ($this->theme) {
			case 'theme-1':
			default:
				return 'EstimatePicker-theme-1.html.twig';
			case 'theme-2':
				return 'EstimatePicker-theme-2.html.twig';
			case 'theme-3':
				return 'EstimatePicker-theme-3.html.twig';
		}
    }

	#[LiveAction]
	public function selected(#[LiveArg] string $value, #[LiveArg] string $roomCode, #[LiveArg] string $username, #[LiveArg] string $userIcon): void
	{
		$this->roundService->saveEstimateOnActiveRound($roomCode, $value, $username, $userIcon);
		$this->selectedEstimate = $value;
	}
}

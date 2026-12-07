<?php

namespace App\Components;

use App\Service\RoundService;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;
use Symfony\UX\TwigComponent\Attribute\FromMethod;

#[AsLiveComponent(template: new FromMethod('getTemplate'))]
class EstimatePicker
{
    use DefaultActionTrait;

    #[LiveProp()]
	public ?string $roomCode = null;

    #[LiveProp(writable: true)]
	public string $theme = 'theme-1';

	public ?string $selectedEstimate = null;

    #[LiveProp(writable: true)]
	public bool $isRoundOver = false;

	#[ExposeInTemplate]
	public function getEstimates(): ?array
	{
		if (!$this->isRoundOver)
		{
			return null;
		}

		return $this->roundService->getEstimates($this->roomCode);
	}

	public function __construct(
		private RoundService $roundService)
	{
	}

    public function getTemplate(): string
    {
		if ($this->isRoundOver)
		{
			switch ($this->theme) {
				case 'theme-1':
				default:
					return 'EstimatePicker-round-over-card-theme.html.twig';
				case 'theme-2':
				case 'theme-3':
					return 'EstimatePicker-round-over-icon-theme.html.twig';
			}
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
	public function selected(#[LiveArg] string $value, #[LiveArg] string $username, #[LiveArg] string $userIcon): void
	{
		$this->selectedEstimate = $value;
		$this->roundService->saveEstimateOnActiveRound($this->roomCode, $value, $username, $userIcon);
	}

	#[LiveAction]
	public function selectedConsensus(#[LiveArg] string $value): void
	{
		$this->selectedEstimate = $value;
		$this->roundService->saveConsensusEstimateOnActiveRound($this->roomCode, $value);
	}
}

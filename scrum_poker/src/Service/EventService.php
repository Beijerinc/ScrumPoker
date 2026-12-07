<?php
namespace App\Service;

use App\Model\ThemeModel;
use App\Model\TimerModel;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

class EventService
{
    public function __construct(
		private HubInterface $hub
    ) {}

	public function broadcastTimer(string $roomCode, TimerModel $timerModel)
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'timer_updated',
				'timeRemaining' => $timerModel->timeRemaining,
				'isInterrupted' => $timerModel->isInterrupted,
			])
		);

		$this->hub->publish($update);
	}

	public function broadcastGuestsChanged(string $roomCode)
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'guests_changed',
			])
		);

		$this->hub->publish($update);
	}

	public function broadcastRoundsChanged(string $roomCode)
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'rounds_changed',
			])
		);

		$this->hub->publish($update);
	}

	public function broadcastThemeChanged(string $roomCode, ThemeModel $themeModel)
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'theme_changed',
				'theme' => $themeModel->theme,
			])
		);

		$this->hub->publish($update);
	}

	public function broadcastSessionFinished(string $roomCode)
	{
		$update = new Update(
			'Room/'.$roomCode,
			json_encode([
				'event' => 'session_finished',
			])
		);

		$this->hub->publish($update);
	}
}

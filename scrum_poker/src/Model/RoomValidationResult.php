<?php

namespace App\Model;

class RoomValidationResult
{
	public bool $isValid = false;
	public ?string $username = null;
	public ?string $userIcon = null;
	public ?string $roomCode = null;
	public ?string $errorMessage = null;
}

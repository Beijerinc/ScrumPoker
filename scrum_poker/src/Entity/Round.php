<?php

namespace App\Entity;

use App\Repository\RoundRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoundRepository::class)]
class Round
{
	#[ORM\Id]
	#[ORM\GeneratedValue]
	#[ORM\Column]
	private ?int $id = null;

	#[ORM\Column(length: 8, nullable: true)]
	private ?string $roomCode = null;

	#[ORM\Column(type: Types::SMALLINT)]
	private ?int $nr = null;

	#[ORM\Column(length: 100, nullable: true)]
	private ?string $name = null;

	#[ORM\Column()]
	private ?bool $isActive = false;

	#[ORM\Column(nullable: true)]
	private ?array $estimates = null;

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getRoomCode(): ?string
	{
		return $this->roomCode;
	}

	public function setRoomCode(?string $roomCode): static
	{
		$this->roomCode = $roomCode;

		return $this;
	}

	public function getNr(): ?int
	{
		return $this->nr;
	}

	public function setNr(int $nr): static
	{
		$this->nr = $nr;

		return $this;
	}

	public function getName(): ?string
	{
		return $this->name;
	}

	public function setName(?string $name): static
	{
		$this->name = $name;

		return $this;
	}

	public function getIsActive(): ?bool
	{
		return $this->isActive;
	}

	public function setIsActive(bool $isActive): static
	{
		$this->isActive = $isActive;

		return $this;
	}

	public function getEstimates(): ?array
	{
		return $this->estimates;
	}

	public function setEstimates(?array $estimates): static
	{
		$this->estimates = $estimates;

		return $this;
	}
}

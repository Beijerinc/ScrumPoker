<?php

namespace App\Entity;

use App\Repository\RoomRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomRepository::class)]
class Room
{
	#[ORM\Id]
	#[ORM\Column(type: Types::STRING, length: 8)]
	private ?string $code = null;

	#[ORM\Column(type: Types::STRING, length: 50)]
	private ?string $theme = null;

	#[ORM\Column]
	private ?\DateTime $createdOn = null;

	#[ORM\Column]
	private ?\DateTime $accessedOn = null;

	public function getCode(): ?string
	{
		return $this->code;
	}

	public function setCode(string $code): static
	{
		$this->code = $code;

		return $this;
	}

	public function getTheme(): ?string
	{
		return $this->theme;
	}

	public function setTheme(string $theme): static
	{
		$this->theme = $theme;

		return $this;
	}

	public function getCreatedOn(): ?\DateTime
	{
		return $this->createdOn;
	}

	public function setCreatedOn(\DateTime $createdOn): static
	{
		$this->createdOn = $createdOn;

		return $this;
	}

	public function getAccessedOn(): ?\DateTime
	{
		return $this->accessedOn;
	}

	public function setAccessedOn(\DateTime $accessedOn): static
	{
		$this->accessedOn = $accessedOn;

		return $this;
	}
}

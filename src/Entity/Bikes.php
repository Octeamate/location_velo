<?php

declare(strict_types=1);

namespace App\Entity;

class Bikes
{
    private ?int $bike_id = null;
    private string $registration_number;
    private bool $availability;
    private ?string $photo = null;

    public function getBikeId(): ?int
    {
        return $this->bike_id;
    }

    public function setBikeId(?int $bike_id): self
    {
        $this->bike_id = $bike_id;

        return $this;
    }

    public function getRegistrationNumber(): string
    {
        return $this->registration_number;
    }

    public function setRegistrationNumber(string $registration_number): self
    {
        $this->registration_number = $registration_number;

        return $this;
    }

    public function getAvailability(): bool
    {
        return $this->availability;
    }

    public function setAvailability(bool $availability): self
    {
        $this->availability = $availability;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): self
    {
        $this->photo = $photo;

        return $this;
    }
}

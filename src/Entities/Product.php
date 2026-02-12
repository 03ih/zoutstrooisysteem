<?php

declare(strict_types=1);

namespace App\Entities;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "product")]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private int $id;

    #[ORM\Column(type: "string")]
    private string $name;

    #[ORM\Column(type: "string")]
    private string $location;

    #[ORM\Column(name: "duration_minutes", type: "integer")]
    private int $durationMinutes;

    #[ORM\Column(name: "frequency_below_minus4", type: "integer")]
    private int $frequencyBelowMinus4;

    #[ORM\Column(name: "frequency_minus4_to_minus1", type: "integer")]
    private int $frequencyMinus4ToMinus1;

    #[ORM\Column(name: "frequency_minus1_to_1", type: "integer")]
    private int $frequencyMinus1To1;

    #[ORM\Column(name: "frequency_above_1", type: "integer")]
    private int $frequencyAbove1;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function setLocation(string $location): void
    {
        $this->location = $location;
    }

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function setDurationMinutes(int $durationMinutes): void
    {
        $this->durationMinutes = $durationMinutes;
    }

    public function getFrequencyBelowMinus4(): int
    {
        return $this->frequencyBelowMinus4;
    }

    public function setFrequencyBelowMinus4(int $frequencyBelowMinus4): void
    {
        $this->frequencyBelowMinus4 = $frequencyBelowMinus4;
    }

    public function getFrequencyMinus4ToMinus1(): int
    {
        return $this->frequencyMinus4ToMinus1;
    }

    public function setFrequencyMinus4ToMinus1(int $frequencyMinus4ToMinus1): void
    {
        $this->frequencyMinus4ToMinus1 = $frequencyMinus4ToMinus1;
    }

    public function getFrequencyMinus1To1(): int
    {
        return $this->frequencyMinus1To1;
    }

    public function setFrequencyMinus1To1(int $frequencyMinus1To1): void
    {
        $this->frequencyMinus1To1 = $frequencyMinus1To1;
    }

    public function getFrequencyAbove1(): int
    {
        return $this->frequencyAbove1;
    }

    public function setFrequencyAbove1(int $frequencyAbove1): void
    {
        $this->frequencyAbove1 = $frequencyAbove1;
    }
}

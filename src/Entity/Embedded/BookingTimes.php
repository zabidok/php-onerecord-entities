<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Previously called Schedule. This object refers to times used for the Booking Option Request (preferences part of the request) or the Booking Option (times sur as LAT where there is a commitment from the carrier)
 */
#[ORM\Entity]
class BookingTimes
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Earliest acceptance date time (requested or proposed).
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $earliestAcceptanceTime = null;

    /**
     * Latest Acceptance time as per CargoIQ definition (requested, proposed or actual).
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $latestAcceptanceTime = null;

    /**
     * Latest arrival time at destination.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $latestArrivalTime = null;

    /**
     * Time of availability of the shipment as per CargoIQ definition.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $timeOfAvailability = null;

    /**
     * Total transit time as per CargoIQ definition, expressed as a duration.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $totalTransitTime = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getEarliestAcceptanceTime(): ?\DateTimeImmutable
    {
        return $this->earliestAcceptanceTime;
    }

    public function setEarliestAcceptanceTime(?\DateTimeImmutable $earliestAcceptanceTime): static
    {
        $this->earliestAcceptanceTime = $earliestAcceptanceTime;

        return $this;
    }

    public function getLatestAcceptanceTime(): ?\DateTimeImmutable
    {
        return $this->latestAcceptanceTime;
    }

    public function setLatestAcceptanceTime(?\DateTimeImmutable $latestAcceptanceTime): static
    {
        $this->latestAcceptanceTime = $latestAcceptanceTime;

        return $this;
    }

    public function getLatestArrivalTime(): ?\DateTimeImmutable
    {
        return $this->latestArrivalTime;
    }

    public function setLatestArrivalTime(?\DateTimeImmutable $latestArrivalTime): static
    {
        $this->latestArrivalTime = $latestArrivalTime;

        return $this;
    }

    public function getTimeOfAvailability(): ?\DateTimeImmutable
    {
        return $this->timeOfAvailability;
    }

    public function setTimeOfAvailability(?\DateTimeImmutable $timeOfAvailability): static
    {
        $this->timeOfAvailability = $timeOfAvailability;

        return $this;
    }

    public function getTotalTransitTime(): ?string
    {
        return $this->totalTransitTime;
    }

    public function setTotalTransitTime(?string $totalTransitTime): static
    {
        $this->totalTransitTime = $totalTransitTime;

        return $this;
    }
}

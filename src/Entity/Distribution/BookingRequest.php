<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Service\Booking;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A party, usually the freight forwarder, creates the BookingRequest in order to confirm the booking to the Carrier
 */
#[ORM\Entity]
class BookingRequest extends LogisticsObject
{
    /**
     * Reference to the Booking.
     */
    #[ORM\ManyToOne(targetEntity: Booking::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Booking $booking = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: BookingOption::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingOption $forBookingOption = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Regex(pattern: '/^[A-Z0-9]+$/')]
    private ?string $waybillNumber = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(length: 3, nullable: true)]
    #[Assert\Length(max: 3)]
    private ?string $waybillPrefix = null;

    public function getBooking(): ?Booking
    {
        return $this->booking;
    }

    public function setBooking(?Booking $booking): static
    {
        $this->booking = $booking;

        return $this;
    }

    public function getForBookingOption(): ?BookingOption
    {
        return $this->forBookingOption;
    }

    public function setForBookingOption(?BookingOption $forBookingOption): static
    {
        $this->forBookingOption = $forBookingOption;

        return $this;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->waybillNumber;
    }

    public function setWaybillNumber(?string $waybillNumber): static
    {
        $this->waybillNumber = $waybillNumber;

        return $this;
    }

    public function getWaybillPrefix(): ?string
    {
        return $this->waybillPrefix;
    }

    public function setWaybillPrefix(?string $waybillPrefix): static
    {
        $this->waybillPrefix = $waybillPrefix;

        return $this;
    }
}

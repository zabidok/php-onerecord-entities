<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Carrier;
use Zabidok\OneRecordEntities\Entity\Embedded\BookingTimes;
use Zabidok\OneRecordEntities\Entity\Embedded\CarrierProduct;
use Zabidok\OneRecordEntities\Entity\Embedded\StationRemarks;
use Zabidok\OneRecordEntities\Entity\Embedded\UnitsPreference;
use Zabidok\OneRecordEntities\Generated\Enum\BookingOptionStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Booking details
 */
#[ORM\Entity]
class BookingOption extends LogisticsObject
{
    /**
     * Additional information related to the Booking Option, e.g. sales details.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $additionalInformation = null;

    /**
     * Description of the alternatives proposed that do not match the Booking Option Request.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $alternatives = null;

    /**
     * Information about the Booking Times of a provided Booking Option.
     */
    #[ORM\ManyToOne(targetEntity: BookingTimes::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingTimes $bookingTimes = null;

    /**
     * Reference to the operating carrier.
     */
    #[ORM\ManyToOne(targetEntity: Carrier::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Carrier $carrier = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: CarrierProduct::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CarrierProduct $carrierProduct = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: BookingOptionRequest::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingOptionRequest $forBookingOptionRequest = null;

    /**
     * Reference to the Booking Request the of the Booking Option.
     */
    #[ORM\ManyToOne(targetEntity: BookingRequest::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingRequest $forBookingRequest = null;

    /**
     * Date and time of beginning of offer validity.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $offerValidFrom = null;

    /**
     * Date and time of end of offer validity.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $offerValidTo = null;

    /**
     * Price of the Booking (if different from the offer).
     */
    #[ORM\ManyToOne(targetEntity: Price::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Price $price = null;

    /**
     * Indicates if the Booking Option is a match to the Booking Option Request preferences.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $requestMatch = null;

    /**
     * Remarks related to specific stations in the routing (e.g. Embargo in XXX).
     *
     * @var Collection<int, StationRemarks>
     */
    #[ORM\ManyToMany(targetEntity: StationRemarks::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_option_station_remarks')]
    #[ORM\JoinColumn(name: 'booking_option_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'station_remarks_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $stationRemarks;

    /**
     * Status of the Booking Option.
     */
    #[ORM\Column(enumType: BookingOptionStatus::class, nullable: true)]
    private ?BookingOptionStatus $statusBookingOption = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, TransportLegs>
     */
    #[ORM\ManyToMany(targetEntity: TransportLegs::class)]
    #[ORM\JoinTable(name: 'booking_option_transport_legs')]
    #[ORM\JoinColumn(name: 'booking_option_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'transport_legs_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $transportLegs;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: UnitsPreference::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?UnitsPreference $unitsPreference = null;

    public function __construct()
    {
        parent::__construct();
        $this->stationRemarks = new ArrayCollection();
        $this->transportLegs = new ArrayCollection();
    }

    public function getAdditionalInformation(): ?string
    {
        return $this->additionalInformation;
    }

    public function setAdditionalInformation(?string $additionalInformation): static
    {
        $this->additionalInformation = $additionalInformation;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getAlternatives(): ?array
    {
        return $this->alternatives;
    }

    /**
     * @param list<string>|null $alternatives
     */
    public function setAlternatives(?array $alternatives): static
    {
        $this->alternatives = $alternatives;

        return $this;
    }

    public function getBookingTimes(): ?BookingTimes
    {
        return $this->bookingTimes;
    }

    public function setBookingTimes(?BookingTimes $bookingTimes): static
    {
        $this->bookingTimes = $bookingTimes;

        return $this;
    }

    public function getCarrier(): ?Carrier
    {
        return $this->carrier;
    }

    public function setCarrier(?Carrier $carrier): static
    {
        $this->carrier = $carrier;

        return $this;
    }

    public function getCarrierProduct(): ?CarrierProduct
    {
        return $this->carrierProduct;
    }

    public function setCarrierProduct(?CarrierProduct $carrierProduct): static
    {
        $this->carrierProduct = $carrierProduct;

        return $this;
    }

    public function getForBookingOptionRequest(): ?BookingOptionRequest
    {
        return $this->forBookingOptionRequest;
    }

    public function setForBookingOptionRequest(?BookingOptionRequest $forBookingOptionRequest): static
    {
        $this->forBookingOptionRequest = $forBookingOptionRequest;

        return $this;
    }

    public function getForBookingRequest(): ?BookingRequest
    {
        return $this->forBookingRequest;
    }

    public function setForBookingRequest(?BookingRequest $forBookingRequest): static
    {
        $this->forBookingRequest = $forBookingRequest;

        return $this;
    }

    public function getOfferValidFrom(): ?\DateTimeImmutable
    {
        return $this->offerValidFrom;
    }

    public function setOfferValidFrom(?\DateTimeImmutable $offerValidFrom): static
    {
        $this->offerValidFrom = $offerValidFrom;

        return $this;
    }

    public function getOfferValidTo(): ?\DateTimeImmutable
    {
        return $this->offerValidTo;
    }

    public function setOfferValidTo(?\DateTimeImmutable $offerValidTo): static
    {
        $this->offerValidTo = $offerValidTo;

        return $this;
    }

    public function getPrice(): ?Price
    {
        return $this->price;
    }

    public function setPrice(?Price $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function isRequestMatch(): ?bool
    {
        return $this->requestMatch;
    }

    public function setRequestMatch(?bool $requestMatch): static
    {
        $this->requestMatch = $requestMatch;

        return $this;
    }

    /**
     * @return Collection<int, StationRemarks>
     */
    public function getStationRemarks(): Collection
    {
        return $this->stationRemarks;
    }

    public function addStationRemark(StationRemarks $stationRemark): static
    {
        if (!$this->stationRemarks->contains($stationRemark)) {
            $this->stationRemarks->add($stationRemark);
        }

        return $this;
    }

    public function removeStationRemark(StationRemarks $stationRemark): static
    {
        if ($this->stationRemarks->removeElement($stationRemark) && $this->stationRemarks->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('stationRemarks');
        }

        return $this;
    }

    public function getStatusBookingOption(): ?BookingOptionStatus
    {
        return $this->statusBookingOption;
    }

    public function setStatusBookingOption(?BookingOptionStatus $statusBookingOption): static
    {
        $this->statusBookingOption = $statusBookingOption;

        return $this;
    }

    /**
     * @return Collection<int, TransportLegs>
     */
    public function getTransportLegs(): Collection
    {
        return $this->transportLegs;
    }

    public function addTransportLeg(TransportLegs $transportLeg): static
    {
        if (!$this->transportLegs->contains($transportLeg)) {
            $this->transportLegs->add($transportLeg);
        }

        return $this;
    }

    public function removeTransportLeg(TransportLegs $transportLeg): static
    {
        if ($this->transportLegs->removeElement($transportLeg) && $this->transportLegs->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('transportLegs');
        }

        return $this;
    }

    public function getUnitsPreference(): ?UnitsPreference
    {
        return $this->unitsPreference;
    }

    public function setUnitsPreference(?UnitsPreference $unitsPreference): static
    {
        $this->unitsPreference = $unitsPreference;

        return $this;
    }
}

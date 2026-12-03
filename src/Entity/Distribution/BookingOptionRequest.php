<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Embedded\BookingPreferences;
use Zabidok\OneRecordEntities\Entity\Embedded\BookingTimes;
use Zabidok\OneRecordEntities\Entity\Embedded\CarrierProduct;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\UnitsPreference;
use Zabidok\OneRecordEntities\Entity\Service\Booking;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Request object, refers to the Quote request or Booking request
 */
#[ORM\Entity]
class BookingOptionRequest extends LogisticsObject
{
    /**
     * Reference to all Booking Options.
     *
     * @var Collection<int, BookingOption>
     */
    #[ORM\ManyToMany(targetEntity: BookingOption::class)]
    #[ORM\JoinTable(name: 'booking_option_request_booking_options')]
    #[ORM\JoinColumn(name: 'booking_option_request_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'booking_option_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $bookingOptions;

    /**
     * Reference to the Booking preferences.
     */
    #[ORM\ManyToOne(targetEntity: BookingPreferences::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingPreferences $bookingPreference = null;

    /**
     * Reference to the BookingShipment if required.
     */
    #[ORM\ManyToOne(targetEntity: BookingShipment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingShipment $bookingShipmentDetails = null;

    /**
     * Reference to the Booking to update.
     */
    #[ORM\ManyToOne(targetEntity: Booking::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Booking $bookingToUpdate = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: CarrierProduct::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CarrierProduct $carrierProduct = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_option_request_involved_parties')]
    #[ORM\JoinColumn(name: 'booking_option_request_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Indication if shipper is a Known Shipper as per TSA grant.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $knownShipper = null;

    /**
     * Schedule preferences of the request.
     */
    #[ORM\ManyToOne(targetEntity: BookingTimes::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingTimes $timePreferences = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, TransportLegs>
     */
    #[ORM\ManyToMany(targetEntity: TransportLegs::class)]
    #[ORM\JoinTable(name: 'booking_option_request_transport_legs')]
    #[ORM\JoinColumn(name: 'booking_option_request_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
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
        $this->bookingOptions = new ArrayCollection();
        $this->involvedParties = new ArrayCollection();
        $this->transportLegs = new ArrayCollection();
    }

    /**
     * @return Collection<int, BookingOption>
     */
    public function getBookingOptions(): Collection
    {
        return $this->bookingOptions;
    }

    public function addBookingOption(BookingOption $bookingOption): static
    {
        if (!$this->bookingOptions->contains($bookingOption)) {
            $this->bookingOptions->add($bookingOption);
        }

        return $this;
    }

    public function removeBookingOption(BookingOption $bookingOption): static
    {
        if ($this->bookingOptions->removeElement($bookingOption) && $this->bookingOptions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('bookingOptions');
        }

        return $this;
    }

    public function getBookingPreference(): ?BookingPreferences
    {
        return $this->bookingPreference;
    }

    public function setBookingPreference(?BookingPreferences $bookingPreference): static
    {
        $this->bookingPreference = $bookingPreference;

        return $this;
    }

    public function getBookingShipmentDetails(): ?BookingShipment
    {
        return $this->bookingShipmentDetails;
    }

    public function setBookingShipmentDetails(?BookingShipment $bookingShipmentDetails): static
    {
        $this->bookingShipmentDetails = $bookingShipmentDetails;

        return $this;
    }

    public function getBookingToUpdate(): ?Booking
    {
        return $this->bookingToUpdate;
    }

    public function setBookingToUpdate(?Booking $bookingToUpdate): static
    {
        $this->bookingToUpdate = $bookingToUpdate;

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

    /**
     * @return Collection<int, Party>
     */
    public function getInvolvedParties(): Collection
    {
        return $this->involvedParties;
    }

    public function addInvolvedParty(Party $involvedParty): static
    {
        if (!$this->involvedParties->contains($involvedParty)) {
            $this->involvedParties->add($involvedParty);
        }

        return $this;
    }

    public function removeInvolvedParty(Party $involvedParty): static
    {
        if ($this->involvedParties->removeElement($involvedParty) && $this->involvedParties->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('involvedParties');
        }

        return $this;
    }

    public function isKnownShipper(): ?bool
    {
        return $this->knownShipper;
    }

    public function setKnownShipper(?bool $knownShipper): static
    {
        $this->knownShipper = $knownShipper;

        return $this;
    }

    public function getTimePreferences(): ?BookingTimes
    {
        return $this->timePreferences;
    }

    public function setTimePreferences(?BookingTimes $timePreferences): static
    {
        $this->timePreferences = $timePreferences;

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

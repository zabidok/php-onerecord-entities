<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Service;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsService;
use Zabidok\OneRecordEntities\Entity\Agent\Carrier;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Core\Waybill;
use Zabidok\OneRecordEntities\Entity\Distribution\BookingOptionRequest;
use Zabidok\OneRecordEntities\Entity\Distribution\BookingRequest;
use Zabidok\OneRecordEntities\Entity\Distribution\BookingShipment;
use Zabidok\OneRecordEntities\Entity\Distribution\TransportLegs;
use Zabidok\OneRecordEntities\Entity\Embedded\BookingSegment;
use Zabidok\OneRecordEntities\Entity\Embedded\BookingTimes;
use Zabidok\OneRecordEntities\Entity\Embedded\CarrierProduct;
use Zabidok\OneRecordEntities\Entity\Embedded\StationRemarks;
use Zabidok\OneRecordEntities\Generated\Enum\BookingStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Booking object refers to a confirmed booking
 */
#[ORM\Entity]
class Booking extends LogisticsService
{
    /**
     * Additional information related to the Booking Option, e.g. sales details.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $additionalInformation = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $arrivalLocation = null;

    /**
     * Reference to the Booking Request.
     */
    #[ORM\ManyToOne(targetEntity: BookingRequest::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingRequest $bookingRequest = null;

    /**
     * Information about booking segments - physics allocated to a specific transport leg.
     *
     * @var Collection<int, BookingSegment>
     */
    #[ORM\ManyToMany(targetEntity: BookingSegment::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_booking_segments')]
    #[ORM\JoinColumn(name: 'booking_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'booking_segment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $bookingSegments;

    /**
     * Reference to the BookingShipment if required.
     */
    #[ORM\ManyToOne(targetEntity: BookingShipment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?BookingShipment $bookingShipmentDetails = null;

    /**
     * Status of the Booking.
     */
    #[ORM\Column(enumType: BookingStatus::class, nullable: true)]
    private ?BookingStatus $bookingStatus = null;

    /**
     * Information about the Booking Times of a provided Booking Option.
     *
     * @var Collection<int, BookingTimes>
     */
    #[ORM\ManyToMany(targetEntity: BookingTimes::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_booking_times')]
    #[ORM\JoinColumn(name: 'booking_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'booking_times_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $bookingTimes;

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
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $departureLocation = null;

    /**
     * Reference to the Waybill object.
     */
    #[ORM\ManyToOne(targetEntity: Waybill::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Waybill $issuedForWaybill = null;

    /**
     * The shipper or its Agent may enter the appropriate optional shipping.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shippingInfo = null;

    /**
     * Optional shipping reference number if any.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shippingRefNo = null;

    /**
     * Remarks related to specific stations in the routing (e.g. Embargo in XXX).
     *
     * @var Collection<int, StationRemarks>
     */
    #[ORM\ManyToMany(targetEntity: StationRemarks::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_station_remarks')]
    #[ORM\JoinColumn(name: 'booking_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'station_remarks_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $stationRemarks;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, TransportLegs>
     */
    #[ORM\ManyToMany(targetEntity: TransportLegs::class)]
    #[ORM\JoinTable(name: 'booking_transport_legs')]
    #[ORM\JoinColumn(name: 'booking_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'transport_legs_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $transportLegs;

    /**
     * References to BookingOptionRequests that request to update the Booking.
     *
     * @var Collection<int, BookingOptionRequest>
     */
    #[ORM\ManyToMany(targetEntity: BookingOptionRequest::class)]
    #[ORM\JoinTable(name: 'booking_update_booking_option_requests')]
    #[ORM\JoinColumn(name: 'booking_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'booking_option_request_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $updateBookingOptionRequests;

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

    public function __construct()
    {
        parent::__construct();
        $this->bookingSegments = new ArrayCollection();
        $this->bookingTimes = new ArrayCollection();
        $this->stationRemarks = new ArrayCollection();
        $this->transportLegs = new ArrayCollection();
        $this->updateBookingOptionRequests = new ArrayCollection();
    }

    /**
     * @return list<string>|null
     */
    public function getAdditionalInformation(): ?array
    {
        return $this->additionalInformation;
    }

    /**
     * @param list<string>|null $additionalInformation
     */
    public function setAdditionalInformation(?array $additionalInformation): static
    {
        $this->additionalInformation = $additionalInformation;

        return $this;
    }

    public function getArrivalLocation(): ?Location
    {
        return $this->arrivalLocation;
    }

    public function setArrivalLocation(?Location $arrivalLocation): static
    {
        $this->arrivalLocation = $arrivalLocation;

        return $this;
    }

    public function getBookingRequest(): ?BookingRequest
    {
        return $this->bookingRequest;
    }

    public function setBookingRequest(?BookingRequest $bookingRequest): static
    {
        $this->bookingRequest = $bookingRequest;

        return $this;
    }

    /**
     * @return Collection<int, BookingSegment>
     */
    public function getBookingSegments(): Collection
    {
        return $this->bookingSegments;
    }

    public function addBookingSegment(BookingSegment $bookingSegment): static
    {
        if (!$this->bookingSegments->contains($bookingSegment)) {
            $this->bookingSegments->add($bookingSegment);
        }

        return $this;
    }

    public function removeBookingSegment(BookingSegment $bookingSegment): static
    {
        if ($this->bookingSegments->removeElement($bookingSegment) && $this->bookingSegments->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('bookingSegments');
        }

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

    public function getBookingStatus(): ?BookingStatus
    {
        return $this->bookingStatus;
    }

    public function setBookingStatus(?BookingStatus $bookingStatus): static
    {
        $this->bookingStatus = $bookingStatus;

        return $this;
    }

    /**
     * @return Collection<int, BookingTimes>
     */
    public function getBookingTimes(): Collection
    {
        return $this->bookingTimes;
    }

    public function addBookingTime(BookingTimes $bookingTime): static
    {
        if (!$this->bookingTimes->contains($bookingTime)) {
            $this->bookingTimes->add($bookingTime);
        }

        return $this;
    }

    public function removeBookingTime(BookingTimes $bookingTime): static
    {
        if ($this->bookingTimes->removeElement($bookingTime) && $this->bookingTimes->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('bookingTimes');
        }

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

    public function getDepartureLocation(): ?Location
    {
        return $this->departureLocation;
    }

    public function setDepartureLocation(?Location $departureLocation): static
    {
        $this->departureLocation = $departureLocation;

        return $this;
    }

    public function getIssuedForWaybill(): ?Waybill
    {
        return $this->issuedForWaybill;
    }

    public function setIssuedForWaybill(?Waybill $issuedForWaybill): static
    {
        $this->issuedForWaybill = $issuedForWaybill;

        return $this;
    }

    public function getShippingInfo(): ?string
    {
        return $this->shippingInfo;
    }

    public function setShippingInfo(?string $shippingInfo): static
    {
        $this->shippingInfo = $shippingInfo;

        return $this;
    }

    public function getShippingRefNo(): ?string
    {
        return $this->shippingRefNo;
    }

    public function setShippingRefNo(?string $shippingRefNo): static
    {
        $this->shippingRefNo = $shippingRefNo;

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

    /**
     * @return Collection<int, BookingOptionRequest>
     */
    public function getUpdateBookingOptionRequests(): Collection
    {
        return $this->updateBookingOptionRequests;
    }

    public function addUpdateBookingOptionRequest(BookingOptionRequest $updateBookingOptionRequest): static
    {
        if (!$this->updateBookingOptionRequests->contains($updateBookingOptionRequest)) {
            $this->updateBookingOptionRequests->add($updateBookingOptionRequest);
        }

        return $this;
    }

    public function removeUpdateBookingOptionRequest(BookingOptionRequest $updateBookingOptionRequest): static
    {
        if ($this->updateBookingOptionRequests->removeElement($updateBookingOptionRequest) && $this->updateBookingOptionRequests->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('updateBookingOptionRequests');
        }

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

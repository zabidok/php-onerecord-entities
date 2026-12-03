<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dangerous goods declaration
 */
#[ORM\Entity]
class DgDeclaration extends LogisticsObject
{
    /**
     * Contains the Special Handling Code related to the prescribed limitation. Hardcoded to PASSENGER AND CARGO AIRCRAFT or CARGO AIRCRAFT ONLY. This field is mandatory for air (Air).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $aircraftLimitationInformation = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $arrivalLocation = null;

    /**
     * Contains the warning message complying with the regulations text note. This field is mandatory for air (Air).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $complianceDeclarationText = null;

    /**
     * Date and time at which the DgDeclaration was declared.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $declarationDate = null;

    /**
     * Reference to the Location the DgDeclaration was declared at.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $declarationPlace = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $departureLocation = null;

    /**
     * Indicates an exclusive use shipment.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $exclusiveUseIndicator = null;

    /**
     * Free text. This may include items such as Control temperature for substances stabilized by temperature control, name and telephone number of a responsible person for infectious substances.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $handlingInformation = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: PieceDg::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?PieceDg $issuedForPiece = null;

    /**
     * Contains the shipper's declaration to comply with the regulations text note. Free text . This field is mandatory for air (Air).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shipperDeclarationText = null;

    /**
     * Optional shipping reference number if any.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shippingRefNo = null;

    public function getAircraftLimitationInformation(): ?string
    {
        return $this->aircraftLimitationInformation;
    }

    public function setAircraftLimitationInformation(?string $aircraftLimitationInformation): static
    {
        $this->aircraftLimitationInformation = $aircraftLimitationInformation;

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

    public function getComplianceDeclarationText(): ?string
    {
        return $this->complianceDeclarationText;
    }

    public function setComplianceDeclarationText(?string $complianceDeclarationText): static
    {
        $this->complianceDeclarationText = $complianceDeclarationText;

        return $this;
    }

    public function getDeclarationDate(): ?\DateTimeImmutable
    {
        return $this->declarationDate;
    }

    public function setDeclarationDate(?\DateTimeImmutable $declarationDate): static
    {
        $this->declarationDate = $declarationDate;

        return $this;
    }

    public function getDeclarationPlace(): ?Location
    {
        return $this->declarationPlace;
    }

    public function setDeclarationPlace(?Location $declarationPlace): static
    {
        $this->declarationPlace = $declarationPlace;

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

    public function isExclusiveUseIndicator(): ?bool
    {
        return $this->exclusiveUseIndicator;
    }

    public function setExclusiveUseIndicator(?bool $exclusiveUseIndicator): static
    {
        $this->exclusiveUseIndicator = $exclusiveUseIndicator;

        return $this;
    }

    public function getHandlingInformation(): ?string
    {
        return $this->handlingInformation;
    }

    public function setHandlingInformation(?string $handlingInformation): static
    {
        $this->handlingInformation = $handlingInformation;

        return $this;
    }

    public function getIssuedForPiece(): ?PieceDg
    {
        return $this->issuedForPiece;
    }

    public function setIssuedForPiece(?PieceDg $issuedForPiece): static
    {
        $this->issuedForPiece = $issuedForPiece;

        return $this;
    }

    public function getShipperDeclarationText(): ?string
    {
        return $this->shipperDeclarationText;
    }

    public function setShipperDeclarationText(?string $shipperDeclarationText): static
    {
        $this->shipperDeclarationText = $shipperDeclarationText;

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
}

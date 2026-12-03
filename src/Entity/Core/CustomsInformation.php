<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Doctrine\ORM\Mapping as ORM;

/**
 * Customs information details
 */
#[ORM\Entity]
class CustomsInformation extends LogisticsObject
{
    /**
     * Customs, Security and Regulatory Control Information Identifier. Coded indicator qualifying Customs related information: Item Number "I", Exemption Legend "L", System Downtime Reference "S", Unique Consignment Reference Number "U", Movement Reference Number "M" . Refers to Code List 1.1. Condition: At least one of the three elements (Country Code, Information Identifier or Customs, Security and Regulatory Control Information Identifier) must be completed.
     */
    #[ORM\Column(nullable: true)]
    private ?string $contentCode = null;

    /**
     * Country details. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $country = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Piece::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Piece $issuedForPiece = null;

    /**
     * Reference to the shipment the document was issued for.
     */
    #[ORM\ManyToOne(targetEntity: Shipment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Shipment $issuedForShipment = null;

    /**
     * Free text for customs remarks, not used in OCI Composition Rules Table.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $note = null;

    /**
     * Integer holding the oci line number when upcasting multi-line oci structures from CIMP/CXML.
     */
    #[ORM\Column(nullable: true)]
    private ?int $ociLineNumber = null;

    /**
     * Supplementary Customs, Security and Regulatory Control Information.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $otherCustomsInformation = null;

    /**
     * Information Identifier. Code identifying a piece of information/entity e.g. "IMP" for import, "EXP" for export, "AGT" for Agent, "ISS" for The Regulated Agent Issuing the Security Status for a Consignment etc. Condition: At least one of the three elements (Country Code, Information Identifier or Customs, Security and Regulatory Control Information Identifier) must be completed.
     */
    #[ORM\Column(nullable: true)]
    private ?string $subjectCode = null;

    public function getContentCode(): ?string
    {
        return $this->contentCode;
    }

    public function setContentCode(?string $contentCode): static
    {
        $this->contentCode = $contentCode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getIssuedForPiece(): ?Piece
    {
        return $this->issuedForPiece;
    }

    public function setIssuedForPiece(?Piece $issuedForPiece): static
    {
        $this->issuedForPiece = $issuedForPiece;

        return $this;
    }

    public function getIssuedForShipment(): ?Shipment
    {
        return $this->issuedForShipment;
    }

    public function setIssuedForShipment(?Shipment $issuedForShipment): static
    {
        $this->issuedForShipment = $issuedForShipment;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getOciLineNumber(): ?int
    {
        return $this->ociLineNumber;
    }

    public function setOciLineNumber(?int $ociLineNumber): static
    {
        $this->ociLineNumber = $ociLineNumber;

        return $this;
    }

    public function getOtherCustomsInformation(): ?string
    {
        return $this->otherCustomsInformation;
    }

    public function setOtherCustomsInformation(?string $otherCustomsInformation): static
    {
        $this->otherCustomsInformation = $otherCustomsInformation;

        return $this;
    }

    public function getSubjectCode(): ?string
    {
        return $this->subjectCode;
    }

    public function setSubjectCode(?string $subjectCode): static
    {
        $this->subjectCode = $subjectCode;

        return $this;
    }
}

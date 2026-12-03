<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Company;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference documents details
 */
#[ORM\Entity]
class ExternalReference extends LogisticsObject
{
    /**
     * Checksum of the document to validate its integrity.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $checksum = null;

    /**
     * Location of the document, e.g. location where the document was emitted.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $createdAtLocation = null;

    /**
     * Unique document identifier.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $documentIdentifier = null;

    /**
     * Link to the document, e.g. URL of the file where it is hosted.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $documentLink = null;

    /**
     * If no DocumentType provided, name of the referenced document.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $documentName = null;

    /**
     * Type of the referenced document . Can refer UNEDIFACT 11  e.g. 740 - Air Waybill, but not limited to.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $documentType = null;

    /**
     * Document version number.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $documentVersion = null;

    /**
     * Document originator details and contacts.
     */
    #[ORM\ManyToOne(targetEntity: Company::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Company $originator = null;

    /**
     * References to the LogisticsObjects referring to this external reference.
     *
     * @var Collection<int, LogisticsObject>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsObject::class)]
    #[ORM\JoinTable(name: 'external_reference_reference_for_objects')]
    #[ORM\JoinColumn(name: 'external_reference_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $referenceForObjects;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $validFrom = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $validUntil = null;

    public function __construct()
    {
        parent::__construct();
        $this->referenceForObjects = new ArrayCollection();
    }

    public function getChecksum(): ?string
    {
        return $this->checksum;
    }

    public function setChecksum(?string $checksum): static
    {
        $this->checksum = $checksum;

        return $this;
    }

    public function getCreatedAtLocation(): ?Location
    {
        return $this->createdAtLocation;
    }

    public function setCreatedAtLocation(?Location $createdAtLocation): static
    {
        $this->createdAtLocation = $createdAtLocation;

        return $this;
    }

    public function getDocumentIdentifier(): ?string
    {
        return $this->documentIdentifier;
    }

    public function setDocumentIdentifier(?string $documentIdentifier): static
    {
        $this->documentIdentifier = $documentIdentifier;

        return $this;
    }

    public function getDocumentLink(): ?string
    {
        return $this->documentLink;
    }

    public function setDocumentLink(?string $documentLink): static
    {
        $this->documentLink = $documentLink;

        return $this;
    }

    public function getDocumentName(): ?string
    {
        return $this->documentName;
    }

    public function setDocumentName(?string $documentName): static
    {
        $this->documentName = $documentName;

        return $this;
    }

    public function getDocumentType(): ?string
    {
        return $this->documentType;
    }

    public function setDocumentType(?string $documentType): static
    {
        $this->documentType = $documentType;

        return $this;
    }

    public function getDocumentVersion(): ?string
    {
        return $this->documentVersion;
    }

    public function setDocumentVersion(?string $documentVersion): static
    {
        $this->documentVersion = $documentVersion;

        return $this;
    }

    public function getOriginator(): ?Company
    {
        return $this->originator;
    }

    public function setOriginator(?Company $originator): static
    {
        $this->originator = $originator;

        return $this;
    }

    /**
     * @return Collection<int, LogisticsObject>
     */
    public function getReferenceForObjects(): Collection
    {
        return $this->referenceForObjects;
    }

    public function addReferenceForObject(LogisticsObject $referenceForObject): static
    {
        if (!$this->referenceForObjects->contains($referenceForObject)) {
            $this->referenceForObjects->add($referenceForObject);
        }

        return $this;
    }

    public function removeReferenceForObject(LogisticsObject $referenceForObject): static
    {
        if ($this->referenceForObjects->removeElement($referenceForObject) && $this->referenceForObjects->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('referenceForObjects');
        }

        return $this;
    }

    public function getValidFrom(): ?\DateTimeImmutable
    {
        return $this->validFrom;
    }

    public function setValidFrom(?\DateTimeImmutable $validFrom): static
    {
        $this->validFrom = $validFrom;

        return $this;
    }

    public function getValidUntil(): ?\DateTimeImmutable
    {
        return $this->validUntil;
    }

    public function setValidUntil(?\DateTimeImmutable $validUntil): static
    {
        $this->validUntil = $validUntil;

        return $this;
    }
}

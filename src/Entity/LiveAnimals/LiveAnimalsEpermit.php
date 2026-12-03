<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\LiveAnimals;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Company;
use Zabidok\OneRecordEntities\Entity\CodeList\TransactionPurposeCode;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Epermit for Live Animals details
 */
#[ORM\Entity]
class LiveAnimalsEpermit extends LogisticsObject
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: Company::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Company $consignee = null;

    /**
     * Reference to the pieces and properties linked to the Permit (box 7 to 12).
     *
     * @var Collection<int, EpermitConsignment>
     */
    #[ORM\ManyToMany(targetEntity: EpermitConsignment::class)]
    #[ORM\JoinTable(name: 'live_animals_epermit_consignments')]
    #[ORM\JoinColumn(name: 'live_animals_epermit_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'epermit_consignment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $consignments;

    /**
     * Indicates if the permit is a copy (true) or an original (false) (box 1).
     */
    #[ORM\Column(nullable: true)]
    private ?bool $copyIndicator = null;

    /**
     * The original number is a unique number allocated to each document by the relevant Management Authority. (box 1).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $epermitNumber = null;

    /**
     * Code specifying the document name. (box 1).
     */
    #[ORM\Column(nullable: true)]
    private ?string $permitTypeCode = null;

    /**
     * Description if TypeCode is Other (box 1).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $permitTypeOtherDescription = null;

    /**
     * List of all the signatures of the Epermit (applicant box 4, issuing authority box 6, issuer box 13 and examining authority box 14).
     *
     * @var Collection<int, EpermitSignature>
     */
    #[ORM\ManyToMany(targetEntity: EpermitSignature::class)]
    #[ORM\JoinTable(name: 'live_animals_epermit_signatures')]
    #[ORM\JoinColumn(name: 'live_animals_epermit_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'epermit_signature_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $signatures;

    /**
     * Special conditions (box 5).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $specialConditions = null;

    /**
     * Purpose of the transaction in free text (box 5a).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $transactionPurpose = null;

    /**
     * Code indicating the purpose of the transaction (box 5a).
     */
    #[ORM\ManyToOne(targetEntity: TransactionPurposeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?TransactionPurposeCode $transactionPurposeCode = null;

    /**
     * Reference to the Air Waybill or other transport contract document (box 15).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $transportContractId = null;

    /**
     * Code specifying the transport document name (box 15).
     */
    #[ORM\Column(nullable: true)]
    private ?string $transportContractTypeCode = null;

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
        $this->consignments = new ArrayCollection();
        $this->signatures = new ArrayCollection();
    }

    public function getConsignee(): ?Company
    {
        return $this->consignee;
    }

    public function setConsignee(?Company $consignee): static
    {
        $this->consignee = $consignee;

        return $this;
    }

    /**
     * @return Collection<int, EpermitConsignment>
     */
    public function getConsignments(): Collection
    {
        return $this->consignments;
    }

    public function addConsignment(EpermitConsignment $consignment): static
    {
        if (!$this->consignments->contains($consignment)) {
            $this->consignments->add($consignment);
        }

        return $this;
    }

    public function removeConsignment(EpermitConsignment $consignment): static
    {
        if ($this->consignments->removeElement($consignment) && $this->consignments->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('consignments');
        }

        return $this;
    }

    public function isCopyIndicator(): ?bool
    {
        return $this->copyIndicator;
    }

    public function setCopyIndicator(?bool $copyIndicator): static
    {
        $this->copyIndicator = $copyIndicator;

        return $this;
    }

    public function getEpermitNumber(): ?string
    {
        return $this->epermitNumber;
    }

    public function setEpermitNumber(?string $epermitNumber): static
    {
        $this->epermitNumber = $epermitNumber;

        return $this;
    }

    public function getPermitTypeCode(): ?string
    {
        return $this->permitTypeCode;
    }

    public function setPermitTypeCode(?string $permitTypeCode): static
    {
        $this->permitTypeCode = $permitTypeCode;

        return $this;
    }

    public function getPermitTypeOtherDescription(): ?string
    {
        return $this->permitTypeOtherDescription;
    }

    public function setPermitTypeOtherDescription(?string $permitTypeOtherDescription): static
    {
        $this->permitTypeOtherDescription = $permitTypeOtherDescription;

        return $this;
    }

    /**
     * @return Collection<int, EpermitSignature>
     */
    public function getSignatures(): Collection
    {
        return $this->signatures;
    }

    public function addSignature(EpermitSignature $signature): static
    {
        if (!$this->signatures->contains($signature)) {
            $this->signatures->add($signature);
        }

        return $this;
    }

    public function removeSignature(EpermitSignature $signature): static
    {
        if ($this->signatures->removeElement($signature) && $this->signatures->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('signatures');
        }

        return $this;
    }

    public function getSpecialConditions(): ?string
    {
        return $this->specialConditions;
    }

    public function setSpecialConditions(?string $specialConditions): static
    {
        $this->specialConditions = $specialConditions;

        return $this;
    }

    public function getTransactionPurpose(): ?string
    {
        return $this->transactionPurpose;
    }

    public function setTransactionPurpose(?string $transactionPurpose): static
    {
        $this->transactionPurpose = $transactionPurpose;

        return $this;
    }

    public function getTransactionPurposeCode(): ?TransactionPurposeCode
    {
        return $this->transactionPurposeCode;
    }

    public function setTransactionPurposeCode(?TransactionPurposeCode $transactionPurposeCode): static
    {
        $this->transactionPurposeCode = $transactionPurposeCode;

        return $this;
    }

    public function getTransportContractId(): ?string
    {
        return $this->transportContractId;
    }

    public function setTransportContractId(?string $transportContractId): static
    {
        $this->transportContractId = $transportContractId;

        return $this;
    }

    public function getTransportContractTypeCode(): ?string
    {
        return $this->transportContractTypeCode;
    }

    public function setTransportContractTypeCode(?string $transportContractTypeCode): static
    {
        $this->transportContractTypeCode = $transportContractTypeCode;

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

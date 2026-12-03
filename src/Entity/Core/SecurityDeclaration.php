<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Core;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Person;
use Zabidok\OneRecordEntities\Entity\CodeList\ScreeningExemption;
use Zabidok\OneRecordEntities\Entity\CodeList\ScreeningMethod;
use Zabidok\OneRecordEntities\Entity\CodeList\SecurityStatus;
use Zabidok\OneRecordEntities\Entity\Embedded\RegulatedEntity;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Security declaration details
 */
#[ORM\Entity]
class SecurityDeclaration extends LogisticsObject
{
    /**
     * Any additional information that may be required by an ICAO Member State.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $additionalSecurityInformation = null;

    /**
     * Exemption code - e.g. BIOM- Bio-Medical Samples SMUS - small undersized shipments MAIL - mail BIOM - bio-medical samples DIPL - diplomatic bags or diplomatic mail LFSM - life-saving materials NUCL - nuclear materials TRNS - transfer or transshipment.
     *
     * @var Collection<int, ScreeningExemption>
     */
    #[ORM\ManyToMany(targetEntity: ScreeningExemption::class)]
    #[ORM\JoinTable(name: 'security_declaration_grounds_for_exemption')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'screening_exemption_code', referencedColumnName: 'code', onDelete: 'CASCADE')]
    private Collection $groundsForExemption;

    /**
     * Name of person (or employee ID) who issued the security status.
     */
    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Person $issuedBy = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Piece>
     */
    #[ORM\ManyToMany(targetEntity: Piece::class)]
    #[ORM\JoinTable(name: 'security_declaration_issued_for_piece')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $issuedForPiece;

    /**
     * Reference to the shipment the document was issued for.
     */
    #[ORM\ManyToOne(targetEntity: Shipment::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Shipment $issuedForShipment = null;

    /**
     * Date and time when the security status was issued.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $issuedOn = null;

    /**
     * Any other regulated entity that accepts custody of the cargo and accepts the security status originally issued.
     *
     * @var Collection<int, RegulatedEntity>
     */
    #[ORM\ManyToMany(targetEntity: RegulatedEntity::class)]
    #[ORM\JoinTable(name: 'security_declaration_other_regulated_entities')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'regulated_entity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherRegulatedEntities;

    /**
     * Other methods used to secure the cargo.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $otherScreeningMethods = null;

    /**
     * @deprecated Regulated entity that tendered the consignment
     */
    #[ORM\ManyToOne(targetEntity: RegulatedEntity::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?RegulatedEntity $receivedFrom = null;

    /**
     * References to the regulated entities the shipment or piece was received from.
     *
     * @var Collection<int, RegulatedEntity>
     */
    #[ORM\ManyToMany(targetEntity: RegulatedEntity::class)]
    #[ORM\JoinTable(name: 'security_declaration_regulated_entities_received_from')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'regulated_entity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $regulatedEntitiesReceivedFrom;

    /**
     * Information about the accepting regulated entity of the Security Declaration.
     *
     * @var Collection<int, RegulatedEntity>
     */
    #[ORM\ManyToMany(targetEntity: RegulatedEntity::class)]
    #[ORM\JoinTable(name: 'security_declaration_regulated_entity_acceptor')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'regulated_entity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $regulatedEntityAcceptor;

    /**
     * Regulated entity issuing the Security Declaration.
     */
    #[ORM\ManyToOne(targetEntity: RegulatedEntity::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?RegulatedEntity $regulatedEntityIssuer = null;

    /**
     * Screening methods which have been used to secure the cargo PHS – Physical Inspection and/or hand search VCK - Visual check XRY- X-ray equipment EDS - Explosive detection system EDD - Explosive detection dogsETD - Explosive trace detection equipment - particles or vapor CMD - Cargo metal detection AOM - Subjected to any other means: this entry should be followed by free text specifying what other mean was used to secure the cargo.
     *
     * @var Collection<int, ScreeningMethod>
     */
    #[ORM\ManyToMany(targetEntity: ScreeningMethod::class)]
    #[ORM\JoinTable(name: 'security_declaration_screening_methods')]
    #[ORM\JoinColumn(name: 'security_declaration_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'screening_method_code', referencedColumnName: 'code', onDelete: 'CASCADE')]
    private Collection $screeningMethods;

    /**
     * Security status indicator (CXML 1.13) - e.g. SPX- Cargo Secure for Passenger and All-Cargo Aircraft.
     */
    #[ORM\ManyToOne(targetEntity: SecurityStatus::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?SecurityStatus $securityStatus = null;

    public function __construct()
    {
        parent::__construct();
        $this->groundsForExemption = new ArrayCollection();
        $this->issuedForPiece = new ArrayCollection();
        $this->otherRegulatedEntities = new ArrayCollection();
        $this->regulatedEntitiesReceivedFrom = new ArrayCollection();
        $this->regulatedEntityAcceptor = new ArrayCollection();
        $this->screeningMethods = new ArrayCollection();
    }

    public function getAdditionalSecurityInformation(): ?string
    {
        return $this->additionalSecurityInformation;
    }

    public function setAdditionalSecurityInformation(?string $additionalSecurityInformation): static
    {
        $this->additionalSecurityInformation = $additionalSecurityInformation;

        return $this;
    }

    /**
     * @return Collection<int, ScreeningExemption>
     */
    public function getGroundsForExemption(): Collection
    {
        return $this->groundsForExemption;
    }

    public function addGroundsForExemption(ScreeningExemption $groundsForExemption): static
    {
        if (!$this->groundsForExemption->contains($groundsForExemption)) {
            $this->groundsForExemption->add($groundsForExemption);
        }

        return $this;
    }

    public function removeGroundsForExemption(ScreeningExemption $groundsForExemption): static
    {
        if ($this->groundsForExemption->removeElement($groundsForExemption) && $this->groundsForExemption->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('groundsForExemption');
        }

        return $this;
    }

    public function getIssuedBy(): ?Person
    {
        return $this->issuedBy;
    }

    public function setIssuedBy(?Person $issuedBy): static
    {
        $this->issuedBy = $issuedBy;

        return $this;
    }

    /**
     * @return Collection<int, Piece>
     */
    public function getIssuedForPiece(): Collection
    {
        return $this->issuedForPiece;
    }

    public function addIssuedForPiece(Piece $issuedForPiece): static
    {
        if (!$this->issuedForPiece->contains($issuedForPiece)) {
            $this->issuedForPiece->add($issuedForPiece);
        }

        return $this;
    }

    public function removeIssuedForPiece(Piece $issuedForPiece): static
    {
        if ($this->issuedForPiece->removeElement($issuedForPiece) && $this->issuedForPiece->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('issuedForPiece');
        }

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

    public function getIssuedOn(): ?\DateTimeImmutable
    {
        return $this->issuedOn;
    }

    public function setIssuedOn(?\DateTimeImmutable $issuedOn): static
    {
        $this->issuedOn = $issuedOn;

        return $this;
    }

    /**
     * @return Collection<int, RegulatedEntity>
     */
    public function getOtherRegulatedEntities(): Collection
    {
        return $this->otherRegulatedEntities;
    }

    public function addOtherRegulatedEntity(RegulatedEntity $otherRegulatedEntity): static
    {
        if (!$this->otherRegulatedEntities->contains($otherRegulatedEntity)) {
            $this->otherRegulatedEntities->add($otherRegulatedEntity);
        }

        return $this;
    }

    public function removeOtherRegulatedEntity(RegulatedEntity $otherRegulatedEntity): static
    {
        if ($this->otherRegulatedEntities->removeElement($otherRegulatedEntity) && $this->otherRegulatedEntities->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('otherRegulatedEntities');
        }

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getOtherScreeningMethods(): ?array
    {
        return $this->otherScreeningMethods;
    }

    /**
     * @param list<string>|null $otherScreeningMethods
     */
    public function setOtherScreeningMethods(?array $otherScreeningMethods): static
    {
        $this->otherScreeningMethods = $otherScreeningMethods;

        return $this;
    }

    #[\Deprecated]
    public function getReceivedFrom(): ?RegulatedEntity
    {
        return $this->receivedFrom;
    }

    #[\Deprecated]
    public function setReceivedFrom(?RegulatedEntity $receivedFrom): static
    {
        $this->receivedFrom = $receivedFrom;

        return $this;
    }

    /**
     * @return Collection<int, RegulatedEntity>
     */
    public function getRegulatedEntitiesReceivedFrom(): Collection
    {
        return $this->regulatedEntitiesReceivedFrom;
    }

    public function addRegulatedEntitiesReceivedFrom(RegulatedEntity $regulatedEntitiesReceivedFrom): static
    {
        if (!$this->regulatedEntitiesReceivedFrom->contains($regulatedEntitiesReceivedFrom)) {
            $this->regulatedEntitiesReceivedFrom->add($regulatedEntitiesReceivedFrom);
        }

        return $this;
    }

    public function removeRegulatedEntitiesReceivedFrom(RegulatedEntity $regulatedEntitiesReceivedFrom): static
    {
        if ($this->regulatedEntitiesReceivedFrom->removeElement($regulatedEntitiesReceivedFrom) && $this->regulatedEntitiesReceivedFrom->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('regulatedEntitiesReceivedFrom');
        }

        return $this;
    }

    /**
     * @return Collection<int, RegulatedEntity>
     */
    public function getRegulatedEntityAcceptor(): Collection
    {
        return $this->regulatedEntityAcceptor;
    }

    public function addRegulatedEntityAcceptor(RegulatedEntity $regulatedEntityAcceptor): static
    {
        if (!$this->regulatedEntityAcceptor->contains($regulatedEntityAcceptor)) {
            $this->regulatedEntityAcceptor->add($regulatedEntityAcceptor);
        }

        return $this;
    }

    public function removeRegulatedEntityAcceptor(RegulatedEntity $regulatedEntityAcceptor): static
    {
        if ($this->regulatedEntityAcceptor->removeElement($regulatedEntityAcceptor) && $this->regulatedEntityAcceptor->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('regulatedEntityAcceptor');
        }

        return $this;
    }

    public function getRegulatedEntityIssuer(): ?RegulatedEntity
    {
        return $this->regulatedEntityIssuer;
    }

    public function setRegulatedEntityIssuer(?RegulatedEntity $regulatedEntityIssuer): static
    {
        $this->regulatedEntityIssuer = $regulatedEntityIssuer;

        return $this;
    }

    /**
     * @return Collection<int, ScreeningMethod>
     */
    public function getScreeningMethods(): Collection
    {
        return $this->screeningMethods;
    }

    public function addScreeningMethod(ScreeningMethod $screeningMethod): static
    {
        if (!$this->screeningMethods->contains($screeningMethod)) {
            $this->screeningMethods->add($screeningMethod);
        }

        return $this;
    }

    public function removeScreeningMethod(ScreeningMethod $screeningMethod): static
    {
        if ($this->screeningMethods->removeElement($screeningMethod) && $this->screeningMethods->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('screeningMethods');
        }

        return $this;
    }

    public function getSecurityStatus(): ?SecurityStatus
    {
        return $this->securityStatus;
    }

    public function setSecurityStatus(?SecurityStatus $securityStatus): static
    {
        $this->securityStatus = $securityStatus;

        return $this;
    }
}

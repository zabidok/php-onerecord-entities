<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAgent;
use Zabidok\OneRecordEntities\Entity\CodeList\ParticipantIdentifier;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Refers to a Company and its role in a specific context, e.g Company A as shipper. Cargo-XML Code List 1.15 can be used as a reference with the addition of "Notify Party"
 */
#[ORM\Entity]
class Party implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Information about account numbers.
     *
     * @var Collection<int, AccountNumber>
     */
    #[ORM\ManyToMany(targetEntity: AccountNumber::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'party_account_numbers')]
    #[ORM\JoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'account_number_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $accountNumbers;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'party_other_identifiers')]
    #[ORM\JoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Reference to the Agent described by the role of the Party.
     */
    #[ORM\ManyToOne(targetEntity: LogisticsAgent::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LogisticsAgent $partyDetails = null;

    /**
     * Role fo the Company in the context. Can refer to Code List 1.36 in the CXML Toolkit.
     */
    #[ORM\ManyToOne(targetEntity: ParticipantIdentifier::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?ParticipantIdentifier $partyRole = null;

    /**
     * Relational collections explicitly set to `[]`; a non-empty collection is never read from here.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $explicitlyEmptyCollections = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->accountNumbers = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    /**
     * @return Collection<int, AccountNumber>
     */
    public function getAccountNumbers(): Collection
    {
        return $this->accountNumbers;
    }

    public function addAccountNumber(AccountNumber $accountNumber): static
    {
        if (!$this->accountNumbers->contains($accountNumber)) {
            $this->accountNumbers->add($accountNumber);
        }

        return $this;
    }

    public function removeAccountNumber(AccountNumber $accountNumber): static
    {
        if ($this->accountNumbers->removeElement($accountNumber) && $this->accountNumbers->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('accountNumbers');
        }

        return $this;
    }

    /**
     * @return Collection<int, OtherIdentifier>
     */
    public function getOtherIdentifiers(): Collection
    {
        return $this->otherIdentifiers;
    }

    public function addOtherIdentifier(OtherIdentifier $otherIdentifier): static
    {
        if (!$this->otherIdentifiers->contains($otherIdentifier)) {
            $this->otherIdentifiers->add($otherIdentifier);
        }

        return $this;
    }

    public function removeOtherIdentifier(OtherIdentifier $otherIdentifier): static
    {
        if ($this->otherIdentifiers->removeElement($otherIdentifier) && $this->otherIdentifiers->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('otherIdentifiers');
        }

        return $this;
    }

    public function getPartyDetails(): ?LogisticsAgent
    {
        return $this->partyDetails;
    }

    public function setPartyDetails(?LogisticsAgent $partyDetails): static
    {
        $this->partyDetails = $partyDetails;

        return $this;
    }

    public function getPartyRole(): ?ParticipantIdentifier
    {
        return $this->partyRole;
    }

    public function setPartyRole(?ParticipantIdentifier $partyRole): static
    {
        $this->partyRole = $partyRole;

        return $this;
    }

    public function isCollectionExplicitlyEmpty(string $propertyName): bool
    {
        return \in_array($propertyName, $this->explicitlyEmptyCollections ?? [], true);
    }

    public function markCollectionExplicitlyEmpty(string $propertyName): static
    {
        if (!$this->isCollectionExplicitlyEmpty($propertyName)) {
            $this->explicitlyEmptyCollections = [...($this->explicitlyEmptyCollections ?? []), $propertyName];
        }

        return $this;
    }

    public function clearCollectionExplicitlyEmpty(string $propertyName): static
    {
        $remaining = array_values(array_filter(
            $this->explicitlyEmptyCollections ?? [],
            static fn (string $name): bool => $name !== $propertyName,
        ));
        $this->explicitlyEmptyCollections = [] === $remaining ? null : $remaining;

        return $this;
    }
}

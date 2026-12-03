<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Zabidok\OneRecordEntities\Entity\CodeList\SpaceAllocationCode;
use Zabidok\OneRecordEntities\Entity\Distribution\TransportLegs;
use Zabidok\OneRecordEntities\Entity\CollectionPresenceAware;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Information about the booking status on segment level, assigning pieces and ULDs to a TransportLeg with a Space Allocation Code
 */
#[ORM\Entity]
class BookingSegment implements CollectionPresenceAware
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * String holding an allotment code of a booking segment.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $allotmentCode = null;

    /**
     * Reference to the Piece groups of the shipment.
     *
     * @var Collection<int, PieceGroup>
     */
    #[ORM\ManyToMany(targetEntity: PieceGroup::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'booking_segment_piece_groups')]
    #[ORM\JoinColumn(name: 'booking_segment_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'piece_group_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $pieceGroups;

    /**
     * Current status of the space allocation of the booking segment.
     */
    #[ORM\ManyToOne(targetEntity: SpaceAllocationCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?SpaceAllocationCode $spaceAllocationCode = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: TransportLegs::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?TransportLegs $transportLegs = null;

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
        $this->pieceGroups = new ArrayCollection();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getAllotmentCode(): ?string
    {
        return $this->allotmentCode;
    }

    public function setAllotmentCode(?string $allotmentCode): static
    {
        $this->allotmentCode = $allotmentCode;

        return $this;
    }

    /**
     * @return Collection<int, PieceGroup>
     */
    public function getPieceGroups(): Collection
    {
        return $this->pieceGroups;
    }

    public function addPieceGroup(PieceGroup $pieceGroup): static
    {
        if (!$this->pieceGroups->contains($pieceGroup)) {
            $this->pieceGroups->add($pieceGroup);
        }

        return $this;
    }

    public function removePieceGroup(PieceGroup $pieceGroup): static
    {
        if ($this->pieceGroups->removeElement($pieceGroup) && $this->pieceGroups->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('pieceGroups');
        }

        return $this;
    }

    public function getSpaceAllocationCode(): ?SpaceAllocationCode
    {
        return $this->spaceAllocationCode;
    }

    public function setSpaceAllocationCode(?SpaceAllocationCode $spaceAllocationCode): static
    {
        $this->spaceAllocationCode = $spaceAllocationCode;

        return $this;
    }

    public function getTransportLegs(): ?TransportLegs
    {
        return $this->transportLegs;
    }

    public function setTransportLegs(?TransportLegs $transportLegs): static
    {
        $this->transportLegs = $transportLegs;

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

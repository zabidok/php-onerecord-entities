<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Action;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAction;
use Zabidok\OneRecordEntities\Entity\Abstract\PhysicalLogisticsObject;
use Zabidok\OneRecordEntities\Generated\Enum\StoringType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Action to describe store-in or store-out
 */
#[ORM\Entity]
class Storing extends LogisticsAction
{
    /**
     * Short text stating the exact place of storage.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $storagePlaceIdentifier = null;

    /**
     * Reference to the Objects being stored in or stored out.
     *
     * @var Collection<int, PhysicalLogisticsObject>
     */
    #[ORM\ManyToMany(targetEntity: PhysicalLogisticsObject::class)]
    #[ORM\JoinTable(name: 'storing_stored_objects')]
    #[ORM\JoinColumn(name: 'storing_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $storedObjects;

    /**
     * Enum stating whether the StoringAction describes the store-in or the store-out.
     */
    #[ORM\Column(enumType: StoringType::class, nullable: true)]
    private ?StoringType $storingType = null;

    public function __construct()
    {
        parent::__construct();
        $this->storedObjects = new ArrayCollection();
    }

    public function getStoragePlaceIdentifier(): ?string
    {
        return $this->storagePlaceIdentifier;
    }

    public function setStoragePlaceIdentifier(?string $storagePlaceIdentifier): static
    {
        $this->storagePlaceIdentifier = $storagePlaceIdentifier;

        return $this;
    }

    /**
     * @return Collection<int, PhysicalLogisticsObject>
     */
    public function getStoredObjects(): Collection
    {
        return $this->storedObjects;
    }

    public function addStoredObject(PhysicalLogisticsObject $storedObject): static
    {
        if (!$this->storedObjects->contains($storedObject)) {
            $this->storedObjects->add($storedObject);
        }

        return $this;
    }

    public function removeStoredObject(PhysicalLogisticsObject $storedObject): static
    {
        if ($this->storedObjects->removeElement($storedObject) && $this->storedObjects->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('storedObjects');
        }

        return $this;
    }

    public function getStoringType(): ?StoringType
    {
        return $this->storingType;
    }

    public function setStoringType(?StoringType $storingType): static
    {
        $this->storingType = $storingType;

        return $this;
    }
}

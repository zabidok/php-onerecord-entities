<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Entity\Common\IotDevice;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: PhysicalLogisticObjects represent the digital twin of an object in the logistics supply chain that physically exist
 */
#[ORM\Entity]
class PhysicalLogisticsObject extends LogisticsObject
{
    /**
     * References to all connected IotDevices.
     *
     * @var Collection<int, IotDevice>
     */
    #[ORM\ManyToMany(targetEntity: IotDevice::class)]
    #[ORM\JoinTable(name: 'physical_logistics_object_attached_iot_devices')]
    #[ORM\JoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'iot_device_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $attachedIotDevices;

    /**
     * References to the Actions the object is involved in.
     *
     * @var Collection<int, LogisticsAction>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsAction::class)]
    #[ORM\JoinTable(name: 'physical_logistics_object_involved_in_actions')]
    #[ORM\JoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_action_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedInActions;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'physical_logistics_object_other_identifiers')]
    #[ORM\JoinColumn(name: 'physical_logistics_object_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    public function __construct()
    {
        parent::__construct();
        $this->attachedIotDevices = new ArrayCollection();
        $this->involvedInActions = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
    }

    /**
     * @return Collection<int, IotDevice>
     */
    public function getAttachedIotDevices(): Collection
    {
        return $this->attachedIotDevices;
    }

    public function addAttachedIotDevice(IotDevice $attachedIotDevice): static
    {
        if (!$this->attachedIotDevices->contains($attachedIotDevice)) {
            $this->attachedIotDevices->add($attachedIotDevice);
        }

        return $this;
    }

    public function removeAttachedIotDevice(IotDevice $attachedIotDevice): static
    {
        if ($this->attachedIotDevices->removeElement($attachedIotDevice) && $this->attachedIotDevices->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('attachedIotDevices');
        }

        return $this;
    }

    /**
     * @return Collection<int, LogisticsAction>
     */
    public function getInvolvedInActions(): Collection
    {
        return $this->involvedInActions;
    }

    public function addInvolvedInAction(LogisticsAction $involvedInAction): static
    {
        if (!$this->involvedInActions->contains($involvedInAction)) {
            $this->involvedInActions->add($involvedInAction);
        }

        return $this;
    }

    public function removeInvolvedInAction(LogisticsAction $involvedInAction): static
    {
        if ($this->involvedInActions->removeElement($involvedInAction) && $this->involvedInActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('involvedInActions');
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
}

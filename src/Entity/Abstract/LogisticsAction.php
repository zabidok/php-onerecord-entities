<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Embedded\ContactDetail;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Zabidok\OneRecordEntities\Generated\Enum\ActionTimeType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: LogisticsAction is a specific task with a specific result performed on one or more physical LOs by one party in the context of an Activity
 */
#[ORM\Entity]
class LogisticsAction extends LogisticsObject
{
    /**
     * DateTime holding the end time of the Action; Type is indicated through ActionType property.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $actionEndTime = null;

    /**
     * DateTime holding the start time of the Action; Type is indicated through ActionType property.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $actionStartTime = null;

    /**
     * Enum stating the type of the Action.
     */
    #[ORM\Column(enumType: ActionTimeType::class, nullable: true)]
    private ?ActionTimeType $actionTimeType = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ContactDetail>
     */
    #[ORM\ManyToMany(targetEntity: ContactDetail::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_action_contact_details')]
    #[ORM\JoinColumn(name: 'logistics_action_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contact_detail_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactDetails;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Actor>
     */
    #[ORM\ManyToMany(targetEntity: Actor::class)]
    #[ORM\JoinTable(name: 'logistics_action_contact_persons')]
    #[ORM\JoinColumn(name: 'logistics_action_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'actor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactPersons;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_action_other_identifiers')]
    #[ORM\JoinColumn(name: 'logistics_action_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Reference to the Location the Action was performed at.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $performedAt = null;

    /**
     * Reference to the Activity the Action was performed for.
     */
    #[ORM\ManyToOne(targetEntity: LogisticsActivity::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LogisticsActivity $servedActivity = null;

    public function __construct()
    {
        parent::__construct();
        $this->contactDetails = new ArrayCollection();
        $this->contactPersons = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
    }

    public function getActionEndTime(): ?\DateTimeImmutable
    {
        return $this->actionEndTime;
    }

    public function setActionEndTime(?\DateTimeImmutable $actionEndTime): static
    {
        $this->actionEndTime = $actionEndTime;

        return $this;
    }

    public function getActionStartTime(): ?\DateTimeImmutable
    {
        return $this->actionStartTime;
    }

    public function setActionStartTime(?\DateTimeImmutable $actionStartTime): static
    {
        $this->actionStartTime = $actionStartTime;

        return $this;
    }

    public function getActionTimeType(): ?ActionTimeType
    {
        return $this->actionTimeType;
    }

    public function setActionTimeType(?ActionTimeType $actionTimeType): static
    {
        $this->actionTimeType = $actionTimeType;

        return $this;
    }

    /**
     * @return Collection<int, ContactDetail>
     */
    public function getContactDetails(): Collection
    {
        return $this->contactDetails;
    }

    public function addContactDetail(ContactDetail $contactDetail): static
    {
        if (!$this->contactDetails->contains($contactDetail)) {
            $this->contactDetails->add($contactDetail);
        }

        return $this;
    }

    public function removeContactDetail(ContactDetail $contactDetail): static
    {
        if ($this->contactDetails->removeElement($contactDetail) && $this->contactDetails->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('contactDetails');
        }

        return $this;
    }

    /**
     * @return Collection<int, Actor>
     */
    public function getContactPersons(): Collection
    {
        return $this->contactPersons;
    }

    public function addContactPerson(Actor $contactPerson): static
    {
        if (!$this->contactPersons->contains($contactPerson)) {
            $this->contactPersons->add($contactPerson);
        }

        return $this;
    }

    public function removeContactPerson(Actor $contactPerson): static
    {
        if ($this->contactPersons->removeElement($contactPerson) && $this->contactPersons->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('contactPersons');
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

    public function getPerformedAt(): ?Location
    {
        return $this->performedAt;
    }

    public function setPerformedAt(?Location $performedAt): static
    {
        $this->performedAt = $performedAt;

        return $this;
    }

    public function getServedActivity(): ?LogisticsActivity
    {
        return $this->servedActivity;
    }

    public function setServedActivity(?LogisticsActivity $servedActivity): static
    {
        $this->servedActivity = $servedActivity;

        return $this;
    }
}

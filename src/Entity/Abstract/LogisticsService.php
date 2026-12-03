<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Embedded\ActivitySequence;
use Zabidok\OneRecordEntities\Entity\Embedded\ContactDetail;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: LogisticsService is a sequence of Activities provided by one Party to another
 */
#[ORM\Entity]
class LogisticsService extends LogisticsObject
{
    /**
     * Information about the Activities that are part of the Service and their sequence.
     *
     * @var Collection<int, ActivitySequence>
     */
    #[ORM\ManyToMany(targetEntity: ActivitySequence::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_service_activity_sequences')]
    #[ORM\JoinColumn(name: 'logistics_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'activity_sequence_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $activitySequences;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ContactDetail>
     */
    #[ORM\ManyToMany(targetEntity: ContactDetail::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_service_contact_details')]
    #[ORM\JoinColumn(name: 'logistics_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contact_detail_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactDetails;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Actor>
     */
    #[ORM\ManyToMany(targetEntity: Actor::class)]
    #[ORM\JoinTable(name: 'logistics_service_contact_persons')]
    #[ORM\JoinColumn(name: 'logistics_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'actor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactPersons;

    public function __construct()
    {
        parent::__construct();
        $this->activitySequences = new ArrayCollection();
        $this->contactDetails = new ArrayCollection();
        $this->contactPersons = new ArrayCollection();
    }

    /**
     * @return Collection<int, ActivitySequence>
     */
    public function getActivitySequences(): Collection
    {
        return $this->activitySequences;
    }

    public function addActivitySequence(ActivitySequence $activitySequence): static
    {
        if (!$this->activitySequences->contains($activitySequence)) {
            $this->activitySequences->add($activitySequence);
        }

        return $this;
    }

    public function removeActivitySequence(ActivitySequence $activitySequence): static
    {
        if ($this->activitySequences->removeElement($activitySequence) && $this->activitySequences->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('activitySequences');
        }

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
}

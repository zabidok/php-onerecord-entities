<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Zabidok\OneRecordEntities\Entity\Action\Check;
use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Embedded\ContactDetail;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Zabidok\OneRecordEntities\Generated\Enum\ExecutionStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: LogisticsActivity is a scheduled set of tasks that is executed as part of one or more Services
 */
#[ORM\Entity]
class LogisticsActivity extends LogisticsObject
{
    /**
     * References to CheckActions performed for the Activity.
     *
     * @var Collection<int, Check>
     */
    #[ORM\ManyToMany(targetEntity: Check::class)]
    #[ORM\JoinTable(name: 'logistics_activity_check_actions')]
    #[ORM\JoinColumn(name: 'logistics_activity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'check_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $checkActions;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ContactDetail>
     */
    #[ORM\ManyToMany(targetEntity: ContactDetail::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_activity_contact_details')]
    #[ORM\JoinColumn(name: 'logistics_activity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contact_detail_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactDetails;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Actor>
     */
    #[ORM\ManyToMany(targetEntity: Actor::class)]
    #[ORM\JoinTable(name: 'logistics_activity_contact_persons')]
    #[ORM\JoinColumn(name: 'logistics_activity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'actor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactPersons;

    /**
     * Enum stating the status of the Activity.
     */
    #[ORM\Column(enumType: ExecutionStatus::class, nullable: true)]
    private ?ExecutionStatus $executionStatus = null;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'logistics_activity_other_identifiers')]
    #[ORM\JoinColumn(name: 'logistics_activity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Reference to Services this Activity is executed for.
     *
     * @var Collection<int, LogisticsService>
     */
    #[ORM\ManyToMany(targetEntity: LogisticsService::class)]
    #[ORM\JoinTable(name: 'logistics_activity_served_services')]
    #[ORM\JoinColumn(name: 'logistics_activity_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'logistics_service_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $servedServices;

    public function __construct()
    {
        parent::__construct();
        $this->checkActions = new ArrayCollection();
        $this->contactDetails = new ArrayCollection();
        $this->contactPersons = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
        $this->servedServices = new ArrayCollection();
    }

    /**
     * @return Collection<int, Check>
     */
    public function getCheckActions(): Collection
    {
        return $this->checkActions;
    }

    public function addCheckAction(Check $checkAction): static
    {
        if (!$this->checkActions->contains($checkAction)) {
            $this->checkActions->add($checkAction);
        }

        return $this;
    }

    public function removeCheckAction(Check $checkAction): static
    {
        if ($this->checkActions->removeElement($checkAction) && $this->checkActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('checkActions');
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

    public function getExecutionStatus(): ?ExecutionStatus
    {
        return $this->executionStatus;
    }

    public function setExecutionStatus(?ExecutionStatus $executionStatus): static
    {
        $this->executionStatus = $executionStatus;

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

    /**
     * @return Collection<int, LogisticsService>
     */
    public function getServedServices(): Collection
    {
        return $this->servedServices;
    }

    public function addServedService(LogisticsService $servedService): static
    {
        if (!$this->servedServices->contains($servedService)) {
            $this->servedServices->add($servedService);
        }

        return $this;
    }

    public function removeServedService(LogisticsService $servedService): static
    {
        if ($this->servedServices->removeElement($servedService) && $this->servedServices->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('servedServices');
        }

        return $this;
    }
}

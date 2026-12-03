<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAgent;
use Zabidok\OneRecordEntities\Entity\Common\Location;
use Zabidok\OneRecordEntities\Entity\Embedded\ContactDetail;
use Zabidok\OneRecordEntities\Entity\Embedded\OtherIdentifier;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: Organizations represent a kind of Agent corresponding to social institutions such as companies, societies, etc
 */
#[ORM\Entity]
class Organization extends LogisticsAgent
{
    /**
     * Reference to the Location where the Organization is based at or headquartered.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $basedAtLocation = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ContactDetail>
     */
    #[ORM\ManyToMany(targetEntity: ContactDetail::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'organization_contact_details')]
    #[ORM\JoinColumn(name: 'organization_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contact_detail_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactDetails;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Actor>
     */
    #[ORM\ManyToMany(targetEntity: Actor::class)]
    #[ORM\JoinTable(name: 'organization_contact_persons')]
    #[ORM\JoinColumn(name: 'organization_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'actor_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactPersons;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $name = null;

    /**
     * Details about any other identifier, depending on the context of use.
     *
     * @var Collection<int, OtherIdentifier>
     */
    #[ORM\ManyToMany(targetEntity: OtherIdentifier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'organization_other_identifiers')]
    #[ORM\JoinColumn(name: 'organization_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'other_identifier_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $otherIdentifiers;

    /**
     * Reference to the parent Organization.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $parentOrganization = null;

    /**
     * Short name of the Organization if any.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shortName = null;

    /**
     * References to all sub-Organizations.
     *
     * @var Collection<int, Organization>
     */
    #[ORM\ManyToMany(targetEntity: Organization::class)]
    #[ORM\JoinTable(name: 'organization_sub_organization')]
    #[ORM\JoinColumn(name: 'organization_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'sub_organization_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $subOrganization;

    public function __construct()
    {
        parent::__construct();
        $this->contactDetails = new ArrayCollection();
        $this->contactPersons = new ArrayCollection();
        $this->otherIdentifiers = new ArrayCollection();
        $this->subOrganization = new ArrayCollection();
    }

    public function getBasedAtLocation(): ?Location
    {
        return $this->basedAtLocation;
    }

    public function setBasedAtLocation(?Location $basedAtLocation): static
    {
        $this->basedAtLocation = $basedAtLocation;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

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

    public function getParentOrganization(): ?Organization
    {
        return $this->parentOrganization;
    }

    public function setParentOrganization(?Organization $parentOrganization): static
    {
        $this->parentOrganization = $parentOrganization;

        return $this;
    }

    public function getShortName(): ?string
    {
        return $this->shortName;
    }

    public function setShortName(?string $shortName): static
    {
        $this->shortName = $shortName;

        return $this;
    }

    /**
     * @return Collection<int, Organization>
     */
    public function getSubOrganization(): Collection
    {
        return $this->subOrganization;
    }

    public function addSubOrganization(Organization $subOrganization): static
    {
        if (!$this->subOrganization->contains($subOrganization)) {
            $this->subOrganization->add($subOrganization);
        }

        return $this;
    }

    public function removeSubOrganization(Organization $subOrganization): static
    {
        if ($this->subOrganization->removeElement($subOrganization) && $this->subOrganization->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('subOrganization');
        }

        return $this;
    }
}

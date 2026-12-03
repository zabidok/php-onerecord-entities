<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Zabidok\OneRecordEntities\Entity\Common\ExternalReference;
use Zabidok\OneRecordEntities\Entity\Embedded\ContactDetail;
use Zabidok\OneRecordEntities\Entity\Enum\ContactRole;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Person details
 */
#[ORM\Entity]
class Person extends Actor
{
    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, ContactDetail>
     */
    #[ORM\ManyToMany(targetEntity: ContactDetail::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'person_contact_details')]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'contact_detail_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $contactDetails;

    /**
     * Contact type - e.g. Emergency contact, Customs contact, Customer contact.
     */
    #[ORM\ManyToOne(targetEntity: ContactRole::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ContactRole $contactRole = null;

    /**
     * Department / Division / Unit.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $department = null;

    /**
     * Linked documents to the person, e.g. driver's license, ID, etc.
     *
     * @var Collection<int, ExternalReference>
     */
    #[ORM\ManyToMany(targetEntity: ExternalReference::class)]
    #[ORM\JoinTable(name: 'person_documents')]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'external_reference_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $documents;

    /**
     * Employee ID.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $employeeId = null;

    /**
     * First name / given name.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $firstName = null;

    /**
     * Job title / position.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $jobTitle = null;

    /**
     * Last name / family name / surname.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $lastName = null;

    /**
     * Middle name/ other name.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $middleName = null;

    /**
     * Salutation.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $salutation = null;

    public function __construct()
    {
        parent::__construct();
        $this->contactDetails = new ArrayCollection();
        $this->documents = new ArrayCollection();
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

    public function getContactRole(): ?ContactRole
    {
        return $this->contactRole;
    }

    public function setContactRole(?ContactRole $contactRole): static
    {
        $this->contactRole = $contactRole;

        return $this;
    }

    public function getDepartment(): ?string
    {
        return $this->department;
    }

    public function setDepartment(?string $department): static
    {
        $this->department = $department;

        return $this;
    }

    /**
     * @return Collection<int, ExternalReference>
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(ExternalReference $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
        }

        return $this;
    }

    public function removeDocument(ExternalReference $document): static
    {
        if ($this->documents->removeElement($document) && $this->documents->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('documents');
        }

        return $this;
    }

    public function getEmployeeId(): ?string
    {
        return $this->employeeId;
    }

    public function setEmployeeId(?string $employeeId): static
    {
        $this->employeeId = $employeeId;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getJobTitle(): ?string
    {
        return $this->jobTitle;
    }

    public function setJobTitle(?string $jobTitle): static
    {
        $this->jobTitle = $jobTitle;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    public function setMiddleName(?string $middleName): static
    {
        $this->middleName = $middleName;

        return $this;
    }

    public function getSalutation(): ?string
    {
        return $this->salutation;
    }

    public function setSalutation(?string $salutation): static
    {
        $this->salutation = $salutation;

        return $this;
    }
}

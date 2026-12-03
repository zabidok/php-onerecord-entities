<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Action\Check;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Body of a Check referencing various Questions
 */
#[ORM\Entity]
class CheckTemplate extends LogisticsObject
{
    /**
     * DateTime on which the CheckTemplate was released.
     */
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $date = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'check_template_involved_parties')]
    #[ORM\JoinColumn(name: 'check_template_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Reference to an ExternalReference holding a legacy template outside of ONE Record, such as a photo or pdf of a checksheet.
     */
    #[ORM\ManyToOne(targetEntity: ExternalReference::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ExternalReference $legacyTemplate = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $name = null;

    /**
     * References to all Questions that are part of this template.
     *
     * @var Collection<int, Question>
     */
    #[ORM\ManyToMany(targetEntity: Question::class)]
    #[ORM\JoinTable(name: 'check_template_questions')]
    #[ORM\JoinColumn(name: 'check_template_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'question_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $questions;

    /**
     * Purpose of the template.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $templatePurpose = null;

    /**
     * Reference to the Check the template was used in.
     */
    #[ORM\ManyToOne(targetEntity: Check::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Check $usedInCheck = null;

    /**
     * Version of the template.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $version = null;

    public function __construct()
    {
        parent::__construct();
        $this->involvedParties = new ArrayCollection();
        $this->questions = new ArrayCollection();
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return Collection<int, Party>
     */
    public function getInvolvedParties(): Collection
    {
        return $this->involvedParties;
    }

    public function addInvolvedParty(Party $involvedParty): static
    {
        if (!$this->involvedParties->contains($involvedParty)) {
            $this->involvedParties->add($involvedParty);
        }

        return $this;
    }

    public function removeInvolvedParty(Party $involvedParty): static
    {
        if ($this->involvedParties->removeElement($involvedParty) && $this->involvedParties->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('involvedParties');
        }

        return $this;
    }

    public function getLegacyTemplate(): ?ExternalReference
    {
        return $this->legacyTemplate;
    }

    public function setLegacyTemplate(?ExternalReference $legacyTemplate): static
    {
        $this->legacyTemplate = $legacyTemplate;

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
     * @return Collection<int, Question>
     */
    public function getQuestions(): Collection
    {
        return $this->questions;
    }

    public function addQuestion(Question $question): static
    {
        if (!$this->questions->contains($question)) {
            $this->questions->add($question);
        }

        return $this;
    }

    public function removeQuestion(Question $question): static
    {
        if ($this->questions->removeElement($question) && $this->questions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('questions');
        }

        return $this;
    }

    public function getTemplatePurpose(): ?string
    {
        return $this->templatePurpose;
    }

    public function setTemplatePurpose(?string $templatePurpose): static
    {
        $this->templatePurpose = $templatePurpose;

        return $this;
    }

    public function getUsedInCheck(): ?Check
    {
        return $this->usedInCheck;
    }

    public function setUsedInCheck(?Check $usedInCheck): static
    {
        $this->usedInCheck = $usedInCheck;

        return $this;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(?string $version): static
    {
        $this->version = $version;

        return $this;
    }
}

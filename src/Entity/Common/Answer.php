<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Embedded\Party;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Answer holds the answer to one Question
 */
#[ORM\Entity]
class Answer extends LogisticsObject
{
    /**
     * Reference to the Actor giving the Answer.
     */
    #[ORM\ManyToOne(targetEntity: Actor::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Actor $answerActor = null;

    /**
     * Information about an answer Value of any kind of the Answer.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $answerValue = null;

    /**
     * Reference to the Location from which the Question was answered, relevant for split checks with documentary and physical elements.
     */
    #[ORM\ManyToOne(targetEntity: Location::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Location $givenAtLocation = null;

    /**
     * Domain owl:Thing.
     *
     * @var Collection<int, Party>
     */
    #[ORM\ManyToMany(targetEntity: Party::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinTable(name: 'answer_involved_parties')]
    #[ORM\JoinColumn(name: 'answer_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'party_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $involvedParties;

    /**
     * Reference to the Question the Answer is for.
     */
    #[ORM\ManyToOne(targetEntity: Question::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Question $question = null;

    /**
     * Text for the Answer.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $text = null;

    public function __construct()
    {
        parent::__construct();
        $this->involvedParties = new ArrayCollection();
    }

    public function getAnswerActor(): ?Actor
    {
        return $this->answerActor;
    }

    public function setAnswerActor(?Actor $answerActor): static
    {
        $this->answerActor = $answerActor;

        return $this;
    }

    public function getAnswerValue(): ?Value
    {
        return $this->answerValue;
    }

    public function setAnswerValue(?Value $answerValue): static
    {
        $this->answerValue = $answerValue;

        return $this;
    }

    public function getGivenAtLocation(): ?Location
    {
        return $this->givenAtLocation;
    }

    public function setGivenAtLocation(?Location $givenAtLocation): static
    {
        $this->givenAtLocation = $givenAtLocation;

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

    public function getQuestion(): ?Question
    {
        return $this->question;
    }

    public function setQuestion(?Question $question): static
    {
        $this->question = $question;

        return $this;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }
}

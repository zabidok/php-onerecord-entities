<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Doctrine\ORM\Mapping as ORM;

/**
 * Question as part of a CheckTemplate
 */
#[ORM\Entity]
class Question extends LogisticsObject
{
    /**
     * Reference to the Answer to the Question.
     */
    #[ORM\ManyToOne(targetEntity: Answer::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Answer $answer = null;

    /**
     * Text restrictions to the Answer.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $answerOptionsText = null;

    /**
     * Value restrictions to the answer.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $answerOptionsValue = null;

    /**
     * Reference to the CheckTemplate the Question is from.
     */
    #[ORM\ManyToOne(targetEntity: CheckTemplate::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CheckTemplate $checkTemplate = null;

    /**
     * Long text of the question.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $longText = null;

    /**
     * Number of the Question within the template (alphanumeric).
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $questionNumber = null;

    /**
     * Section of the CheckTemplate this Question is part of.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $questionSection = null;

    /**
     * Short text of the Question.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $shortText = null;

    public function getAnswer(): ?Answer
    {
        return $this->answer;
    }

    public function setAnswer(?Answer $answer): static
    {
        $this->answer = $answer;

        return $this;
    }

    public function getAnswerOptionsText(): ?string
    {
        return $this->answerOptionsText;
    }

    public function setAnswerOptionsText(?string $answerOptionsText): static
    {
        $this->answerOptionsText = $answerOptionsText;

        return $this;
    }

    public function getAnswerOptionsValue(): ?string
    {
        return $this->answerOptionsValue;
    }

    public function setAnswerOptionsValue(?string $answerOptionsValue): static
    {
        $this->answerOptionsValue = $answerOptionsValue;

        return $this;
    }

    public function getCheckTemplate(): ?CheckTemplate
    {
        return $this->checkTemplate;
    }

    public function setCheckTemplate(?CheckTemplate $checkTemplate): static
    {
        $this->checkTemplate = $checkTemplate;

        return $this;
    }

    public function getLongText(): ?string
    {
        return $this->longText;
    }

    public function setLongText(?string $longText): static
    {
        $this->longText = $longText;

        return $this;
    }

    public function getQuestionNumber(): ?string
    {
        return $this->questionNumber;
    }

    public function setQuestionNumber(?string $questionNumber): static
    {
        $this->questionNumber = $questionNumber;

        return $this;
    }

    public function getQuestionSection(): ?string
    {
        return $this->questionSection;
    }

    public function setQuestionSection(?string $questionSection): static
    {
        $this->questionSection = $questionSection;

        return $this;
    }

    public function getShortText(): ?string
    {
        return $this->shortText;
    }

    public function setShortText(?string $shortText): static
    {
        $this->shortText = $shortText;

        return $this;
    }
}

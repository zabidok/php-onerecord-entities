<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Common;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Action\Check;
use Zabidok\OneRecordEntities\Entity\Agent\Person;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Result of a Check
 */
#[ORM\Entity]
class CheckTotalResult extends LogisticsObject
{
    /**
     * Reference to the Actor certifying the result of the Check if required.
     */
    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Person $certifiedByActor = null;

    /**
     * Free text remarks to the check result.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $checkRemark = null;

    /**
     * Boolean indicating whether the Check was passed.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $passed = null;

    /**
     * Domain :CheckTotalResult.
     */
    #[ORM\ManyToOne(targetEntity: Check::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Check $resultOfCheck = null;

    /**
     * Information about a result Value of any kind of the Check.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $resultValue = null;

    public function getCertifiedByActor(): ?Person
    {
        return $this->certifiedByActor;
    }

    public function setCertifiedByActor(?Person $certifiedByActor): static
    {
        $this->certifiedByActor = $certifiedByActor;

        return $this;
    }

    public function getCheckRemark(): ?string
    {
        return $this->checkRemark;
    }

    public function setCheckRemark(?string $checkRemark): static
    {
        $this->checkRemark = $checkRemark;

        return $this;
    }

    public function isPassed(): ?bool
    {
        return $this->passed;
    }

    public function setPassed(?bool $passed): static
    {
        $this->passed = $passed;

        return $this;
    }

    public function getResultOfCheck(): ?Check
    {
        return $this->resultOfCheck;
    }

    public function setResultOfCheck(?Check $resultOfCheck): static
    {
        $this->resultOfCheck = $resultOfCheck;

        return $this;
    }

    public function getResultValue(): ?Value
    {
        return $this->resultValue;
    }

    public function setResultValue(?Value $resultValue): static
    {
        $this->resultValue = $resultValue;

        return $this;
    }
}

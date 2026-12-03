<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Action;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAction;
use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\Agent\Actor;
use Zabidok\OneRecordEntities\Entity\Common\CheckTemplate;
use Zabidok\OneRecordEntities\Entity\Common\CheckTotalResult;
use Doctrine\ORM\Mapping as ORM;

/**
 * Action to describe a check
 */
#[ORM\Entity]
#[ORM\Table(name: '`check`')]
class Check extends LogisticsAction
{
    /**
     * Reference to the result of the Check.
     */
    #[ORM\ManyToOne(targetEntity: CheckTotalResult::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CheckTotalResult $checkTotalResult = null;

    /**
     * Reference to the checked Object.
     */
    #[ORM\ManyToOne(targetEntity: LogisticsObject::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LogisticsObject $checkedObject = null;

    /**
     * Reference to the Actor performing the Check.
     */
    #[ORM\ManyToOne(targetEntity: Actor::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Actor $checker = null;

    /**
     * Reference to the Template used in the Check.
     */
    #[ORM\ManyToOne(targetEntity: CheckTemplate::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?CheckTemplate $usedTemplate = null;

    public function getCheckTotalResult(): ?CheckTotalResult
    {
        return $this->checkTotalResult;
    }

    public function setCheckTotalResult(?CheckTotalResult $checkTotalResult): static
    {
        $this->checkTotalResult = $checkTotalResult;

        return $this;
    }

    public function getCheckedObject(): ?LogisticsObject
    {
        return $this->checkedObject;
    }

    public function setCheckedObject(?LogisticsObject $checkedObject): static
    {
        $this->checkedObject = $checkedObject;

        return $this;
    }

    public function getChecker(): ?Actor
    {
        return $this->checker;
    }

    public function setChecker(?Actor $checker): static
    {
        $this->checker = $checker;

        return $this;
    }

    public function getUsedTemplate(): ?CheckTemplate
    {
        return $this->usedTemplate;
    }

    public function setUsedTemplate(?CheckTemplate $usedTemplate): static
    {
        $this->usedTemplate = $usedTemplate;

        return $this;
    }
}

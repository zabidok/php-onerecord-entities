<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\Agent\Person;
use Zabidok\OneRecordEntities\Entity\Core\Item;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;
use Doctrine\ORM\Mapping as ORM;

/**
 * Dangerous Goods subtype of Item
 */
#[ORM\Entity]
class ItemDg extends Item
{
    /**
     * Contains the Emergency contact name (e.g. the name of the agency) and phone number (min required).
     */
    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Person $emergencyContact = null;

    /**
     * The total net weight of dangerous goods transported of this line item. For air transport the value must be the volume or mass in each package.
     */
    #[ORM\ManyToOne(targetEntity: Value::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Value $netWeightMeasure = null;

    /**
     * Reportable quantities, To and from the USA only.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $reportableQuantity = null;

    /**
     * Additional information that may be added in addition to the proper shipping name to more fully describe the goods or to identify a particular condition.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $supplementaryInfoPrefix = null;

    /**
     * Additional information that may be added in addition to the proper shipping to more fully describe the goods or to identify a particular condition.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $supplementaryInfoSuffix = null;

    public function getEmergencyContact(): ?Person
    {
        return $this->emergencyContact;
    }

    public function setEmergencyContact(?Person $emergencyContact): static
    {
        $this->emergencyContact = $emergencyContact;

        return $this;
    }

    public function getNetWeightMeasure(): ?Value
    {
        return $this->netWeightMeasure;
    }

    public function setNetWeightMeasure(?Value $netWeightMeasure): static
    {
        $this->netWeightMeasure = $netWeightMeasure;

        return $this;
    }

    public function getReportableQuantity(): ?string
    {
        return $this->reportableQuantity;
    }

    public function setReportableQuantity(?string $reportableQuantity): static
    {
        $this->reportableQuantity = $reportableQuantity;

        return $this;
    }

    public function getSupplementaryInfoPrefix(): ?string
    {
        return $this->supplementaryInfoPrefix;
    }

    public function setSupplementaryInfoPrefix(?string $supplementaryInfoPrefix): static
    {
        $this->supplementaryInfoPrefix = $supplementaryInfoPrefix;

        return $this;
    }

    public function getSupplementaryInfoSuffix(): ?string
    {
        return $this->supplementaryInfoSuffix;
    }

    public function setSupplementaryInfoSuffix(?string $supplementaryInfoSuffix): static
    {
        $this->supplementaryInfoSuffix = $supplementaryInfoSuffix;

        return $this;
    }
}

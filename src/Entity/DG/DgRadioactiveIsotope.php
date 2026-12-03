<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\RadioactiveMaterialClassification;
use Doctrine\ORM\Mapping as ORM;

/**
 * Details of the radioactive isotope contained in the product
 */
#[ORM\Entity]
class DgRadioactiveIsotope extends LogisticsObject
{
    /**
     * Numeric expression of the activity of a radioactive Item.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $activityLevelMeasure = null;

    /**
     * Reference to the DgProductRadioactive this Isotope is contained in.
     */
    #[ORM\ManyToOne(targetEntity: DgProductRadioactive::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?DgProductRadioactive $contentOfDgProductRadioactive = null;

    /**
     * Applies to fissile material only, other than fissile excepted. A numeric value expressed to one decimal place preceded by the letters CSI.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $criticalitySafetyIndexNumeric = null;

    /**
     * Id of each radionuclide or for mixtures of radionuclides.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $isotopeId = null;

    /**
     * The name or symbol of each radionuclide or for mixtures of radionuclides, an appropriate general description, or a list of the most restrictive radionuclides.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $isotopeName = null;

    /**
     * A notation that the material is low dispersible radioactive material.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $lowDispersibleIndicator = null;

    /**
     * A description of the physical and chemical form of the material.
     */
    #[ORM\ManyToOne(targetEntity: RadioactiveMaterialClassification::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?RadioactiveMaterialClassification $physicalChemicalForm = null;

    /**
     * A notation that the material is special form.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $specialFormIndicator = null;

    public function getActivityLevelMeasure(): ?string
    {
        return $this->activityLevelMeasure;
    }

    public function setActivityLevelMeasure(?string $activityLevelMeasure): static
    {
        $this->activityLevelMeasure = $activityLevelMeasure;

        return $this;
    }

    public function getContentOfDgProductRadioactive(): ?DgProductRadioactive
    {
        return $this->contentOfDgProductRadioactive;
    }

    public function setContentOfDgProductRadioactive(?DgProductRadioactive $contentOfDgProductRadioactive): static
    {
        $this->contentOfDgProductRadioactive = $contentOfDgProductRadioactive;

        return $this;
    }

    public function getCriticalitySafetyIndexNumeric(): ?string
    {
        return $this->criticalitySafetyIndexNumeric;
    }

    public function setCriticalitySafetyIndexNumeric(?string $criticalitySafetyIndexNumeric): static
    {
        $this->criticalitySafetyIndexNumeric = $criticalitySafetyIndexNumeric;

        return $this;
    }

    public function getIsotopeId(): ?string
    {
        return $this->isotopeId;
    }

    public function setIsotopeId(?string $isotopeId): static
    {
        $this->isotopeId = $isotopeId;

        return $this;
    }

    public function getIsotopeName(): ?string
    {
        return $this->isotopeName;
    }

    public function setIsotopeName(?string $isotopeName): static
    {
        $this->isotopeName = $isotopeName;

        return $this;
    }

    public function isLowDispersibleIndicator(): ?bool
    {
        return $this->lowDispersibleIndicator;
    }

    public function setLowDispersibleIndicator(?bool $lowDispersibleIndicator): static
    {
        $this->lowDispersibleIndicator = $lowDispersibleIndicator;

        return $this;
    }

    public function getPhysicalChemicalForm(): ?RadioactiveMaterialClassification
    {
        return $this->physicalChemicalForm;
    }

    public function setPhysicalChemicalForm(?RadioactiveMaterialClassification $physicalChemicalForm): static
    {
        $this->physicalChemicalForm = $physicalChemicalForm;

        return $this;
    }

    public function isSpecialFormIndicator(): ?bool
    {
        return $this->specialFormIndicator;
    }

    public function setSpecialFormIndicator(?bool $specialFormIndicator): static
    {
        $this->specialFormIndicator = $specialFormIndicator;

        return $this;
    }
}

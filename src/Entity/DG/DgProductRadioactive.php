<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\DG;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsObject;
use Zabidok\OneRecordEntities\Entity\CodeList\RaTypeCode;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Details of the radioactive products
 */
#[ORM\Entity]
class DgProductRadioactive extends LogisticsObject
{
    /**
     * The category of the package or all packed in one. Complete text to be transmitted: I-White, II-Yellow, III-Yellow instead of I, II, III.
     */
    #[ORM\ManyToOne(targetEntity: RaTypeCode::class)]
    #[ORM\JoinColumn(referencedColumnName: 'code', nullable: true)]
    private ?RaTypeCode $dgRaTypeCode = null;

    /**
     * Indicates if Fissile is excepted.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $fissileExceptionIndicator = null;

    /**
     * Fissile exception reference, mandatory if Fissile Exception Indicator is true.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $fissileExceptionReference = null;

    /**
     * Reference to the ProductDg this DgProductRadioactive details.
     */
    #[ORM\ManyToOne(targetEntity: ProductDg::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ProductDg $forProductDg = null;

    /**
     * DgRadioactiveIsotope.
     *
     * @var Collection<int, DgRadioactiveIsotope>
     */
    #[ORM\ManyToMany(targetEntity: DgRadioactiveIsotope::class)]
    #[ORM\JoinTable(name: 'dg_product_radioactive_isotopes')]
    #[ORM\JoinColumn(name: 'dg_product_radioactive_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'dg_radioactive_isotope_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $isotopes;

    /**
     * Radioactive Transport-Index value of the package or all packed in one. Conditionally mandatory and applies to categories II-Yellow and III-Yellow only; field only contains the value, if printed, TI must be added as a prefix to the value  to be printed in the Packing Instructions column.
     */
    #[ORM\Column(nullable: true)]
    private ?int $transportIndexNumeric = null;

    public function __construct()
    {
        parent::__construct();
        $this->isotopes = new ArrayCollection();
    }

    public function getDgRaTypeCode(): ?RaTypeCode
    {
        return $this->dgRaTypeCode;
    }

    public function setDgRaTypeCode(?RaTypeCode $dgRaTypeCode): static
    {
        $this->dgRaTypeCode = $dgRaTypeCode;

        return $this;
    }

    public function isFissileExceptionIndicator(): ?bool
    {
        return $this->fissileExceptionIndicator;
    }

    public function setFissileExceptionIndicator(?bool $fissileExceptionIndicator): static
    {
        $this->fissileExceptionIndicator = $fissileExceptionIndicator;

        return $this;
    }

    public function getFissileExceptionReference(): ?string
    {
        return $this->fissileExceptionReference;
    }

    public function setFissileExceptionReference(?string $fissileExceptionReference): static
    {
        $this->fissileExceptionReference = $fissileExceptionReference;

        return $this;
    }

    public function getForProductDg(): ?ProductDg
    {
        return $this->forProductDg;
    }

    public function setForProductDg(?ProductDg $forProductDg): static
    {
        $this->forProductDg = $forProductDg;

        return $this;
    }

    /**
     * @return Collection<int, DgRadioactiveIsotope>
     */
    public function getIsotopes(): Collection
    {
        return $this->isotopes;
    }

    public function addIsotope(DgRadioactiveIsotope $isotope): static
    {
        if (!$this->isotopes->contains($isotope)) {
            $this->isotopes->add($isotope);
        }

        return $this;
    }

    public function removeIsotope(DgRadioactiveIsotope $isotope): static
    {
        if ($this->isotopes->removeElement($isotope) && $this->isotopes->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('isotopes');
        }

        return $this;
    }

    public function getTransportIndexNumeric(): ?int
    {
        return $this->transportIndexNumeric;
    }

    public function setTransportIndexNumeric(?int $transportIndexNumeric): static
    {
        $this->transportIndexNumeric = $transportIndexNumeric;

        return $this;
    }
}

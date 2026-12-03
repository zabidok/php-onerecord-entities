<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Activity;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsActivity;
use Zabidok\OneRecordEntities\Entity\Action\Composing;
use Zabidok\OneRecordEntities\Entity\Common\LoadingUnit;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Activity to describe composition and decomposition of LoadingUnits
 */
#[ORM\Entity]
class UnitComposition extends LogisticsActivity
{
    /**
     * References to all CompositionActions performed for the UnitComposition.
     *
     * @var Collection<int, Composing>
     */
    #[ORM\ManyToMany(targetEntity: Composing::class)]
    #[ORM\JoinTable(name: 'unit_composition_composition_actions')]
    #[ORM\JoinColumn(name: 'unit_composition_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'composing_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $compositionActions;

    /**
     * Short text holding the process number if necessary.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $compositionIdentifier = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\ManyToOne(targetEntity: LoadingUnit::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?LoadingUnit $loadingUnit = null;

    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?int $slac = null;

    public function __construct()
    {
        parent::__construct();
        $this->compositionActions = new ArrayCollection();
    }

    /**
     * @return Collection<int, Composing>
     */
    public function getCompositionActions(): Collection
    {
        return $this->compositionActions;
    }

    public function addCompositionAction(Composing $compositionAction): static
    {
        if (!$this->compositionActions->contains($compositionAction)) {
            $this->compositionActions->add($compositionAction);
        }

        return $this;
    }

    public function removeCompositionAction(Composing $compositionAction): static
    {
        if ($this->compositionActions->removeElement($compositionAction) && $this->compositionActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('compositionActions');
        }

        return $this;
    }

    public function getCompositionIdentifier(): ?string
    {
        return $this->compositionIdentifier;
    }

    public function setCompositionIdentifier(?string $compositionIdentifier): static
    {
        $this->compositionIdentifier = $compositionIdentifier;

        return $this;
    }

    public function getLoadingUnit(): ?LoadingUnit
    {
        return $this->loadingUnit;
    }

    public function setLoadingUnit(?LoadingUnit $loadingUnit): static
    {
        $this->loadingUnit = $loadingUnit;

        return $this;
    }

    public function getSlac(): ?int
    {
        return $this->slac;
    }

    public function setSlac(?int $slac): static
    {
        $this->slac = $slac;

        return $this;
    }
}

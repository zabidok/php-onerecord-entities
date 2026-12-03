<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Activity;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsActivity;
use Zabidok\OneRecordEntities\Entity\Action\Storing;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Activity to describe storing processes
 */
#[ORM\Entity]
class Storage extends LogisticsActivity
{
    /**
     * References to all StoringActions performed for the Storing Activity.
     *
     * @var Collection<int, Storing>
     */
    #[ORM\ManyToMany(targetEntity: Storing::class)]
    #[ORM\JoinTable(name: 'storage_storing_actions')]
    #[ORM\JoinColumn(name: 'storage_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'storing_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $storingActions;

    /**
     * Short text holding the process number if necessary.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $storingIdentifier = null;

    public function __construct()
    {
        parent::__construct();
        $this->storingActions = new ArrayCollection();
    }

    /**
     * @return Collection<int, Storing>
     */
    public function getStoringActions(): Collection
    {
        return $this->storingActions;
    }

    public function addStoringAction(Storing $storingAction): static
    {
        if (!$this->storingActions->contains($storingAction)) {
            $this->storingActions->add($storingAction);
        }

        return $this;
    }

    public function removeStoringAction(Storing $storingAction): static
    {
        if ($this->storingActions->removeElement($storingAction) && $this->storingActions->isEmpty()) {
            $this->clearCollectionExplicitlyEmpty('storingActions');
        }

        return $this;
    }

    public function getStoringIdentifier(): ?string
    {
        return $this->storingIdentifier;
    }

    public function setStoringIdentifier(?string $storingIdentifier): static
    {
        $this->storingIdentifier = $storingIdentifier;

        return $this;
    }
}

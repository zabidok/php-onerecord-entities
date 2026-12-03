<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;

/**
 * VolumePieceGroup details
 */
#[ORM\Entity]
class VolumePieceGroup extends PieceGroup
{
    /**
     * Domain owl:Thing.
     */
    #[ORM\Column(nullable: true)]
    private ?bool $stackable = null;

    public function isStackable(): ?bool
    {
        return $this->stackable;
    }

    public function setStackable(?bool $stackable): static
    {
        $this->stackable = $stackable;

        return $this;
    }
}

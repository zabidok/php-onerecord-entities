<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Zabidok\OneRecordEntities\Entity\Abstract\LogisticsAgent;
use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: Actors are Persons or entities acting like a single person
 */
#[ORM\Entity]
class Actor extends LogisticsAgent
{
    /**
     * Reference to the Organization the Actor is associated with.
     */
    #[ORM\ManyToOne(targetEntity: Organization::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $associatedOrganization = null;

    public function getAssociatedOrganization(): ?Organization
    {
        return $this->associatedOrganization;
    }

    public function setAssociatedOrganization(?Organization $associatedOrganization): static
    {
        $this->associatedOrganization = $associatedOrganization;

        return $this;
    }
}

<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Company details
 */
#[ORM\Entity]
class Company extends Organization
{
    /**
     * IATA accredited cargo agent 7 digit number.
     */
    #[ORM\Column(length: 7, nullable: true)]
    #[Assert\Length(max: 7)]
    #[Assert\Regex(pattern: '/^[0-9]+$/')]
    private ?string $iataCargoAgentCode = null;

    /**
     * IATA CASS cargo agent 4 digit branch number / location identifier.
     */
    #[ORM\Column(length: 4, nullable: true)]
    #[Assert\Length(max: 4)]
    #[Assert\Regex(pattern: '/^[0-9]+$/')]
    private ?string $iataCargoAgentLocationIdentifier = null;

    public function getIataCargoAgentCode(): ?string
    {
        return $this->iataCargoAgentCode;
    }

    public function setIataCargoAgentCode(?string $iataCargoAgentCode): static
    {
        $this->iataCargoAgentCode = $iataCargoAgentCode;

        return $this;
    }

    public function getIataCargoAgentLocationIdentifier(): ?string
    {
        return $this->iataCargoAgentLocationIdentifier;
    }

    public function setIataCargoAgentLocationIdentifier(?string $iataCargoAgentLocationIdentifier): static
    {
        $this->iataCargoAgentLocationIdentifier = $iataCargoAgentLocationIdentifier;

        return $this;
    }
}

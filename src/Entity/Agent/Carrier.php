<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Company details of carriers
 */
#[ORM\Entity]
class Carrier extends Company
{
    /**
     * IATA two-character airline code.
     */
    #[ORM\Column(length: 2, nullable: true)]
    #[Assert\Length(max: 2)]
    private ?string $airlineCode = null;

    /**
     * IATA three-numeric airline prefix number.
     */
    #[ORM\Column(length: 3, nullable: true)]
    #[Assert\Length(max: 3)]
    #[Assert\Regex(pattern: '/^[0-9]+$/')]
    private ?string $prefix = null;

    public function getAirlineCode(): ?string
    {
        return $this->airlineCode;
    }

    public function setAirlineCode(?string $airlineCode): static
    {
        $this->airlineCode = $airlineCode;

        return $this;
    }

    public function getPrefix(): ?string
    {
        return $this->prefix;
    }

    public function setPrefix(?string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }
}

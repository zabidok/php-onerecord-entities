<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Enum;

use Zabidok\OneRecordEntities\Entity\Embedded\CodeListElement;
use Doctrine\ORM\Mapping as ORM;

/**
 * IATA airport codes (3 letters), with city, ISO 3166-1 alpha-2 country code and ICAO code. Members are not listed here; source data: OurAirports.
 */
#[ORM\Entity]
class AirportCode extends CodeListElement
{
    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $city = null;

    /**
     * ISO 3166-1 alpha-2.
     */
    #[ORM\Column(type: 'string', length: 2, nullable: true)]
    private ?string $countryCode = null;

    #[ORM\Column(type: 'string', length: 4, nullable: true)]
    private ?string $icaoCode = null;

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function setCountryCode(?string $countryCode): static
    {
        $this->countryCode = $countryCode;

        return $this;
    }

    public function getIcaoCode(): ?string
    {
        return $this->icaoCode;
    }

    public function setIcaoCode(?string $icaoCode): static
    {
        $this->icaoCode = $icaoCode;

        return $this;
    }
}

<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Embedded;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * Address details
 */
#[ORM\Entity]
class Address
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    private Uuid $id;

    /**
     * Address identifier using special coding systems e.g. US CBP FIRMS code.
     */
    #[ORM\Column(nullable: true)]
    private ?string $addressCode = null;

    /**
     * UN/LOCODE city code (5 letter) or IATA city code (3 letter).
     */
    #[ORM\Column(nullable: true)]
    private ?string $cityCode = null;

    /**
     * String holding a city name.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $cityName = null;

    /**
     * Country details. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $country = null;

    /**
     * Post Office box number / code.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $postOfficeBox = null;

    /**
     * @deprecated Postal / ZIP code
     */
    #[ORM\Column(nullable: true)]
    private ?string $postalCode = null;

    /**
     * Region/ State / Department. Refer ISO 3166-2.
     */
    #[ORM\Column(nullable: true)]
    private ?string $regionCode = null;

    /**
     * Street address including street name, street number, building number, apartment etc.
     *
     * @var list<string>|null
     */
    #[ORM\Column(nullable: true)]
    private ?array $streetAddressLines = null;

    /**
     * Postal / ZIP code.
     */
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $textualPostCode = null;

    public function __construct()
    {
        $this->id = Uuid::v7();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getAddressCode(): ?string
    {
        return $this->addressCode;
    }

    public function setAddressCode(?string $addressCode): static
    {
        $this->addressCode = $addressCode;

        return $this;
    }

    public function getCityCode(): ?string
    {
        return $this->cityCode;
    }

    public function setCityCode(?string $cityCode): static
    {
        $this->cityCode = $cityCode;

        return $this;
    }

    public function getCityName(): ?string
    {
        return $this->cityName;
    }

    public function setCityName(?string $cityName): static
    {
        $this->cityName = $cityName;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getPostOfficeBox(): ?string
    {
        return $this->postOfficeBox;
    }

    public function setPostOfficeBox(?string $postOfficeBox): static
    {
        $this->postOfficeBox = $postOfficeBox;

        return $this;
    }

    #[\Deprecated]
    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    #[\Deprecated]
    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getRegionCode(): ?string
    {
        return $this->regionCode;
    }

    public function setRegionCode(?string $regionCode): static
    {
        $this->regionCode = $regionCode;

        return $this;
    }

    /**
     * @return list<string>|null
     */
    public function getStreetAddressLines(): ?array
    {
        return $this->streetAddressLines;
    }

    /**
     * @param list<string>|null $streetAddressLines
     */
    public function setStreetAddressLines(?array $streetAddressLines): static
    {
        $this->streetAddressLines = $streetAddressLines;

        return $this;
    }

    public function getTextualPostCode(): ?string
    {
        return $this->textualPostCode;
    }

    public function setTextualPostCode(?string $textualPostCode): static
    {
        $this->textualPostCode = $textualPostCode;

        return $this;
    }
}

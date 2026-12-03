<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ModeCode" code list: Restricted Code List of mode codes, UNECE Recommendation No. 19.
 */
#[ORM\Entity]
class ModeCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'AIR_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#AIR_TRANSPORT',
        'FIXED_TRANSPORT_INSTALLATION' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#FIXED_TRANSPORT_INSTALLATION',
        'INLAND_WATER_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#INLAND_WATER_TRANSPORT',
        'MAIL' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#MAIL',
        'MARITIME_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#MARITIME_TRANSPORT',
        'MULTIMODAL_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#MULTIMODAL_TRANSPORT',
        'RAIL_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#RAIL_TRANSPORT',
        'ROAD_TRANSPORT' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#ROAD_TRANSPORT',
        'TRANSPORT_MODE_NOT_APPLICABLE' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#TRANSPORT_MODE_NOT_APPLICABLE',
        'TRANSPORT_MODE_NOT_SPECIFIED' => 'https://onerecord.iata.org/ns/code-lists/ModeCode#TRANSPORT_MODE_NOT_SPECIFIED',
    ];

    #[ORM\Id]
    #[ORM\Column]
    private string $code = '';

    #[ORM\Column]
    private string $label = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * @var list<string>
     */
    #[ORM\Column]
    private array $sameAs = [];

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getIri(): ?string
    {
        return self::memberIris()[$this->code] ?? null;
    }

    /**
     * @return array<array-key, string>
     */
    private static function memberIris(): array
    {
        return self::MEMBER_IRIS;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getSameAs(): array
    {
        return $this->sameAs;
    }

    /**
     * @param list<string> $sameAs
     */
    public function setSameAs(array $sameAs): static
    {
        $this->sameAs = $sameAs;

        return $this;
    }
}

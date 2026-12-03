<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "RateClassCode" code list: Restricted code list corresponding to cXML code list 1.4 Rate Class Codes.
 */
#[ORM\Entity]
class RateClassCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'B' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#B',
        'C' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#C',
        'E' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#E',
        'K' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#K',
        'M' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#M',
        'N' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#N',
        'P' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#P',
        'Q' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#Q',
        'R' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#R',
        'S' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#S',
        'U' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#U',
        'W' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#W',
        'X' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#X',
        'Y' => 'https://onerecord.iata.org/ns/code-lists/RateClassCode#Y',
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

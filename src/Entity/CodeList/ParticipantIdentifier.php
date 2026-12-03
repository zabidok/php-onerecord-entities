<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ParticipantIdentifier" code list: Open code list corresponding to cXML code list 1.36 Participant Identifiers.
 */
#[ORM\Entity]
class ParticipantIdentifier implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'AGT' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#AGT',
        'AIR' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#AIR',
        'APT' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#APT',
        'BRK' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#BRK',
        'CAG' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#CAG',
        'CNE' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#CNE',
        'CTM' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#CTM',
        'DCL' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#DCL',
        'DEC' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#DEC',
        'FFW' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#FFW',
        'GHA' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#GHA',
        'NFY' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#NFY',
        'PTT' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#PTT',
        'SHP' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#SHP',
        'TRK' => 'https://onerecord.iata.org/ns/code-lists/ParticipantIdentifier#TRK',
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

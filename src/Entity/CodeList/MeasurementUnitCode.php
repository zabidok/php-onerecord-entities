<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "MeasurementUnitCode" code list: Open code list extended from cXML code list 1.48 Measurement Unit Code and based on UNECE Rec. 20.
 */
#[ORM\Entity]
class MeasurementUnitCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'BQL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#BQL',
        'CEL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CEL',
        'CGM' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CGM',
        'CLT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CLT',
        'CMQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CMQ',
        'CMT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CMT',
        'CUR' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#CUR',
        'DLT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#DLT',
        'DMT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#DMT',
        'FAH' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#FAH',
        'FOT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#FOT',
        'FTQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#FTQ',
        'GIA' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#GIA',
        'GII' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#GII',
        'GLI' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#GLI',
        'GLL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#GLL',
        'GRM' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#GRM',
        'INH' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#INH',
        'INQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#INQ',
        'KBQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#KBQ',
        'KEL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#KEL',
        'KGM' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#KGM',
        'LBR' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#LBR',
        'LTR' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#LTR',
        'MBQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MBQ',
        'MGM' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MGM',
        'MLT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MLT',
        'MMT' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MMT',
        'MTQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MTQ',
        'MTR' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#MTR',
        'NDA' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#NDA',
        'ONZ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#ONZ',
        'OZA' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#OZA',
        'OZI' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#OZI',
        'PTI' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#PTI',
        'PTL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#PTL',
        'QTI' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#QTI',
        'QTL' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#QTL',
        'TBQ' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#TBQ',
        'YRD' => 'https://onerecord.iata.org/ns/code-lists/MeasurementUnitCode#YRD',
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

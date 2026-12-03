<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "StatusCode" code list: Restricted code list corresponding to cXML code list 1.18 Status Codes, including DIS discrepancy codes.
 */
#[ORM\Entity]
class StatusCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'ARR' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#ARR',
        'AWD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#AWD',
        'AWR' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#AWR',
        'BKD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#BKD',
        'CCD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#CCD',
        'CRC' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#CRC',
        'DDL' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DDL',
        'DEP' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DEP',
        'DIS_DFLD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_DFLD',
        'DIS_FDAV' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_FDAV',
        'DIS_FDAW' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_FDAW',
        'DIS_FDCA' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_FDCA',
        'DIS_FDMB' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_FDMB',
        'DIS_MSAV' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_MSAV',
        'DIS_MSAW' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_MSAW',
        'DIS_MSCA' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_MSCA',
        'DIS_MSMB' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_MSMB',
        'DIS_OFLD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_OFLD',
        'DIS_OVCD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_OVCD',
        'DIS_SSPD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DIS_SSPD',
        'DLV' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DLV',
        'DOC' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DOC',
        'DPU' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#DPU',
        'FIW' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#FIW',
        'FOH' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#FOH',
        'FOW' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#FOW',
        'MAN' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#MAN',
        'NFD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#NFD',
        'OCI' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#OCI',
        'OSI' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#OSI',
        'PRE' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#PRE',
        'RCF' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#RCF',
        'RCS' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#RCS',
        'RCT' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#RCT',
        'TFD' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#TFD',
        'TGC' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#TGC',
        'TRM' => 'https://onerecord.iata.org/ns/code-lists/StatusCode#TRM',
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

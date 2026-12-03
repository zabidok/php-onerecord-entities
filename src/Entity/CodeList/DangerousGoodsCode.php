<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "DangerousGoodsCode" code list: Restricted code list corresponding to cXML code list 1.14 Dangerous Goods Codes.
 */
#[ORM\Entity]
class DangerousGoodsCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'CAO' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#CAO',
        'EBI' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#EBI',
        'EBM' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#EBM',
        'ELI' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#ELI',
        'ELM' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#ELM',
        'ICE' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#ICE',
        'MAG' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#MAG',
        'RBI' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RBI',
        'RBM' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RBM',
        'RCL' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RCL',
        'RCM' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RCM',
        'RCX' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RCX',
        'REX' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#REX',
        'RFG' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RFG',
        'RFL' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RFL',
        'RFS' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RFS',
        'RFW' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RFW',
        'RGX' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RGX',
        'RIS' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RIS',
        'RLI' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RLI',
        'RLM' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RLM',
        'RMD' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RMD',
        'RNG' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RNG',
        'ROP' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#ROP',
        'ROX' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#ROX',
        'RPB' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RPB',
        'RPG' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RPG',
        'RRW' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RRW',
        'RRY' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RRY',
        'RSB' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RSB',
        'RSC' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RSC',
        'RXB' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXB',
        'RXC' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXC',
        'RXD' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXD',
        'RXE' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXE',
        'RXG' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXG',
        'RXS' => 'https://onerecord.iata.org/ns/code-lists/DangerousGoodsCode#RXS',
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

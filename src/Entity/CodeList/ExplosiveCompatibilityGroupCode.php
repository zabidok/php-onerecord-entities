<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\CodeList;

use Zabidok\OneRecordEntities\Entity\ReferenceListEntry;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reference-list entity for the "ExplosiveCompatibilityGroupCode" code list: Restricted code list based on DGR Table 3.1.A.
 */
#[ORM\Entity]
class ExplosiveCompatibilityGroupCode implements ReferenceListEntry
{
    /**
     * @var array<array-key, string>
     */
    public const array MEMBER_IRIS = [
        'A' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#A',
        'B' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#B',
        'C' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#C',
        'D' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#D',
        'E' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#E',
        'F' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#F',
        'G' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#G',
        'H' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#H',
        'J' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#J',
        'K' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#K',
        'L' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#L',
        'N' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#N',
        'S' => 'https://onerecord.iata.org/ns/code-lists/ExplosiveCompatibilityGroupCode#S',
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

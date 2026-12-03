<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for Composing subtypes
 */
enum CompositionType: string
{
    case COMPOSITION = 'COMPOSITION';
    case DECOMPOSITION = 'DECOMPOSITION';

    public function label(): string
    {
        return match ($this) {
            self::COMPOSITION => 'COMPOSITION',
            self::DECOMPOSITION => 'DECOMPOSITION',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::COMPOSITION => 'Describes a composition, for example the loading of a container or the build-up of an ULD',
            self::DECOMPOSITION => 'Describes a decomposition, for example the unloading of a container or the break-down of an ULD',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::COMPOSITION => 'https://onerecord.iata.org/ns/cargo#COMPOSITION',
            self::DECOMPOSITION => 'https://onerecord.iata.org/ns/cargo#DECOMPOSITION',
        };
    }
}

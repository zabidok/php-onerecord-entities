<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for MovementTime subtypes
 */
enum MovementTimeType: string
{
    case ACTUAL = 'ACTUAL';
    case ESTIMATED = 'ESTIMATED';
    case SCHEDULED = 'SCHEDULED';

    public function label(): string
    {
        return match ($this) {
            self::ACTUAL => 'ACTUAL',
            self::ESTIMATED => 'ESTIMATED',
            self::SCHEDULED => 'SCHEDULED',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ACTUAL => 'Used when a time is actual',
            self::ESTIMATED => 'Used when a time is estimated',
            self::SCHEDULED => 'Used when a time is scheduled',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::ACTUAL => 'https://onerecord.iata.org/ns/cargo#ACTUAL',
            self::ESTIMATED => 'https://onerecord.iata.org/ns/cargo#ESTIMATED',
            self::SCHEDULED => 'https://onerecord.iata.org/ns/cargo#SCHEDULED',
        };
    }
}

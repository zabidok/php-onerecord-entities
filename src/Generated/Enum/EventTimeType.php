<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for acceptable event times
 */
enum EventTimeType: string
{
    case ACTUAL = 'ACTUAL';
    case ESTIMATED = 'ESTIMATED';
    case EXPECTED = 'EXPECTED';
    case PLANNED = 'PLANNED';
    case REQUESTED = 'REQUESTED';

    public function label(): string
    {
        return match ($this) {
            self::ACTUAL => 'ACTUAL',
            self::ESTIMATED => 'ESTIMATED',
            self::EXPECTED => 'EXPECTED',
            self::PLANNED => 'PLANNED',
            self::REQUESTED => 'REQUESTED',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ACTUAL => 'Used when a time is actual',
            self::ESTIMATED => 'Used when a time is estimated',
            self::EXPECTED => 'Used when a time is expected',
            self::PLANNED => 'Used when a time is planned',
            self::REQUESTED => 'Used when a time is requested',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::ACTUAL => 'https://onerecord.iata.org/ns/cargo#ACTUAL',
            self::ESTIMATED => 'https://onerecord.iata.org/ns/cargo#ESTIMATED',
            self::EXPECTED => 'https://onerecord.iata.org/ns/cargo#EXPECTED',
            self::PLANNED => 'https://onerecord.iata.org/ns/cargo#PLANNED',
            self::REQUESTED => 'https://onerecord.iata.org/ns/cargo#REQUESTED',
        };
    }
}

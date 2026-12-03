<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for acceptable action times
 */
enum ActionTimeType: string
{
    case ACTUAL = 'ACTUAL';
    case PLANNED = 'PLANNED';
    case REQUESTED = 'REQUESTED';

    public function label(): string
    {
        return match ($this) {
            self::ACTUAL => 'ACTUAL',
            self::PLANNED => 'PLANNED',
            self::REQUESTED => 'REQUESTED',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ACTUAL => 'Used when a time is actual',
            self::PLANNED => 'Used when a time is planned',
            self::REQUESTED => 'Used when a time is requested',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::ACTUAL => 'https://onerecord.iata.org/ns/cargo#ACTUAL',
            self::PLANNED => 'https://onerecord.iata.org/ns/cargo#PLANNED',
            self::REQUESTED => 'https://onerecord.iata.org/ns/cargo#REQUESTED',
        };
    }
}

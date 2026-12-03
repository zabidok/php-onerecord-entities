<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for the execution status of activities
 */
enum ExecutionStatus: string
{
    case ACTIVE = 'ACTIVE';
    case CANCELLED = 'CANCELLED';
    case COMPLETE = 'COMPLETE';
    case PENDING = 'PENDING';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'ACTIVE',
            self::CANCELLED => 'CANCELLED',
            self::COMPLETE => 'COMPLETE',
            self::PENDING => 'PENDING',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ACTIVE => 'Used when a LogisticsActivity is active',
            self::CANCELLED => 'Used when a LogisticsActivity is cancelled',
            self::COMPLETE => 'Used when a LogisticsActivity is complete',
            self::PENDING => 'Used when a LogisticsActivity is pending',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::ACTIVE => 'https://onerecord.iata.org/ns/cargo#ACTIVE',
            self::CANCELLED => 'https://onerecord.iata.org/ns/cargo#CANCELLED',
            self::COMPLETE => 'https://onerecord.iata.org/ns/cargo#COMPLETE',
            self::PENDING => 'https://onerecord.iata.org/ns/cargo#PENDING',
        };
    }
}

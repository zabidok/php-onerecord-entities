<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for Storing subtypes
 */
enum StoringType: string
{
    case STORE_IN = 'STORE_IN';
    case STORE_OUT = 'STORE_OUT';

    public function label(): string
    {
        return match ($this) {
            self::STORE_IN => 'STORE_IN',
            self::STORE_OUT => 'STORE_OUT',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::STORE_IN => 'Describes a store-in process, where a physical object is assigned to a specific location',
            self::STORE_OUT => 'Describes a store-out process, where a physical object leaves a specific location',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::STORE_IN => 'https://onerecord.iata.org/ns/cargo#STORE_IN',
            self::STORE_OUT => 'https://onerecord.iata.org/ns/cargo#STORE_OUT',
        };
    }
}

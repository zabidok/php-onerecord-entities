<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for the Load Type of a piece or shipment
 */
enum LoadType: string
{
    case BULK = 'BULK';
    case LOOSE = 'LOOSE';
    case PALLET = 'PALLET';
    case UNIT_LOAD_DEVICE = 'UNIT_LOAD_DEVICE';

    public function label(): string
    {
        return match ($this) {
            self::BULK => 'BULK',
            self::LOOSE => 'LOOSE',
            self::PALLET => 'PALLET',
            self::UNIT_LOAD_DEVICE => 'UNIT_LOAD_DEVICE',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BULK => 'Indicates the load type as bulk',
            self::LOOSE => 'Indicates the load type as loose',
            self::PALLET => 'Indicates the load type as pallet',
            self::UNIT_LOAD_DEVICE => 'Indicates the load type as uld',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::BULK => 'https://onerecord.iata.org/ns/cargo#BULK',
            self::LOOSE => 'https://onerecord.iata.org/ns/cargo#LOOSE',
            self::PALLET => 'https://onerecord.iata.org/ns/cargo#PALLET',
            self::UNIT_LOAD_DEVICE => 'https://onerecord.iata.org/ns/cargo#UNIT_LOAD_DEVICE',
        };
    }
}

<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Generated\Enum;

/**
 * Restricted code list for Waybill types
 */
enum WaybillType: string
{
    case DIRECT = 'DIRECT';
    case HOUSE = 'HOUSE';
    case MASTER = 'MASTER';

    public function label(): string
    {
        return match ($this) {
            self::DIRECT => 'DIRECT',
            self::HOUSE => 'HOUSE',
            self::MASTER => 'MASTER',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::DIRECT => 'Indicates a Direct waybill',
            self::HOUSE => 'Indicates a House Waybill',
            self::MASTER => 'Indicates a Master Waybill',
        };
    }

    public function iri(): string
    {
        return match ($this) {
            self::DIRECT => 'https://onerecord.iata.org/ns/cargo#DIRECT',
            self::HOUSE => 'https://onerecord.iata.org/ns/cargo#HOUSE',
            self::MASTER => 'https://onerecord.iata.org/ns/cargo#MASTER',
        };
    }
}

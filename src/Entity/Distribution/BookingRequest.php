<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Distribution;

use Zabidok\OneRecordEntities\Generated\Distribution\BookingRequestBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class BookingRequest extends BookingRequestBase
{
}

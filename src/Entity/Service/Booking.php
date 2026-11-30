<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Service;

use Zabidok\OneRecordEntities\Generated\Service\BookingBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Booking extends BookingBase
{
}

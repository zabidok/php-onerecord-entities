<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Event;

use Zabidok\OneRecordEntities\Generated\Event\StatusUpdateEventBase;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class StatusUpdateEvent extends StatusUpdateEventBase
{
}

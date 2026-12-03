<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Abstract;

use Doctrine\ORM\Mapping as ORM;

/**
 * Superclass: LogisticsAgents describe acting entities in the logistics supply chain such as persons and organizations
 */
#[ORM\Entity]
class LogisticsAgent extends LogisticsObject
{
}

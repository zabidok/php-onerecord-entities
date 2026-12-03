<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Doctrine\ORM\Mapping as ORM;

/**
 * Non-human actors are actors which are not a person, such as robots
 */
#[ORM\Entity]
class NonHumanActor extends Actor
{
}

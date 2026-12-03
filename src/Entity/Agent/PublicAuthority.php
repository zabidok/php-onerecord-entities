<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Agent;

use Doctrine\ORM\Mapping as ORM;

/**
 * PublicAuthorities are Organizations of the state on public interests, such as customs
 */
#[ORM\Entity]
class PublicAuthority extends Organization
{
}

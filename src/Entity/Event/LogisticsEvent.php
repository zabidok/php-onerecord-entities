<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity\Event;

use Zabidok\OneRecordEntities\Generated\Event\LogisticsEventBase;
use Doctrine\ORM\Mapping as ORM;

/**
 * `LogisticsEvent` became a JOINED-hierarchy root in zabidok/or#247 (standard
 * 2026-07, once `StatusUpdateEvent` gave it its first subclass), but it
 * stays directly instantiable — the "plain, unspecialized event" case, not
 * an ontologically abstract concept like `LogisticsObject`/`CodeListElement`/
 * `PieceGroup`.
 * `#[ORM\Table(name: 'logistics_event_leaf')]` is required, not optional:
 * for Doctrine's JOINED strategy, every concrete class of a hierarchy gets
 * its own table, including the root's own wrapper — without an explicit
 * name here, Doctrine's default naming strategy derives the SAME table name
 * (`logistics_event`) `LogisticsEventBase` already claims explicitly for
 * `InheritanceType`/`DiscriminatorColumn`. This leaf table holds nothing but
 * the shared `id` — one row per event REGARDLESS of concrete subtype:
 * `StatusUpdateEventBase extends LogisticsEvent` (not `LogisticsEventBase`
 * directly), so this is the middle table of a three-level JOINED chain
 * (`logistics_event` -> `logistics_event_leaf` -> `status_update_event`) and
 * a `StatusUpdateEvent` row needs a row here too, the same as a plain one.
 */
#[ORM\Entity]
#[ORM\Table(name: 'logistics_event_leaf')]
class LogisticsEvent extends LogisticsEventBase
{
}

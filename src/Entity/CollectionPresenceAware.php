<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity;

/**
 * An entity that can tell a relational collection that was never set from
 * one that was set to `[]` (zabidok/or#107, zabidok/or docs/adr/057-relational-collection-presence.md).
 *
 * Doctrine always hands back an initialised, empty `Collection`, so the
 * difference lives in one `json` column of the hierarchy root listing the
 * collections explicitly set empty. A non-empty collection is set by
 * definition and is never looked up there.
 */
interface CollectionPresenceAware
{
    /**
     * True when the collection holds no element yet was set to `[]` on
     * purpose; false for a collection never set and for any non-empty one.
     */
    public function isCollectionExplicitlyEmpty(string $propertyName): bool;

    public function markCollectionExplicitlyEmpty(string $propertyName): static;

    public function clearCollectionExplicitlyEmpty(string $propertyName): static;
}

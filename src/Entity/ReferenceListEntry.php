<?php

declare(strict_types=1);

namespace Zabidok\OneRecordEntities\Entity;

/**
 * Common shape of every reference-list entity: a natural-key code plus
 * label/description/sameAs columns. Implemented by every
 * `Zabidok\OneRecordEntities\Entity\CodeList\{Name}` reference class, so
 * a code-list loader can upsert members generically across all code lists
 * without a per-list switch statement.
 */
interface ReferenceListEntry
{
    public function getCode(): string;

    public function setCode(string $code): static;

    /**
     * The member's own IRI as the ontology declares it, or null for a
     * code outside a list the ontology enumerates. A list the ontology
     * declares with no members (`CurrencyCode`) answers `<list IRI>#<code>`
     * for every code. Declared here so a consumer can ask
     * any reference entry for its IRI without knowing its concrete class —
     * `Data-Model/code-lists.md` requires every referenced code list element to
     * be identified by a URI, and JSON-LD serialisation will need it
     * generically.
     */
    public function getIri(): ?string;

    public function getLabel(): string;

    public function setLabel(string $label): static;

    public function getDescription(): ?string;

    public function setDescription(?string $description): static;

    /**
     * @return list<string>
     */
    public function getSameAs(): array;

    /**
     * @param list<string> $sameAs
     */
    public function setSameAs(array $sameAs): static;
}

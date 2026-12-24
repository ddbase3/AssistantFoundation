<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 *
 * AssistantFoundation extends the BASE3 framework with a unified API
 * foundation for assistants, chatbots, and agent-based systems.
 * It provides shared interfaces for modular AI integration.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/assistantfoundation
 * https://github.com/ddbase3/AssistantFoundation
 **********************************************************************/

namespace Base3\AssistantFoundation\Api;

use Base3\AssistantFoundation\Dto\EmbeddingSourceReference;
use Base3\CoreFoundation\Api\IBase;
use Base3\CoreFoundation\Api\ISchemaProvider;

/**
 * Selects eligible source units for one embedding inventory, not retrieval access.
 * Implementations are discovered by IBase name and do not write inventory or queue state.
 * Multiple configured criteria are ANDed by the inventory owner.
 */
interface IEmbeddingFilterCriterion extends IBase, ISchemaProvider {

	/**
	 * Returns the supported source-system identifier.
	 * @return string Stable source-system ID, not a translated label.
	 * @sideEffect None.
	 */
	public function getSourceSystem(): string;

	/**
	 * Validates and canonicalizes criterion-specific configuration.
	 * @param array<string,mixed> $config Raw criterion settings matching getSchema().
	 * @return array<string,mixed> Canonical deterministic settings suitable for persistence.
	 * @throws \InvalidArgumentException Invalid or incomplete configuration.
	 * @sideEffect None.
	 */
	public function normalizeConfig(array $config): array;

	/**
	 * Optional coarse exclusion before opening a source provider. True permits enumeration,
	 * not necessarily inclusion. False must mean that every unit of this kind is excluded.
	 * @param string $sourceKind Canonical kind of the supported source system.
	 * @param array<string,mixed> $config Canonical criterion settings.
	 * @return bool Whether enumeration may produce matching units.
	 * @throws \Throwable On invalid input or a failed decision.
	 * @sideEffect None.
	 */
	public function acceptsSourceKind(string $sourceKind, array $config): bool;

	/**
	 * Tests a source unit against validated settings. False is an authoritative exclusion.
	 * @param EmbeddingSourceReference $source Current source identity; must belong to getSourceSystem().
	 * @param array<string,mixed> $config Canonical criterion settings.
	 * @return bool True if the criterion admits the source unit.
	 * @throws \Throwable On invalid input, unavailable metadata or failed reads; never treat failure as exclusion.
	 * @sideEffect May read current source metadata; never mutates content or queue state.
	 */
	public function matches(EmbeddingSourceReference $source, array $config): bool;
}

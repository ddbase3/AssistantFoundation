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

use Base3\CoreFoundation\Api\IBase;
use Base3\AssistantFoundation\Dto\ContentBatchDto;
use Base3\AssistantFoundation\Dto\ContentCursorDto;

/**
 * A source-owned provider for one indexable content kind. Enumeration is the
 * authoritative input to the existing complete inventory, independent of events.
 * Stable locators identify units even if the source has no numeric IDs.
 */
interface IEmbeddingContentProvider extends IBase {

	/**
	 * Reports whether this source implementation can currently enumerate units.
	 *
	 * @return mixed Truthy when the provider is enabled and able to work.
	 * @throws \Throwable On unexpected source initialization failures.
	 * @sideEffect None.
	 */
	public function isActive();

	/**
	 * Returns the stable source-system identifier of this provider.
	 *
	 * @return string Non-empty identifier, such as "ilias" or "xrm".
	 * @sideEffect None.
	 */
	public function getSourceSystem(): string;

	/**
	 * Returns the canonical source-kind identifier of this provider.
	 *
	 * @return string Stable lowercase name used in queue and inventory keys.
	 * @sideEffect None.
	 */
	public function getSourceKind(): string;

	/**
	 * Enumerates all currently indexable source units after a cursor.
	 *
	 * The default cursor (1970-01-01 00:00:00, 0) MUST enumerate the complete
	 * current content universe in finite, repeatable batches. Results MUST be
	 * sorted by a stable key and use a deterministic tie-breaker for equal
	 * timestamps. The next cursor MUST advance past every returned unit without
	 * skipping further units with the same timestamp. The scan MUST NOT depend
	 * on the host creating an application event or updating a modification date.
	 *
	 * A provider with no remaining units returns an empty batch and leaves the
	 * cursor unchanged. Source read failures MUST throw, rather than returning
	 * an empty result that could cause an incorrect deletion sweep.
	 *
	 * @param ContentCursorDto $cursor Last completed position in this inventory.
	 * @param int $limit Maximum requested number of units; caller passes > 0.
	 * @return ContentBatchDto Current units and the deterministic next cursor.
	 * @throws \Throwable If source enumeration cannot be completed reliably.
	 * @sideEffect May read source metadata or file-system state; must not mutate content.
	 */
	public function fetchChanged(ContentCursorDto $cursor, int $limit): ContentBatchDto;

	/**
	 * Returns previously seen numeric source IDs no longer present in the source.
	 *
	 * This is an optional early deletion hint. The enqueue job's complete
	 * inventory sweep also detects missing units, including those without an
	 * integer source ID. Returning [] is valid if this source cannot supply
	 * numeric hints. Query failures MUST throw instead of returning [].
	 *
	 * @param string $orchestratorId Exact inventory scope, never a global scan.
	 * @param int $limit Maximum number of missing IDs; caller passes > 0.
	 * @return int[] Positive native source IDs that are definitely missing.
	 * @throws \Throwable If the source's deletion query fails.
	 * @sideEffect Read-only source and inventory queries.
	 */
	public function fetchMissingSourceIntIds(string $orchestratorId, int $limit): array;

	/**
	 * Resolves the current body and metadata of an indexable unit.
	 *
	 * A non-empty payload MUST provide the source title and content as
	 * `title` and `content`. Additional provider-defined metadata is allowed.
	 * The locator and IDs are supplied from the source enumeration or queue;
	 * return [] only for units that genuinely no longer have indexable content.
	 * Unexpected file/database failures MUST throw rather than suppressing them.
	 *
	 * @param string $sourceLocator Stable unit locator.
	 * @param int|null $containerObjId Optional native numeric container ID; null for other identities.
	 * @param int|null $sourceIntId Native source ID if available.
	 * @return array<string,mixed> Content payload, or [] if the unit is not indexable.
	 * @throws \Throwable On source read errors.
	 * @sideEffect Reads current source data; does not modify it.
	 */
	public function fetchContent(string $sourceLocator, ?int $containerObjId, ?int $sourceIntId): array;

}

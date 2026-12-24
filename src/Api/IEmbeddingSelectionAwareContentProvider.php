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

use Base3\AssistantFoundation\Dto\ContentBatchDto;
use Base3\AssistantFoundation\Dto\ContentCursorDto;

/**
 * Source providers that can restrict their existing inventory query using
 * the inventory owner's compiled selection before applying the page limit.
 * The source identity, cursor and reconciliation path remain unchanged.
 */
interface IEmbeddingSelectionAwareContentProvider extends IEmbeddingContentProvider {

	/**
	 * Enumerates a complete bounded page of candidates for the given selection.
	 * Native query restrictions may be conservative, but MUST NOT exclude any
	 * matching unit. Unsupported criteria remain subject to the inventory owner's
	 * normal matching; all candidates are checked against the current selection.
	 * An empty criteria list enumerates the complete source as in the parent
	 * contract. A short page means that no further candidates for this selection
	 * remain after the cursor, not that a page was filtered after its limit.
	 * Cursor ordering, identities and error semantics are those of the parent.
	 * @param ContentCursorDto $cursor Last completed position in this selection.
	 * @param int $limit Positive maximum number of candidate units.
	 * @param list<array{criterion:IEmbeddingFilterCriterion,config:array}> $filters
	 * Normalized criteria compiled by the inventory owner for this source system.
	 * @return ContentBatchDto Candidate units and deterministic next cursor.
	 * @throws \Throwable On invalid input or a failed source query.
	 * @sideEffect Read-only; no queue writes, access grants or configuration changes.
	 */
	public function fetchChanged(ContentCursorDto $cursor, int $limit, array $filters = []): ContentBatchDto;
}

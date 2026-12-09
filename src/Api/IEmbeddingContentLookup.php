<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 * https://base3.de
 ***********************************************************************/

namespace Base3\AssistantFoundation\Api;

use Base3\AssistantFoundation\Dto\ContentUnitDto;

/** Optional point lookup for providers with stable positive native numeric IDs. */
interface IEmbeddingContentLookup extends IEmbeddingContentProvider {

	/**
	 * Reads the current unit for a native numeric ID, using the same identity,
	 * version and metadata semantics as fetchChanged(). Null means authoritative
	 * absence only; a failed or unavailable source must throw. The caller applies
	 * the existing eligibility and configured inclusion criteria afterwards.
	 * @param int $sourceIntId Positive native source ID in this provider's kind.
	 * @return ContentUnitDto|null Current unit, or definite absence.
	 * @throws \Throwable On invalid identity or failed source read.
	 * @sideEffect Read-only; does not enqueue or change source data.
	 */
	public function fetchUnitBySourceIntId(int $sourceIntId): ?ContentUnitDto;
}

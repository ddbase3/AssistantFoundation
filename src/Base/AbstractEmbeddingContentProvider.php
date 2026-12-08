<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 * https://base3.de
 ***********************************************************************/

namespace Base3\AssistantFoundation\Base;

use Base3\AssistantFoundation\Api\IEmbeddingContentProvider;

/** Optional early deletion hints default to none; the complete sweep remains authoritative. */
abstract class AbstractEmbeddingContentProvider implements IEmbeddingContentProvider {

	public function fetchMissingSourceIntIds(string $orchestratorId, int $limit): array {
		return [];
	}
}

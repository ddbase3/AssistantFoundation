<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 * https://base3.de
 ***********************************************************************/

namespace Base3\AssistantFoundation\Dto;

/** Stable source identity for inclusion criteria; contains no content or credentials. */
final class EmbeddingSourceReference {

	public function __construct(
		public readonly string $sourceSystem,
		public readonly string $sourceKind,
		public readonly string $sourceLocator,
		public readonly ?string $containerId,
		public readonly ?string $itemId
	) {}
}

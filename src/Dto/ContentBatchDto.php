<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of AssistantFoundation for BASE3 Framework.
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 * https://base3.de
 ***********************************************************************/

namespace Base3\AssistantFoundation\Dto;

/**
 * ContentBatchDto
 *
 * @property ContentUnitDto[] $units
 */
final class ContentBatchDto {

	/**
	 * @param ContentUnitDto[] $units
	 */
	public function __construct(
		public readonly array $units,
		public readonly ContentCursorDto $nextCursor
	) {}
}

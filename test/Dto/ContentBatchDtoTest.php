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

namespace Base3\AssistantFoundation\Test\Dto;

use Base3\AssistantFoundation\Dto\ContentBatchDto;
use Base3\AssistantFoundation\Dto\ContentCursorDto;
use Base3\AssistantFoundation\Dto\ContentUnitDto;
use PHPUnit\Framework\TestCase;

final class ContentBatchDtoTest extends TestCase {

	public function testEmptyBatchRetainsNextCursor(): void {
		$cursor = new ContentCursorDto('2026-11-01 10:00:00', 12);
		$batch = new ContentBatchDto([], $cursor);
		self::assertSame([], $batch->units);
		self::assertSame($cursor, $batch->nextCursor);
	}

	public function testContentUnitPreservesOptionalMetadataAndOrderInBatch(): void {
		$unit = new ContentUnitDto('ilias', 'wiki_page', 'wiki:12:34', 12, 34,
			'Page title', null, '2026-11-01 10:00:00', 'abc123');
		$deleted = new ContentUnitDto('ilias', 'file', 'file:7', null, null,
			null, null, null, null);
		$cursor = new ContentCursorDto('2026-11-01 10:00:00', 34);
		$batch = new ContentBatchDto([$unit, $deleted], $cursor);

		self::assertSame([$unit, $deleted], $batch->units);
		self::assertSame('wiki:12:34', $batch->units[0]->sourceLocator);
		self::assertSame('wiki_page', $batch->units[0]->sourceKind);
		self::assertSame(12, $batch->units[0]->containerObjId);
		self::assertSame(34, $batch->units[0]->sourceIntId);
		self::assertSame('abc123', $batch->units[0]->contentVersionToken);
		self::assertNull($batch->units[1]->title);
		self::assertNull($batch->units[1]->containerObjId);
		self::assertSame($cursor, $batch->nextCursor);
	}
}

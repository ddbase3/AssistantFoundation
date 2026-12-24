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

use Base3\AssistantFoundation\Dto\ContentUnitDto;
use PHPUnit\Framework\TestCase;

final class ContentUnitDtoTest extends TestCase {

	public function testRetainsAllProviderFieldsWithoutChangingIdentifiersOrTimestamp(): void {
		$unit = new ContentUnitDto(
			sourceSystem: 'ilias',
			sourceKind: 'wiki_page',
			sourceLocator: 'wiki:42:page:7',
			containerObjId: 42,
			sourceIntId: 7,
			title: 'A wiki page',
			description: 'Page description',
			contentUpdatedAt: '2026-11-05 10:00:00',
			contentVersionToken: 'version:7'
		);

		self::assertSame('ilias', $unit->sourceSystem);
		self::assertSame('wiki_page', $unit->sourceKind);
		self::assertSame('wiki:42:page:7', $unit->sourceLocator);
		self::assertSame(42, $unit->containerObjId);
		self::assertSame(7, $unit->sourceIntId);
		self::assertSame('A wiki page', $unit->title);
		self::assertSame('Page description', $unit->description);
		self::assertSame('2026-11-05 10:00:00', $unit->contentUpdatedAt);
		self::assertSame('version:7', $unit->contentVersionToken);
	}

	public function testAllowsNullableMetadataForEntriesWithoutTextOrVersion(): void {
		$unit = new ContentUnitDto('ilias', 'file', 'file:11', null, null, null, null, null, null);

		self::assertSame('file:11', $unit->sourceLocator);
		self::assertNull($unit->containerObjId);
		self::assertNull($unit->sourceIntId);
		self::assertNull($unit->title);
		self::assertNull($unit->description);
		self::assertNull($unit->contentUpdatedAt);
		self::assertNull($unit->contentVersionToken);
	}
}

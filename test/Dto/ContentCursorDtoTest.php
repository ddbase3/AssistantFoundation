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

use Base3\AssistantFoundation\Dto\ContentCursorDto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContentCursorDtoTest extends TestCase {

	public static function cursorInputs(): array {
		return [
			'null' => [null, '1970-01-01 00:00:00', 0],
			'empty' => ['', '1970-01-01 00:00:00', 0],
			'zero' => ['0', '1970-01-01 00:00:00', 0],
			'whitespace' => [' 0 ', '1970-01-01 00:00:00', 0],
			'plain timestamp' => ['2026-10-01 12:00:00', '2026-10-01 12:00:00', 0],
			'timestamp and id' => ['2026-10-01 12:00:00|42', '2026-10-01 12:00:00', 42],
			'whitespace around timestamp' => [' 2026-10-01 12:00:00 | 007 ', '2026-10-01 12:00:00', 7],
			'empty timestamp' => ['|5', '1970-01-01 00:00:00', 5],
			'non-numeric id' => ['2026-10-01 12:00:00|wrong', '2026-10-01 12:00:00', 0],
			'negative id' => ['2026-10-01 12:00:00|-2', '2026-10-01 12:00:00', -2],
			'extra separator' => ['2026-10-01 12:00:00|12|34', '2026-10-01 12:00:00', 12],
		];
	}

	#[DataProvider('cursorInputs')]
	public function testParsesStableTimestampAndTieBreaker(?string $raw, string $timestamp, int $id): void {
		$cursor = ContentCursorDto::fromString($raw);
		self::assertSame($timestamp, $cursor->changedAt);
		self::assertSame($id, $cursor->changedId);
		self::assertSame($timestamp . '|' . $id, $cursor->toString());
	}

	public function testExplicitCursorRoundTripAndReadonlyFields(): void {
		$original = new ContentCursorDto('2030-05-06 07:08:09', 987);
		$restored = ContentCursorDto::fromString($original->toString());
		self::assertEquals($original, $restored);
		self::assertSame('2030-05-06 07:08:09|987', $restored->toString());
	}
}

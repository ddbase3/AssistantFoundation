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

use Base3\AssistantFoundation\Dto\RetrievalSearchResult;
use PHPUnit\Framework\TestCase;

final class RetrievalSearchResultTest extends TestCase {

	public function testConstructedValuePreservesItsTransportData(): void {
		$hit = new \Base3\AssistantFoundation\Dto\RetrievalHit('id', 0.7, ['collection' => 'course']);
		$dto = new RetrievalSearchResult([$hit], ['semantic', 'bm25'], ['total' => 1]);
		$this->assertSame([$hit], $dto->getHits());
		$this->assertSame(['semantic', 'bm25'], $dto->getChannels());
		$this->assertSame(['total' => 1], $dto->getMetadata());
		$this->assertSame([$hit->toArray()], $dto->toArray()['hits']);
		$this->assertSame(['semantic', 'bm25'], $dto->toArray()['channels']);
	}
}

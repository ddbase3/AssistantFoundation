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

use Base3\AssistantFoundation\Dto\AgentContextProfileResult;
use Base3\AssistantFoundation\Dto\AgentInstructionBlock;
use PHPUnit\Framework\TestCase;

final class AgentContextProfileResultTest extends TestCase {

	public function testEmptyProfileCarriesNormalizedIdWithoutContext(): void {
		$result = AgentContextProfileResult::empty(' profile-id ');
		$this->assertSame('profile-id', $result->getProfileId());
		$this->assertSame([], $result->getBlocks());
		$this->assertSame([], $result->getWarnings());
		$this->assertSame([], $result->getDiagnostics());
	}

	public function testBlocksProvideDiagnosticDescriptorsWithoutLosingWarnings(): void {
		$block = new AgentInstructionBlock('safety', 'Do not modify without approval');
		$result = new AgentContextProfileResult('course', [$block], ['not available']);
		$this->assertSame([$block], $result->getBlocks());
		$this->assertSame(['not available'], $result->getWarnings());
		$this->assertSame([$block->toDiagnosticArray()], $result->getDiagnostics());
	}
}

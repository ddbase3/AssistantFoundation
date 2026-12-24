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

use Base3\AssistantFoundation\Dto\AgentStageResult;
use PHPUnit\Framework\TestCase;

final class AgentStageResultTest extends TestCase {

	public function testNoneCreatesEmptyResult(): void {
		$result = AgentStageResult::none();

		$this->assertTrue($result->isEmpty());
		$this->assertSame([], $result->getPatch());
		$this->assertSame([], $result->getMetadata());
	}

	public function testPatchPreservesContextValues(): void {
		$patch = [
			'agent.messages' => [['role' => 'tool', 'content' => 'result']],
			'agent.iteration' => 2,
		];

		$metadata = ['budget' => ['can_continue' => true]];
		$result = AgentStageResult::patch($patch, $metadata);

		$this->assertFalse($result->isEmpty());
		$this->assertSame($patch, $result->getPatch());
		$this->assertSame($metadata, $result->getMetadata());
	}
}

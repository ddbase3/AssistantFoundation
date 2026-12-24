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

use Base3\AssistantFoundation\Dto\AgentTextTaskRequest;
use PHPUnit\Framework\TestCase;

final class AgentTextTaskRequestTest extends TestCase {

	public function testFlagsRemainExplicit(): void {
		$request = new AgentTextTaskRequest(
			['agent_runtime' => 'missionbay'],
			'opening-message',
			'Write a greeting.',
			'Create the greeting.',
			['reference' => '/category/1'],
			true,
			true
		);

		$this->assertTrue($request->shouldIncludeContextProfile());
		$this->assertTrue($request->shouldIncludeToolProfile());
		$this->assertSame('opening-message', $request->getTaskName());
	}
}

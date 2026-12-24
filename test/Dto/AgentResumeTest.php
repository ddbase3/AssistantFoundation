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

use Base3\AssistantFoundation\Dto\AgentResume;
use Base3\AssistantFoundation\Dto\AgentInteractionResponse;
use PHPUnit\Framework\TestCase;

final class AgentResumeTest extends TestCase {

	public function testExplicitApprovalsAndFreeTextAreDistinct(): void {
		$explicit = new AgentResume('opaque', [new AgentInteractionResponse('r', 'deny')]);
		$this->assertTrue($explicit->hasExplicitResponses());
		$this->assertFalse($explicit->hasResponseText());
		$this->assertSame('opaque', $explicit->getResumeHandle());
		$this->assertCount(1, $explicit->getResponses());
		$this->assertSame($explicit->toArray(), AgentResume::fromArray($explicit->toArray())->toArray());
		$text = AgentResume::fromArray(['resume_handle' => 'opaque', 'response' => '  details  ']);
		$this->assertFalse($text->hasExplicitResponses());
		$this->assertTrue($text->hasResponseText());
		$this->assertSame('details', $text->getResponseText());
		$this->assertSame('details', $text->toArray()['response_text']);
	}

	public function testEmptyHandleAndForeignResponsesAreRejected(): void {
		foreach ([[' ', []], ['opaque', ['approve']]] as [$handle, $responses]) {
			try {
				new AgentResume($handle, $responses);
				$this->fail('Invalid resume accepted.');
			} catch (\InvalidArgumentException) {
				$this->addToAssertionCount(1);
			}
		}
		$this->expectException(\InvalidArgumentException::class);
		AgentResume::fromArray(['resume_handle' => 'opaque', 'responses' => ['approve']]);
	}
}

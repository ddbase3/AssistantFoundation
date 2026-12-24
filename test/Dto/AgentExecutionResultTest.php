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

use Base3\AssistantFoundation\Dto\AgentExecutionResult;
use PHPUnit\Framework\TestCase;

final class AgentExecutionResultTest extends TestCase {

	public function testConstructedValuePreservesItsTransportData(): void {
		$result = new \Base3\AssistantFoundation\Dto\AgentResult('completed', \Base3\AssistantFoundation\Dto\AgentState::empty());
		$dto = new AgentExecutionResult(['text' => 'Done'], ['model warning'], $result);
		$this->assertSame(['text' => 'Done'], $dto->getOutput());
		$this->assertSame(['model warning'], $dto->getWarnings());
		$this->assertSame($result, $dto->getAgentResult());
		$this->assertSame(null, (new AgentExecutionResult([]))->getAgentResult());
	}
	public function testSuspendedExecutionNeedsNoFinalAssistantMessage(): void {
		foreach ([
			\Base3\AssistantFoundation\Dto\AgentExecutionStatus::AWAITING_APPROVAL,
			\Base3\AssistantFoundation\Dto\AgentExecutionStatus::AWAITING_INPUT
		] as $status) {
			$suspension = new \Base3\AssistantFoundation\Dto\AgentSuspensionState(
				true,
				$status,
				[['id' => 'request-1', 'kind' => 'approval']],
				'resume-token'
			);
			$state = \Base3\AssistantFoundation\Dto\AgentState::empty()->withSuspension($suspension);
			$agentResult = new \Base3\AssistantFoundation\Dto\AgentResult($status, $state);
			$result = new AgentExecutionResult([], [], $agentResult);

			$this->assertSame([], $result->getOutput());
			$this->assertSame($agentResult, $result->getAgentResult());
			$this->assertTrue($agentResult->isSuspended());
			$this->assertFalse($agentResult->isCompleted());
			$this->assertFalse($agentResult->hasFailure());
			$this->assertSame('resume-token', $agentResult->getState()->getSuspension()->getResumeHandle());
		}
	}

}

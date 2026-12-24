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

use Base3\AssistantFoundation\Dto\AgentResultVerification;
use PHPUnit\Framework\TestCase;

final class AgentResultVerificationVariantsTest extends TestCase {

	public function testFailedAndInconclusiveResultsDoNotClaimVerification(): void {
		foreach (AgentResultVerification::getAllowedVerdicts() as $status) {
			$result = new AgentResultVerification(3, 'schema', $status, 'Checked', [['code' => 'missing']], ['provider' => 'test']);
			$this->assertSame($status === AgentResultVerification::VERDICT_VERIFIED, $result->isVerified());
			$this->assertSame('Checked', $result->getSummary());
			$this->assertSame('schema', $result->getVerifier());
			$this->assertSame($status, $result->getVerdict());
			$this->assertSame([['code' => 'missing']], $result->getIssues());
			$this->assertSame(['provider' => 'test'], $result->getMetadata());
			$this->assertSame(3, $result->getIteration());
			$this->assertSame($status, $result->toArray()['verdict']);
		}
	}
}

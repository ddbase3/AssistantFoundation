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

use Base3\AssistantFoundation\Dto\AgentProgressAssessment;
use PHPUnit\Framework\TestCase;

final class AgentProgressAssessmentTest extends TestCase {

	public function testEachProgressVerdictHasDistinctIndicatorsAndSerializedEvidence(): void {
		foreach (AgentProgressAssessment::getAllowedVerdicts() as $verdict) {
			$assessment = new AgentProgressAssessment(5, $verdict, 2, 'observation', ['new'], ['old'], ['source' => 'tool']);
			$this->assertSame($verdict === AgentProgressAssessment::VERDICT_PROGRESS, $assessment->hasProgress());
			$this->assertSame($verdict === AgentProgressAssessment::VERDICT_STALLED, $assessment->isStalled());
			$this->assertSame(5, $assessment->getIteration());
			$this->assertSame(2, $assessment->getConsecutiveStalledIterations());
			$this->assertSame('observation', $assessment->getReason());
			$this->assertSame(['new'], $assessment->getCurrentSignatures());
			$this->assertSame(['old'], $assessment->getRepeatedSignatures());
			$this->assertSame(['source' => 'tool'], $assessment->getMetadata());
			$this->assertSame($verdict, $assessment->toArray()['verdict']);
		}
	}

	public function testInvalidVerdictAndNegativeStallCountAreRejected(): void {
		foreach ([['unknown-bad', 0], ['progress', -1]] as [$verdict, $stalled]) {
			try {
				new AgentProgressAssessment(0, $verdict, $stalled, 'reason');
				$this->fail('Invalid progress assessment accepted.');
			} catch (\InvalidArgumentException) {
				$this->addToAssertionCount(1);
			}
		}
	}
}
